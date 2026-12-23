<?php
/**
 * PROCESS ACCESS - REGISTRO DE SOLICITAÇÕES E VALIDAÇÃO DE CÓDIGO DE ACESSO
 */

require_once dirname(__DIR__, 2) . '/config.php';

// Configuração de Cabeçalhos CORS e Segurança
$origin = isset($_SERVER['HTTP_ORIGIN']) ? $_SERVER['HTTP_ORIGIN'] : '';
if (in_array($origin, ALLOWED_ORIGINS, true)) {
    header("Access-Control-Allow-Origin: $origin");
} else {
    header("Access-Control-Allow-Origin: *");
}
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");

// Trata requisição Preflight do CORS (OPTIONS)
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

// Aceita apenas requisições POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Método não permitido.']);
    exit;
}

$inputData = json_decode(file_get_contents('php://input'), true);
if (!is_array($inputData)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Payload JSON inválido.']);
    exit;
}

$action = isset($inputData['action']) ? trim($inputData['action']) : 'verify';

/**
 * Sanitiza e padroniza telefone brasileiro (adiciona DDI 55 para 10 ou 11 dígitos)
 */
function normalizePhone(string $rawPhone): string {
    $digits = preg_replace('/\D/', '', $rawPhone);
    if (strlen($digits) === 10 || strlen($digits) === 11) {
        $digits = '55' . $digits;
    }
    return $digits;
}

/**
 * Obtém o IP real do cliente (considerando proxies como Cloudflare)
 */
function getClientIp(): string {
    if (!empty($_SERVER['HTTP_CF_CONNECTING_IP'])) {
        return trim($_SERVER['HTTP_CF_CONNECTING_IP']);
    }
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        return trim($_SERVER['HTTP_CLIENT_IP']);
    }
    if (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        $ips = explode(',', $_SERVER['HTTP_X_FORWARDED_FOR']);
        return trim($ips[0]);
    }
    return $_SERVER['REMOTE_ADDR'] ?? '';
}

/**
 * Lê as sessões persistidas em SESSIONS_FILE
 */
function loadSessions(): array {
    if (!file_exists(SESSIONS_FILE)) {
        return [];
    }
    $content = file_get_contents(SESSIONS_FILE);
    $jsonContent = preg_replace('/^<\?php.*?\?>/s', '', $content);
    $sessions = json_decode(trim($jsonContent), true);
    return is_array($sessions) ? $sessions : [];
}

/**
 * Grava as sessões em SESSIONS_FILE com proteção PHP die()
 */
function saveSessions(array $sessions): void {
    $outputContent = "<?php die('Acesso restrito'); ?>\n" . json_encode(array_values($sessions), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    file_put_contents(SESSIONS_FILE, $outputContent, LOCK_EX);
}

$clientIp = getClientIp();

// ============================================================================
// AÇÃO 1: REGISTRAR SOLICITAÇÃO DE ACESSO (ANTES DE REDIRECIONAR AO WHATSAPP)
// ============================================================================
if ($action === 'request') {
    $name = isset($inputData['name']) ? trim(mb_substr(strip_tags($inputData['name']), 0, 120)) : '';
    $phoneInput = isset($inputData['phone']) ? trim($inputData['phone']) : '';
    $routeHash = isset($inputData['hash']) ? strtoupper(preg_replace('/[^a-zA-Z0-9]/', '', $inputData['hash'])) : '';

    if ($name === '') {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Por favor, informe o seu nome.']);
        exit;
    }

    $phone = normalizePhone($phoneInput);
    if (strlen($phone) < 10 || strlen($phone) > 15) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Número de WhatsApp inválido. Informe DDD + Número.']);
        exit;
    }

    $sessions = loadSessions();

    // Atualiza ou cria registro de solicitação para este hash/telefone
    $sessions = array_filter($sessions, function ($sess) use ($routeHash, $phone) {
        $sameHash = ($routeHash !== '' && isset($sess['hash']) && $sess['hash'] === $routeHash);
        $samePhonePending = (isset($sess['phone']) && $sess['phone'] === $phone && ($sess['status'] ?? '') === 'requested');
        return !$sameHash && !$samePhonePending;
    });

    $sessions[] = [
        'hash' => $routeHash,
        'name' => $name,
        'phone' => $phone,
        'status' => 'requested',
        'ip' => $clientIp,
        'requested_at' => date('Y-m-d H:i:s'),
        'timestamp' => time()
    ];

    saveSessions($sessions);

    echo json_encode([
        'success' => true,
        'phone' => $phone,
        'message' => 'Solicitação registrada.'
    ]);
    exit;
}

