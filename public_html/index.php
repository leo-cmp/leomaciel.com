<!DOCTYPE html>
<html lang="pt-BR" data-theme="dim">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Leo Maciel | Programador & Gamer</title>
    <meta name="description" content="Escolha seu destino: Leo Maciel Programador (Software Engineer & PHP) ou LeoMaciel Gamer (@LeoMacielGames).">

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
        }
        h1, h2, h3, .font-heading {
            font-family: 'Outfit', sans-serif;
        }
        .dev-avatar-vt {
            view-transition-name: dev-avatar;
        }
        .gamer-avatar-vt {
            view-transition-name: gamer-avatar;
        }
        .split-pane {
            position: relative;
            overflow: hidden;
            transition: flex-grow 0.4s cubic-bezier(0.4, 0, 0.2, 1), background-color 0.3s ease;
        }
        @media (min-width: 768px) {
            .split-container:hover .split-pane {
                flex-grow: 0.92;
            }
            .split-container .split-pane:hover {
                flex-grow: 1.08;
            }
        }
        .pane-dev {
            background-color: #1d232a;
            background-image:
                radial-gradient(circle at 25% 20%, rgba(56, 189, 248, 0.14), transparent 50%),
                radial-gradient(circle at 80% 85%, rgba(99, 102, 241, 0.12), transparent 50%);
        }
        .pane-gamer {
            background-color: #0e0c15;
            background-image:
                radial-gradient(circle at 75% 20%, rgba(239, 68, 68, 0.18), transparent 50%),
                radial-gradient(circle at 20% 85%, rgba(168, 85, 247, 0.16), transparent 50%);
        }
        .glass-pill {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
    </style>
</head>
<body class="min-h-screen bg-[#0e0c15] text-base-content antialiased selection:bg-primary selection:text-primary-content">

    <main class="split-container min-h-screen w-full flex flex-col md:flex-row">

        <!-- Lado Esquerdo: Leo Maciel (Programador) -->
        <a href="/dev/" class="split-pane pane-dev flex-1 flex flex-col items-center justify-center p-8 sm:p-12 text-center group border-b md:border-b-0 md:border-r border-white/10 focus:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-sky-400">
            <div class="relative z-10 flex flex-col items-center max-w-sm">
                <span class="glass-pill px-3.5 py-1.5 rounded-full text-xs font-semibold uppercase tracking-wider text-sky-300 mb-6 flex items-center gap-2">
                    <i class="fa-solid fa-code"></i>
                    Programador
                </span>

                <div class="avatar mb-5">
                    <div class="dev-avatar-vt w-28 h-28 sm:w-32 sm:h-32 rounded-full ring-2 ring-sky-400/50 ring-offset-[#1d232a] ring-offset-4 shadow-2xl overflow-hidden transition-transform duration-300 group-hover:scale-105 group-hover:ring-sky-400">
                        <img src="/avatar.jpg" alt="Leo Maciel Programador" class="w-full h-full object-cover" />
                    </div>
                </div>

                <h1 class="text-3xl sm:text-4xl font-extrabold font-heading tracking-tight text-white">Leo Maciel</h1>
                <p class="text-sm sm:text-base text-base-content/70 font-medium mt-1.5">Software Engineer &amp; Especialista PHP</p>

                <div class="flex flex-wrap justify-center gap-2 mt-5 text-xs text-base-content/55">
                    <span class="glass-pill px-2.5 py-1 rounded-lg"><i class="fa-brands fa-github mr-1"></i>GitHub</span>
                    <span class="glass-pill px-2.5 py-1 rounded-lg"><i class="fa-brands fa-linkedin-in mr-1"></i>LinkedIn</span>
                    <span class="glass-pill px-2.5 py-1 rounded-lg"><i class="fa-solid fa-laptop-code mr-1"></i>Projetos</span>
                </div>

                <div class="mt-8 inline-flex items-center gap-2 px-6 py-3 rounded-2xl bg-sky-500/15 border border-sky-400/30 text-sky-200 font-semibold text-sm group-hover:bg-sky-500 group-hover:border-sky-500 group-hover:text-white transition-all duration-200 shadow-lg">
                    Acessar perfil Dev
                    <i class="fa-solid fa-arrow-right text-xs transition-transform duration-200 group-hover:translate-x-1"></i>
                </div>
            </div>
        </a>

        <!-- Lado Direito: LeoMaciel (Gamer) -->
        <a href="/gamer/" class="split-pane pane-gamer flex-1 flex flex-col items-center justify-center p-8 sm:p-12 text-center group focus:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-red-500">
            <div class="relative z-10 flex flex-col items-center max-w-sm">
                <span class="glass-pill px-3.5 py-1.5 rounded-full text-xs font-semibold uppercase tracking-wider text-red-300 mb-6 flex items-center gap-2 border-red-500/25">
                    <i class="fa-solid fa-gamepad"></i>
                    Gamer
                </span>

                <div class="avatar mb-5">
                    <div class="gamer-avatar-vt w-28 h-28 sm:w-32 sm:h-32 rounded-full ring-2 ring-red-500/60 ring-offset-[#0e0c15] ring-offset-4 shadow-[0_0_35px_rgba(239,68,68,0.28)] overflow-hidden transition-transform duration-300 group-hover:scale-105 group-hover:ring-red-500">
                        <img src="/avatar-gamer.jpg" alt="LeoMaciel Gamer" class="w-full h-full object-cover" />
                    </div>
                </div>

                <h2 class="text-3xl sm:text-4xl font-extrabold font-heading tracking-tight text-white">LeoMaciel</h2>
                <p class="text-sm sm:text-base text-base-content/70 font-medium mt-1.5">@LeoMacielGames</p>

                <div class="flex flex-wrap justify-center gap-2 mt-5 text-xs text-base-content/55">
                    <span class="glass-pill px-2.5 py-1 rounded-lg"><i class="fa-brands fa-youtube text-red-400 mr-1"></i>YouTube</span>
                    <span class="glass-pill px-2.5 py-1 rounded-lg"><i class="fa-brands fa-tiktok text-cyan-400 mr-1"></i>TikTok</span>
                    <span class="glass-pill px-2.5 py-1 rounded-lg"><i class="fa-brands fa-instagram text-pink-400 mr-1"></i>Instagram</span>
                </div>

                <div class="mt-8 inline-flex items-center gap-2 px-6 py-3 rounded-2xl bg-red-500/15 border border-red-500/35 text-red-200 font-semibold text-sm group-hover:bg-red-600 group-hover:border-red-600 group-hover:text-white transition-all duration-200 shadow-lg">
                    Acessar perfil Gamer
                    <i class="fa-solid fa-arrow-right text-xs transition-transform duration-200 group-hover:translate-x-1"></i>
                </div>
            </div>
        </a>

    </main>

</body>
</html>
