/**
 * SCRIPT - CURRÍCULO PORTFÓLIO LEONARDO MACIEL
 * Controle de Tema Dinâmico, Cookies, LocalStorage, Acesso via WhatsApp/Código e Impressão
 */

document.addEventListener('DOMContentLoaded', () => {
    const themeToggleBtn = document.getElementById('themeToggle');
    const printBtn = document.getElementById('printBtn');

    // 1. GERENCIAMENTO DE TEMA (LIGHT/DARK) NATIVO

    const savedTheme = localStorage.getItem('theme');
    const systemPrefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;

    let currentTheme = savedTheme || (systemPrefersDark ? 'dark' : 'light');
    applyTheme(currentTheme);

    function applyTheme(theme) {
        document.documentElement.style.colorScheme = theme;
        document.body.classList.remove('light-theme', 'dark-theme');
        document.body.classList.add(`${theme}-theme`);

        const icon = themeToggleBtn.querySelector('i');
        if (theme === 'dark') {
            icon.className = 'fa-solid fa-sun';
            themeToggleBtn.title = 'Alternar para Tema Claro';
            themeToggleBtn.setAttribute('aria-label', 'Alternar para Tema Claro');
        } else {
            icon.className = 'fa-solid fa-moon';
            themeToggleBtn.title = 'Alternar para Tema Escuro';
            themeToggleBtn.setAttribute('aria-label', 'Alternar para Tema Escuro');
        }

        localStorage.setItem('theme', theme);
    }

    themeToggleBtn.addEventListener('click', () => {
        const nextTheme = document.documentElement.style.colorScheme === 'dark' ? 'light' : 'dark';
        applyTheme(nextTheme);
    });

    window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', (e) => {
        if (!localStorage.getItem('theme')) {
            applyTheme(e.matches ? 'dark' : 'light');
        }
    });

    // 2. GATILHO DE IMPRESSÃO (GERAÇÃO DE PDF EM A4)

    printBtn.addEventListener('click', () => {
        window.print();
    });

    // 3. HELPERS DE COOKIE PARA IDENTIFICAÇÃO DO VISITANTE
    const VISITOR_COOKIE_NAME = 'curriculo_visitor';

    function setVisitorCookie(name, phone) {
        const payload = encodeURIComponent(JSON.stringify({ name, phone }));
        const maxAge = 60 * 60 * 24 * 30; // 30 dias
        document.cookie = `${VISITOR_COOKIE_NAME}=${payload}; max-age=${maxAge}; path=/; SameSite=Lax`;
    }

    function getVisitorCookie() {
        const cookies = document.cookie ? document.cookie.split('; ') : [];
        for (const cookie of cookies) {
            const [key, ...rest] = cookie.split('=');
            if (key === VISITOR_COOKIE_NAME) {
                try {
                    return JSON.parse(decodeURIComponent(rest.join('=')));
                } catch (e) {
                    return null;
                }
            }
        }
        return null;
    }

    // 4. CAPTURA DE ELEMENTOS DO HASH E EASTER EGG DO CONSOLE
    const curriculoHashElement = document.getElementById('curriculoHash');
    const printFooterLink = document.getElementById('printFooterLink');
    const resetAccessBtn = document.getElementById('resetAccessBtn');
    const isMasterFromServer = (typeof IS_MASTER_ACCESS !== 'undefined' && IS_MASTER_ACCESS === true);

    function logDeveloperEasterEgg(hash) {
        if (window.curriculoEasterEggLogged) return;
        window.curriculoEasterEggLogged = true;

        console.log(
            `%c👋 Olá, Dev curioso! %c👀 Vi que você abriu o console para inspecionar o código!\n\nComo sei que você gosta de atalhos e boas práticas de engenharia, aqui está o seu código de acesso exclusivo para liberar o currículo sem precisar solicitar no WhatsApp:\n\n%c Código de Acesso: ${hash} %c\n\nDivirta-se analisando a arquitetura moderna deste currículo feito com CSS Vanilla, Native Nesting, Cascade Layers e PHP dinâmico! 🚀`,
            "color: #00ff88; font-size: 14px; font-weight: bold;",
            "color: #9ca3af; font-size: 12px;",
            "background: #008f5d; color: #ffffff; padding: 4px 8px; border-radius: 6px; font-size: 13px; font-weight: bold; border: 1px solid #00ff88;",
            "color: #9ca3af; font-size: 12px;"
        );
    }

    if (!isMasterFromServer && typeof ROUTE_HASH !== 'undefined' && ROUTE_HASH !== '') {
        logDeveloperEasterEgg(ROUTE_HASH);
        if (curriculoHashElement) curriculoHashElement.textContent = ROUTE_HASH;
    }

    // 5. SISTEMA DE CONTROLE DE ACESSO (SOLICITAÇÃO VIA WHATSAPP + CÓDIGO DE 6 DÍGITOS)
    const accessOverlay = document.getElementById('accessOverlay');
    const accessForm = document.getElementById('accessForm');
    const accessMessage = document.getElementById('accessMessage');
    const submitAccessBtn = document.getElementById('submitAccessBtn');
    const nameInput = document.getElementById('visitorName');
    const phoneInput = document.getElementById('whatsappNumber');

    const stepPhone = document.getElementById('stepPhone');
    const stepCode = document.getElementById('stepCode');
    const backToPhoneBtn = document.getElementById('backToPhoneBtn');
    const goToCodeBtn = document.getElementById('goToCodeBtn');
    const otpInputs = document.querySelectorAll('.otp-input');
    const accessIcon = document.getElementById('accessIcon');

    function formatBrazilianPhone(rawValue) {
        let value = rawValue.replace(/\D/g, '').slice(0, 11);
        let match = value.match(/^(\d{0,2})(\d{0,5})(\d{0,4})$/);
        if (!match) return rawValue;
        return !match[2]
            ? match[1]
            : '(' + match[1] + ') ' + match[2] + (match[3] ? '-' + match[3] : '');
    }

    // Pré-preenche nome e telefone se já existirem no cookie
    const savedVisitor = getVisitorCookie();
    if (savedVisitor) {
        if (nameInput && savedVisitor.name) nameInput.value = savedVisitor.name;
        if (phoneInput && savedVisitor.phone) phoneInput.value = formatBrazilianPhone(savedVisitor.phone);
    }

    // Máscara dinâmica de formulário para celular no Brasil
    if (phoneInput) {
        phoneInput.addEventListener('input', (e) => {
            e.target.value = formatBrazilianPhone(e.target.value);
        });
    }

    function showMessage(text, type) {
        accessMessage.textContent = text;
        accessMessage.className = 'access-message';
        accessMessage.style.display = '';
        if (type) {
            accessMessage.classList.add(type);
        }
    }

    function clearMessage() {
        accessMessage.className = 'access-message';
        accessMessage.style.display = 'none';
        accessMessage.textContent = '';
    }

    function grantAccess(hash, phone, isMaster = false) {
        if (resetAccessBtn) {
            resetAccessBtn.style.display = 'flex';
        }

        if (accessOverlay) {
            accessOverlay.classList.add('hidden');
        }

        if (printFooterLink) {
            const hostPath = window.location.host + BASE_DIR;

            if (isMaster) {
                printFooterLink.innerHTML = `${hostPath}/`;
            } else if (hash && phone) {
                printFooterLink.innerHTML = `${hostPath}/${hash}/${phone}`;
            } else if (hash) {
                printFooterLink.innerHTML = `${hostPath}/${hash}`;
            } else {
                printFooterLink.innerHTML = `${hostPath}/`;
            }
        }
    }

    // Ação do botão "Novo Link" (Limpar sessão e redefinir)
    if (resetAccessBtn) {
        resetAccessBtn.addEventListener('click', () => {
            localStorage.removeItem('curriculo_access');
            window.location.href = window.location.origin + BASE_DIR;
        });
    }

    // Verifica se a URL atual contém um hash explícito após o BASE_DIR
    const normalizedPath = window.location.pathname.replace(/\/+$/, '');
    const normalizedBase = BASE_DIR.replace(/\/+$/, '');
    const hasExplicitRouteHash = normalizedPath.length > normalizedBase.length;

    // Decisão de Desbloqueio baseada no Servidor PHP ou cache do LocalStorage
    if (typeof ACCESS_GRANTED_FROM_SERVER !== 'undefined' && ACCESS_GRANTED_FROM_SERVER === true) {
        localStorage.setItem('curriculo_access', JSON.stringify({
            hash: ROUTE_HASH,
            phone: ROUTE_PHONE,
            isMaster: isMasterFromServer,
            timestamp: Date.now()
        }));

        grantAccess(ROUTE_HASH, ROUTE_PHONE, isMasterFromServer);
    } else {
        const savedAccess = localStorage.getItem('curriculo_access');
        if (savedAccess) {
            try {
                const accessData = JSON.parse(savedAccess);
                if (accessData && accessData.isMaster) {
                    grantAccess('', '', true);
                } else if (accessData && accessData.hash) {
                    if (hasExplicitRouteHash && typeof ROUTE_HASH !== 'undefined' && ROUTE_HASH !== '' && accessData.hash !== ROUTE_HASH) {
                        localStorage.removeItem('curriculo_access');
                    } else {
                        grantAccess(accessData.hash, accessData.phone || '', false);
                    }
                }
            } catch (e) {
                localStorage.removeItem('curriculo_access');
            }
        }
    }

    function openCodeStep() {
        if (stepPhone) stepPhone.classList.add('hidden');
        if (stepCode) stepCode.classList.remove('hidden');
        if (accessIcon) accessIcon.innerHTML = '<i class="fa-solid fa-key"></i>';
        if (otpInputs[0]) otpInputs[0].focus();
    }

    // Submissão do Formulário de Solicitação via WhatsApp (Etapa 1)
    if (accessForm) {
        accessForm.addEventListener('submit', (e) => {
            e.preventDefault();
            clearMessage();

            const visitorName = nameInput ? nameInput.value.trim() : '';
            const rawPhone = phoneInput ? phoneInput.value.trim() : '';
            const phoneDigits = rawPhone.replace(/\D/g, '');
            const currentHash = (typeof ROUTE_HASH !== 'undefined' && ROUTE_HASH !== '') ? ROUTE_HASH : '';

            if (!visitorName) {
                showMessage('Por favor, informe o seu nome.', 'error');
                if (nameInput) nameInput.focus();
                return;
            }

            if (phoneDigits.length < 10 || phoneDigits.length > 15) {
                showMessage('Número de WhatsApp inválido. Informe DDD + Número.', 'error');
                if (phoneInput) phoneInput.focus();
                return;
            }

            // Salva dados do visitante em cookie para vincular quando o código for inserido
            setVisitorCookie(visitorName, rawPhone);

            // Registra a solicitação no backend sem bloquear a abertura do WhatsApp
            fetch(BASE_DIR + '/process_access.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                keepalive: true,
                body: JSON.stringify({
                    action: 'request',
                    hash: currentHash,
                    name: visitorName,
                    phone: rawPhone
                })
            }).catch(() => {
                // Falha silenciosa no log não impede a solicitação via WhatsApp
            });

            // Monta o link do WhatsApp com mensagem pré-definida
            const ownerPhone = (typeof WHATSAPP_OWNER_PHONE !== 'undefined' && WHATSAPP_OWNER_PHONE)
                ? WHATSAPP_OWNER_PHONE
                : '5531996082166';
            const prefilledText = `Olá! Meu nome é ${visitorName} e gostaria de solicitar o código de acesso para visualizar o seu currículo online.`;
            const whatsappUrl = `https://wa.me/${ownerPhone}?text=${encodeURIComponent(prefilledText)}`;

            window.open(whatsappUrl, '_blank', 'noopener,noreferrer');

            // Avança para a etapa de digitação do código
            openCodeStep();
            showMessage('WhatsApp aberto! Assim que receber o código de 6 caracteres, digite-o acima.', 'success');
        });
    }

    // Botão Voltar (Etapa 2 -> Etapa 1)
    if (backToPhoneBtn) {
        backToPhoneBtn.addEventListener('click', () => {
            if (stepCode) stepCode.classList.add('hidden');
            if (stepPhone) stepPhone.classList.remove('hidden');
            if (accessIcon) accessIcon.innerHTML = '<i class="fa-solid fa-lock"></i>';

            clearMessage();
            otpInputs.forEach(inp => {
                inp.value = '';
                inp.disabled = false;
            });
        });
    }

    // Botão "Já tenho um código" (Etapa 1 -> Etapa 2)
    if (goToCodeBtn) {
        goToCodeBtn.addEventListener('click', () => {
            clearMessage();
            openCodeStep();
        });
    }

    // Navegação Inteligente nos Inputs de Código (6 caracteres)
    otpInputs.forEach((input, index) => {
        input.addEventListener('input', (e) => {
            let val = e.target.value.replace(/[^a-zA-Z0-9]/g, '').toUpperCase();
            e.target.value = val;

            if (val.length === 1) {
                if (index < otpInputs.length - 1) {
                    otpInputs[index + 1].focus();
                } else {
                    checkOtpCode();
                }
            }
        });

        input.addEventListener('keydown', (e) => {
            if (e.key === 'Backspace') {
                if (input.value.length === 0 && index > 0) {
                    otpInputs[index - 1].focus();
                    otpInputs[index - 1].value = '';
                    e.preventDefault();
                }
            }
        });

        input.addEventListener('paste', (e) => {
            e.preventDefault();
            const pastedText = (e.clipboardData || window.clipboardData).getData('text');
            const cleanText = pastedText.replace(/[^a-zA-Z0-9]/g, '').substring(0, 6).toUpperCase();

            if (cleanText.length > 0) {
                for (let i = 0; i < cleanText.length; i++) {
                    if (otpInputs[i]) {
                        otpInputs[i].value = cleanText[i];
                    }
                }

                const targetFocusIdx = Math.min(cleanText.length - 1, otpInputs.length - 1);
                if (otpInputs[targetFocusIdx]) otpInputs[targetFocusIdx].focus();

                if (cleanText.length === 6) {
                    checkOtpCode();
                }
            }
        });
    });

    let isVerifying = false;

    // Função de validação no backend e liberação do currículo
    function checkOtpCode() {
        if (isVerifying) return;

        const enteredCode = Array.from(otpInputs).map(inp => inp.value.trim().toUpperCase()).join('');
        const currentHash = (typeof ROUTE_HASH !== 'undefined' && ROUTE_HASH !== '') ? ROUTE_HASH : '';

        if (enteredCode.length !== 6) return;

        isVerifying = true;
        clearMessage();
        otpInputs.forEach(inp => inp.disabled = true);

        const visitorCookie = getVisitorCookie() || {};
        const visitorName = (nameInput && nameInput.value.trim()) ? nameInput.value.trim() : (visitorCookie.name || '');
        const visitorPhone = (phoneInput && phoneInput.value.trim()) ? phoneInput.value.trim() : (visitorCookie.phone || '');

        fetch(BASE_DIR + '/process_access.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                action: 'verify',
                code: enteredCode,
                route_hash: currentHash,
                name: visitorName,
                phone: visitorPhone
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data && data.success) {
                if (accessIcon) {
                    accessIcon.innerHTML = '<i class="fa-solid fa-circle-check" style="color: #00ff88; filter: drop-shadow(0 0 8px rgba(0,255,136,0.3));"></i>';
                }

                showMessage(data.message || 'Código verificado com sucesso! Carregando currículo completo...', 'success');

                if (backToPhoneBtn) backToPhoneBtn.style.display = 'none';

                const isMaster = Boolean(data.is_master);
                const accessData = {
                    hash: isMaster ? '' : (data.hash || enteredCode),
                    phone: isMaster ? '' : (data.phone || ''),
                    isMaster: isMaster,
                    timestamp: Date.now()
                };
                localStorage.setItem('curriculo_access', JSON.stringify(accessData));

                setTimeout(() => {
                    if (accessOverlay) {
                        accessOverlay.style.opacity = '0';
                        accessOverlay.style.transition = 'opacity 0.6s ease';
                        setTimeout(() => {
                            grantAccess(accessData.hash, accessData.phone, isMaster);
                        }, 600);
                    }
                }, 800);
            } else {
                throw new Error((data && data.message) || 'Código de verificação incorreto.');
            }
        })
        .catch(error => {
            isVerifying = false;
            showMessage(error.message || 'Erro ao validar o código. Tente novamente.', 'error');
            otpInputs.forEach(inp => {
                inp.disabled = false;
                inp.value = '';
            });
            if (otpInputs[0]) otpInputs[0].focus();
        });
    }
});
