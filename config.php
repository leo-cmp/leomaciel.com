<?php
/**
 * CONFIGURAÇÃO GLOBAL - CONTROLE DE ACESSO DO CURRÍCULO
 */

date_default_timezone_set('America/Sao_Paulo');

// Carrega variáveis do arquivo .env se existir
if (file_exists(__DIR__ . '/.env')) {
    $lines = file(__DIR__ . '/.env', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        $line = trim($line);
        if (empty($line) || strpos($line, '#') === 0) {
            continue;
        }
        if (strpos($line, '=') !== false) {
            list($key, $value) = explode('=', $line, 2);
            $key = trim($key);
            $value = trim($value, " \t\n\r\0\x0B\"'");
            if (!array_key_exists($key, $_SERVER) && !array_key_exists($key, $_ENV)) {
                putenv(sprintf('%s=%s', $key, $value));
                $_ENV[$key] = $value;
                $_SERVER[$key] = $value;
            }
        }
    }
}

// Número do WhatsApp de destino para solicitação de acesso
define('WHATSAPP_OWNER_PHONE', getenv('WHATSAPP_OWNER_PHONE') ?: '5531996082166');

// Código mestre fixo para acesso administrativo e impressão de PDF limpo
define('MASTER_CODE', getenv('MASTER_CODE') ?: '130490');

// Caminho do arquivo de persistência local das sessões e logs de acesso
define('SESSIONS_FILE', __DIR__ . '/sessions.php');

// Configurações de Origem de Acesso (CORS) e segurança
define('ALLOWED_ORIGINS', [
    'https://leomaciel.com',
    'http://localhost:5000',
    'http://127.0.0.1:5000',
    'http://localhost',
    'http://127.0.0.1'
]);

/**
 * Gera o código genérico diário de 6 caracteres no padrão:
 * [Dia da Semana PT-BR][Ano 2 dígitos][Mês PT-BR][Dia 2 dígitos]
 * Exemplo: Quarta-feira, 23/12/2026 -> Q26D23
 */
function getDailyAccessCode(?int $timestamp = null): string {
    $ts = $timestamp ?? time();
    $weekDays = ['D', 'S', 'T', 'Q', 'Q', 'S', 'S']; // Dom, Seg, Ter, Qua, Qui, Sex, Sáb
    $months = [
        1 => 'J', 2 => 'F', 3 => 'M', 4 => 'A',
        5 => 'M', 6 => 'J', 7 => 'J', 8 => 'A',
        9 => 'S', 10 => 'O', 11 => 'N', 12 => 'D'
    ];

    $dayLetter = $weekDays[(int) date('w', $ts)];
    $year = date('y', $ts);
    $monthLetter = $months[(int) date('n', $ts)];
    $day = date('d', $ts);

    return $dayLetter . $year . $monthLetter . $day;
}
