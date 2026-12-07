<!DOCTYPE html>
<html lang="pt-BR" data-theme="dim">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LeoMaciel | Gamer & Criador de Conteúdo</title>
    <meta name="description" content="Canal LeoMaciel (@LeoMacielGames). Gameplays, vídeos e conteúdos no YouTube, TikTok e Instagram.">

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
        @media (prefers-reduced-motion: no-preference) {
            @view-transition {
                navigation: auto;
            }
        }
        body {
            font-family: 'Inter', sans-serif;
            background-color: #0e0c15;
            background-image:
                radial-gradient(circle at 20% 10%, rgba(239, 68, 68, 0.16), transparent 42%),
                radial-gradient(circle at 80% 85%, rgba(168, 85, 247, 0.16), transparent 45%);
        }
        h1, h2, h3, .font-heading {
            font-family: 'Outfit', sans-serif;
        }
        .gamer-avatar-vt {
            view-transition-name: gamer-avatar;
        }
        .glass-panel {
            background: rgba(24, 20, 36, 0.65);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.08);
        }
        .link-card {
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .link-card:hover {
            transform: translateY(-2px);
            border-color: rgba(255, 255, 255, 0.2);
            box-shadow: 0 12px 28px -6px rgba(0, 0, 0, 0.55);
        }
        .yt-featured {
            border-color: rgba(239, 68, 68, 0.28);
            box-shadow: 0 8px 24px -8px rgba(239, 68, 68, 0.22);
        }
        .yt-featured:hover {
            border-color: rgba(239, 68, 68, 0.6);
            box-shadow: 0 12px 30px -6px rgba(239, 68, 68, 0.35);
        }
    </style>
</head>
<body class="min-h-screen flex flex-col justify-between items-center text-base-content p-4 sm:p-6 selection:bg-red-500 selection:text-white">

    <!-- Barra de Navegação Superior -->
    <nav class="w-full max-w-md flex items-center justify-between pt-2" aria-label="Alternar perfil">
        <a href="/" class="btn btn-ghost btn-xs gap-1.5 text-base-content/60 hover:text-white rounded-full">
            <i class="fa-solid fa-arrow-left text-[10px]"></i>
            Início
        </a>
        <a href="/dev/" class="glass-panel px-3 py-1.5 rounded-full text-xs font-medium text-base-content/75 hover:text-white hover:border-sky-400/40 transition-all flex items-center gap-1.5">
            <i class="fa-solid fa-code text-sky-400"></i>
            Modo Programador
        </a>
    </nav>

    <!-- Container Central -->
    <main class="w-full max-w-md my-auto py-6 flex flex-col items-center">

        <!-- Avatar / Header -->
        <header class="text-center mb-8 flex flex-col items-center">
            <div class="avatar mb-4">
                <div class="gamer-avatar-vt w-24 h-24 rounded-full ring-2 ring-red-500/70 ring-offset-[#0e0c15] ring-offset-4 shadow-[0_0_30px_rgba(239,68,68,0.3)] overflow-hidden">
                    <img src="/avatar-gamer.jpg" alt="LeoMaciel Gamer" class="w-full h-full object-cover" />
                </div>
            </div>
            <h1 class="text-2xl sm:text-3xl font-bold font-heading tracking-tight text-white">LeoMaciel</h1>
            <p class="text-sm sm:text-base text-base-content/70 font-medium mt-1">Gamer & Criador de Conteúdo</p>
            <div class="flex flex-wrap justify-center gap-2 mt-3">
                <span class="glass-panel rounded-full text-xs font-medium text-white/90 px-3 py-1.5 flex items-center gap-1.5 border-red-500/25">
                    <i class="fa-brands fa-youtube text-red-500"></i>
                    @LeoMacielGames
                </span>
            </div>
        </header>

        <!-- Seção de Links Gamer -->
        <section class="w-full flex flex-col gap-3.5" aria-label="Links do Canal">

            <!-- YouTube (Destaque) -->
            <a href="https://www.youtube.com/@LeoMacielGames" target="_blank" rel="noopener noreferrer" class="link-card glass-panel yt-featured w-full p-4 rounded-2xl flex items-center justify-between group">
                <div class="flex items-center gap-3.5">
                    <div class="w-11 h-11 rounded-xl bg-red-500/15 text-red-400 flex items-center justify-center text-xl group-hover:bg-red-600 group-hover:text-white transition-colors duration-200">
                        <i class="fa-brands fa-youtube"></i>
                    </div>
                    <div class="text-left">
                        <div class="font-semibold text-sm sm:text-base text-white group-hover:text-red-400 transition-colors">YouTube</div>
                        <div class="text-xs text-base-content/60">@LeoMacielGames</div>
                    </div>
                </div>
                <div class="badge badge-sm bg-red-500/15 border-red-500/30 text-red-300 font-medium text-xs gap-1 group-hover:bg-red-600 group-hover:border-red-600 group-hover:text-white transition-colors">
                    Inscrever-se <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
                </div>
            </a>

            <!-- TikTok -->
            <a href="https://www.tiktok.com/@leomaciel.lp" target="_blank" rel="noopener noreferrer" class="link-card glass-panel w-full p-4 rounded-2xl flex items-center justify-between group">
                <div class="flex items-center gap-3.5">
                    <div class="w-11 h-11 rounded-xl bg-cyan-500/10 text-cyan-400 flex items-center justify-center text-xl group-hover:bg-cyan-500 group-hover:text-white transition-colors duration-200">
                        <i class="fa-brands fa-tiktok"></i>
                    </div>
                    <div class="text-left">
                        <div class="font-semibold text-sm sm:text-base text-white group-hover:text-cyan-400 transition-colors">TikTok</div>
                        <div class="text-xs text-base-content/60">@leomaciel.lp</div>
                    </div>
                </div>
                <div class="badge badge-sm badge-ghost font-medium text-xs gap-1 group-hover:bg-cyan-500 group-hover:text-white group-hover:border-cyan-500 transition-colors">
                    Seguir <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
                </div>
            </a>

            <!-- Instagram -->
            <a href="https://instagram.com/leomaciel.lp" target="_blank" rel="noopener noreferrer" class="link-card glass-panel w-full p-4 rounded-2xl flex items-center justify-between group">
                <div class="flex items-center gap-3.5">
                    <div class="w-11 h-11 rounded-xl bg-pink-500/10 text-pink-400 flex items-center justify-center text-xl group-hover:bg-pink-500 group-hover:text-white transition-colors duration-200">
                        <i class="fa-brands fa-instagram"></i>
                    </div>
                    <div class="text-left">
                        <div class="font-semibold text-sm sm:text-base text-white group-hover:text-pink-400 transition-colors">Instagram</div>
                        <div class="text-xs text-base-content/60">@leomaciel.lp</div>
                    </div>
                </div>
                <div class="badge badge-sm badge-ghost font-medium text-xs gap-1 group-hover:bg-pink-500 group-hover:text-white group-hover:border-pink-500 transition-colors">
                    Seguir <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
                </div>
            </a>

        </section>

    </main>

    <!-- Footer -->
    <footer class="w-full max-w-md text-center py-6 text-xs text-base-content/50">
        <p>© 2026 Leo Maciel. Todos os direitos reservados.</p>
        <p class="mt-1">Desenvolvido com carinho &amp; alta performance.</p>
    </footer>

</body>
</html>
