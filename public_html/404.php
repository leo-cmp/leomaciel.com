<?php
http_response_code(404);
?>
<!DOCTYPE html>
<html lang="pt-BR" data-theme="dim">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 • Página não encontrada | Leo Maciel</title>
    <meta name="robots" content="noindex, follow">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

    <!-- Tailwind CSS v3 + DaisyUI v4 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/daisyui@4.12.23/dist/full.min.css" rel="stylesheet" type="text/css" />
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- FontAwesome 6.5.2 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        outfit: ['Outfit', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #1d232a;
            background-image:
                radial-gradient(circle at 20% 20%, rgba(56, 189, 248, 0.14), transparent 48%),
                radial-gradient(circle at 80% 80%, rgba(99, 102, 241, 0.14), transparent 50%),
                radial-gradient(circle at 85% 15%, rgba(16, 185, 129, 0.10), transparent 40%);
        }
        h1, h2, h3, .font-heading {
            font-family: 'Outfit', sans-serif;
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.04);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        .glass-pill {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
    </style>
</head>
<body class="min-h-screen text-base-content antialiased selection:bg-sky-500 selection:text-white flex items-center justify-center p-6">

    <main class="w-full max-w-xl">
        <div class="glass-card rounded-3xl p-8 sm:p-12 text-center shadow-2xl relative overflow-hidden">
            <!-- Detalhe sutil no topo -->
            <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-sky-400 via-emerald-400 to-indigo-400"></div>

            <div class="inline-flex items-center gap-2 glass-pill px-4 py-1.5 rounded-full text-xs font-semibold uppercase tracking-wider text-sky-300 mb-6">
                <i class="fa-solid fa-compass"></i>
                Erro 404 • Página não encontrada
            </div>

            <div class="avatar mb-5">
                <div class="w-20 h-20 rounded-full ring-2 ring-sky-400/50 ring-offset-[#1d232a] ring-offset-4 shadow-xl overflow-hidden mx-auto">
                    <img src="/avatar.jpg" alt="Leo Maciel" class="w-full h-full object-cover" />
                </div>
            </div>

            <h1 class="text-3xl sm:text-4xl font-extrabold font-heading tracking-tight text-white">
                Procurando pelo meu currículo?
            </h1>

            <p class="text-sm sm:text-base text-base-content/75 mt-3 leading-relaxed max-w-md mx-auto">
                Esta página não foi encontrada ou mudou de endereço. Se você está buscando o meu currículo online, acesse diretamente pelo botão abaixo ou volte para o início.
            </p>

            <div class="mt-8 flex flex-col sm:flex-row items-center justify-center gap-3">
                <a href="/curriculo/" class="w-full sm:w-auto inline-flex items-center justify-center gap-2.5 px-6 py-3.5 rounded-2xl bg-emerald-500/20 border border-emerald-400/40 text-emerald-200 font-semibold text-sm hover:bg-emerald-500 hover:border-emerald-500 hover:text-white transition-all duration-200 shadow-lg group">
                    <i class="fa-solid fa-file-lines"></i>
                    <span>Acessar meu currículo</span>
                    <i class="fa-solid fa-arrow-right text-xs transition-transform duration-200 group-hover:translate-x-1"></i>
                </a>

                <a href="/" class="w-full sm:w-auto inline-flex items-center justify-center gap-2.5 px-6 py-3.5 rounded-2xl bg-white/5 border border-white/15 text-white/90 font-semibold text-sm hover:bg-white/10 hover:border-white/25 transition-all duration-200">
                    <i class="fa-solid fa-house text-xs"></i>
                    <span>Voltar para o início</span>
                </a>
            </div>

            <div class="mt-8 pt-6 border-t border-white/10 flex flex-wrap items-center justify-center gap-2.5 text-xs text-base-content/60">
                <span>Outros caminhos:</span>
                <a href="/dev/" class="glass-pill px-3 py-1 rounded-full hover:text-sky-300 hover:border-sky-400/40 transition-colors">
                    <i class="fa-solid fa-code mr-1"></i>Perfil Dev
                </a>
                <a href="/gamer/" class="glass-pill px-3 py-1 rounded-full hover:text-red-300 hover:border-red-400/40 transition-colors">
                    <i class="fa-solid fa-gamepad mr-1"></i>Perfil Gamer
                </a>
            </div>
        </div>
    </main>

</body>
</html>