// ============================================================================
// AÇÃO 2: VALIDAR CÓDIGO DE ACESSO (DIÁRIO, HASH/EASTER EGG, SESSÃO OU MASTER)
// ============================================================================
if ($action === 'verify') {
    $code = isset($inputData['code']) ? strtoupper(preg_replace('/[^a-zA-Z0-9]/', '', $inputData['code'])) : '';
    $routeHash = isset($inputData['route_hash']) ? strtoupper(preg_replace('/[^a-zA-Z0-9]/', '', $inputData['route_hash'])) : '';
    $name = isset($inputData['name']) ? trim(mb_substr(strip_tags($inputData['name']), 0, 120)) : '';
    $phoneInput = isset($inputData['phone']) ? trim($inputData['phone']) : '';
    $phone = $phoneInput !== '' ? normalizePhone($phoneInput) : '';

    if (strlen($code) !== 6) {
        echo json_encode(['success' => false, 'message' => 'O código deve conter exatamente 6 caracteres.']);
        exit;
    }

    $dailyCode = getDailyAccessCode();
    $masterCode = defined('MASTER_CODE') ? strtoupper(MASTER_CODE) : '';
    $sessions = loadSessions();

    $accessType = null;
    $isMaster = false;

    if ($masterCode !== '' && hash_equals($masterCode, $code)) {
        $accessType = 'master';
        $isMaster = true;
    } elseif (hash_equals($dailyCode, $code)) {
        $accessType = 'daily';
    } elseif (strlen($routeHash) === 6 && hash_equals($routeHash, $code)) {
        $accessType = 'hash';
    } else {
        foreach ($sessions as $sess) {
            if (!empty($sess['hash']) && strtoupper($sess['hash']) === $code) {
                $accessType = 'session';
                if ($name === '' && !empty($sess['name'])) {
                    $name = $sess['name'];
                }
                if ($phone === '' && !empty($sess['phone'])) {
                    $phone = $sess['phone'];
                }
                break;
            }
        }
    }

    if ($accessType === null) {
        echo json_encode([
            'success' => false,
            'message' => 'Código de verificação incorreto. Confira o código informado e tente novamente.'
        ]);
        exit;
    }

    // Persiste o registro de acesso concedido (exceto código master)
    if (!$isMaster) {
        $effectiveHash = ($routeHash !== '') ? $routeHash : $code;

        // Aproveita nome/telefone de solicitação anterior se não vieram no payload
        foreach ($sessions as $sess) {
            $matchByHash = ($effectiveHash !== '' && ($sess['hash'] ?? '') === $effectiveHash);
            $matchByPhone = ($phone !== '' && ($sess['phone'] ?? '') === $phone);
            if ($matchByHash || $matchByPhone) {
                if ($name === '' && !empty($sess['name'])) {
                    $name = $sess['name'];
                }
                if ($phone === '' && !empty($sess['phone'])) {
                    $phone = $sess['phone'];
                }
            }
        }

        // Remove registro pendente anterior do mesmo hash/telefone para manter o log limpo
        $sessions = array_filter($sessions, function ($sess) use ($effectiveHash, $phone) {
            $sameHash = ($effectiveHash !== '' && ($sess['hash'] ?? '') === $effectiveHash);
            $samePhonePending = ($phone !== '' && ($sess['phone'] ?? '') === $phone && ($sess['status'] ?? '') === 'requested');
            return !$sameHash && !$samePhonePending;
        });

        $sessions[] = [
            'hash' => $effectiveHash,
            'code_used' => $code,
            'access_type' => $accessType,
            'name' => $name,
            'phone' => $phone,
            'status' => 'granted',
            'ip' => $clientIp,
            'accessed_at' => date('Y-m-d H:i:s'),
            'timestamp' => time()
        ];

        saveSessions($sessions);
    }

    echo json_encode([
        'success' => true,
        'access_type' => $accessType,
        'is_master' => $isMaster,
        'hash' => $isMaster ? '' : ($routeHash ?: $code),
        'phone' => $isMaster ? '' : $phone,
        'message' => 'Código verificado com sucesso! Carregando currículo completo...'
    ]);
    exit;
}

http_response_code(400);
echo json_encode(['success' => false, 'message' => 'Ação inválida.']);
