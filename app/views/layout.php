<!DOCTYPE html>
<html lang="en" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Primary SEO Metadata -->
    <title><?php echo isset($title) ? htmlspecialchars($title) : 'Nfor Nde Nyambi | Senior Full Stack Software Engineer'; ?></title>
    <meta name="description" content="Senior Full Stack Engineer with 6+ years of experience across Next.js, NestJS, Laravel, React Native, and MySQL. Building scalable, AI-powered web and mobile applications.">
    <meta name="keywords" content="Nfor Nde Nyambi, Senior Software Engineer, Full Stack Developer, Next.js, NestJS, Laravel, React Native, Buea Cameroon, Web Developer portfolio">
    <meta name="author" content="Nfor Nde Nyambi">
    <link rel="canonical" href="https://nde.ndetek.com/">

    <!-- Open Graph / Facebook / LinkedIn -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://nde.ndetek.com/">
    <meta property="og:title" content="Nfor Nde Nyambi | Senior Full Stack Software Engineer">
    <meta property="og:description" content="Senior Full Stack Engineer with 6+ years of experience across JavaScript and PHP ecosystems. Discover AI-powered solutions, robust architecture, and full lifecycle engineering projects.">
    <meta property="og:image" content="https://nde.ndetek.com/assets/img/nde.png">
    <meta property="og:site_name" content="Nfor Nde Nyambi Portfolio">

    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:url" content="https://nde.ndetek.com/">
    <meta name="twitter:title" content="Nfor Nde Nyambi | Senior Full Stack Software Engineer">
    <meta name="twitter:description" content="Senior Full Stack Engineer with 6+ years of experience across JavaScript and PHP ecosystems. Discover AI-powered solutions, robust architecture, and full lifecycle engineering projects.">
    <meta name="twitter:image" content="https://nde.ndetek.com/assets/img/nde.png">

    <link rel="icon" href="/assets/img/icon.png" type="image/png">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Tailwind Config -->
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        brand: {
                            50: '#f0f3ff',
                            100: '#e1e7ff',
                            500: '#6366f1', // Indigo accent
                            600: '#4f46e5',
                            900: '#312e81',
                        },
                        dark: {
                            50: '#1e293b', // slate-800
                            100: '#0f172a', // slate-900
                            200: '#020617', // slate-950
                        }
                    },
                    fontFamily: {
                        sans: ['Outfit', 'Inter', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    <!-- Google Fonts: Outfit & Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Custom Styles -->
    <style>
        body {
            font-family: 'Outfit', 'Inter', sans-serif;
            background-color: #020617;
            /* Dark backdrop */
            color: #f8fafc;
            overflow-x: hidden;
        }

        /* Ambient background glow grids */
        .grid-glow {
            position: absolute;
            width: 600px;
            height: 600px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(99, 102, 241, 0.15) 0%, rgba(0, 0, 0, 0) 70%);
            filter: blur(80px);
            z-index: 0;
            pointer-events: none;
        }

        .gradient-text {
            background: linear-gradient(135deg, #a5b4fc 0%, #6366f1 50%, #4338ca 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .gradient-border-btn {
            position: relative;
            background: linear-gradient(135deg, #6366f1, #a5b4fc);
            padding: 1px;
            border-radius: 9999px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .gradient-border-btn-inner {
            background: #020617;
            padding: 0.5rem 1.5rem;
            border-radius: 9999px;
            color: #f8fafc;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .gradient-border-btn:hover .gradient-border-btn-inner {
            background: transparent;
            color: #020617;
        }

        .glass-panel {
            background: rgba(15, 23, 42, 0.45);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.05);
        }

        .glass-card-hover {
            transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .glass-card-hover:hover {
            transform: translateY(-6px);
            border-color: rgba(99, 102, 241, 0.3);
            background: rgba(15, 23, 42, 0.65);
            box-shadow: 0 15px 30px -10px rgba(99, 102, 241, 0.2);
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #020617;
        }

        ::-webkit-scrollbar-thumb {
            background: #1e293b;
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #6366f1;
        }

        /* Subtle load fade-in */
        @keyframes reveal {
            from {
                opacity: 0;
                transform: translateY(12px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-reveal {
            animation: reveal 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }

        /* Timeline styles */
        .timeline-line {
            background: linear-gradient(to bottom, #6366f1, #312e81 80%, transparent);
        }
    </style>
</head>

<body class="relative min-h-screen">
    <!-- Ambient backgrounds -->
    <div class="grid-glow top-[-200px] left-[-200px]"></div>
    <div class="grid-glow bottom-[10%] right-[-200px]" style="background: radial-gradient(circle, rgba(168, 85, 247, 0.12) 0%, rgba(0,0,0,0) 70%);"></div>

    <!-- Navigation Header -->
    <nav class="fixed top-0 left-0 right-0 z-50 transition-all duration-300 glass-panel border-b border-white/5">
        <div class="max-w-7xl mx-auto px-6 sm:px-8 lg:px-12">
            <div class="flex justify-between items-center h-20">
                <!-- Logo -->
                <a href="/" class="flex items-center space-x-3 text-xl font-bold tracking-wider text-white">
                    <span class="w-10 h-10 rounded-xl bg-gradient-to-tr from-brand-600 to-indigo-400 flex items-center justify-center text-white shadow-lg shadow-brand-500/20">N</span>
                    <span class="hidden sm:inline-block font-extrabold tracking-tight">NDE NYAMBI</span>
                </a>

                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center space-x-10">
                    <a href="/" class="text-sm tracking-wide font-medium <?php echo ($currentPage ?? '') === 'home' ? 'text-brand-500 font-semibold' : 'text-slate-300 hover:text-white'; ?> transition-colors">
                        Home
                    </a>
                    <a href="/about" class="text-sm tracking-wide font-medium <?php echo ($currentPage ?? '') === 'about' ? 'text-brand-500 font-semibold' : 'text-slate-300 hover:text-white'; ?> transition-colors">
                        About
                    </a>
                    <a href="/contact" class="text-sm tracking-wide font-medium <?php echo ($currentPage ?? '') === 'contact' ? 'text-brand-500 font-semibold' : 'text-slate-300 hover:text-white'; ?> transition-colors">
                        Contact
                    </a>
                </div>

                <!-- CTA Button -->
                <div class="hidden md:block">
                    <a href="<?php echo htmlspecialchars($personal['resume']); ?>" download class="gradient-border-btn">
                        <span class="gradient-border-btn-inner text-sm">Download CV</span>
                    </a>
                </div>

                <!-- Mobile Menu Button -->
                <button id="mobile-menu-btn" class="md:hidden p-2 text-slate-400 hover:text-white focus:outline-none">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path id="menu-icon" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div id="mobile-menu" class="hidden md:hidden border-t border-white/5 bg-dark-100/95 backdrop-blur-xl">
            <div class="px-6 py-6 space-y-4">
                <a href="/" class="block text-base font-medium text-slate-300 hover:text-white transition-colors <?php echo ($currentPage ?? '') === 'home' ? 'text-brand-500 font-bold' : ''; ?>">
                    Home
                </a>
                <a href="/about" class="block text-base font-medium text-slate-300 hover:text-white transition-colors <?php echo ($currentPage ?? '') === 'about' ? 'text-brand-500 font-bold' : ''; ?>">
                    About
                </a>
                <a href="/contact" class="block text-base font-medium text-slate-300 hover:text-white transition-colors <?php echo ($currentPage ?? '') === 'contact' ? 'text-brand-500 font-bold' : ''; ?>">
                    Contact
                </a>
                <a href="<?php echo htmlspecialchars($personal['resume']); ?>" download class="block text-center w-full py-3 mt-4 rounded-xl bg-brand-500 hover:bg-brand-600 font-medium text-white transition-colors">
                    Download CV
                </a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="pt-20 min-h-[calc(100vh-320px)] relative z-10">
        <?php echo $content; ?>
    </main>

    <!-- Footer -->
    <footer class="relative border-t border-white/5 bg-dark-200 py-16 z-10 overflow-hidden">
        <div class="max-w-7xl mx-auto px-6 sm:px-8 lg:px-12">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
                <!-- Branding -->
                <div class="space-y-4">
                    <a href="/" class="flex items-center space-x-3 text-xl font-bold tracking-wider text-white">
                        <span class="w-10 h-10 rounded-xl bg-gradient-to-tr from-brand-600 to-indigo-400 flex items-center justify-center text-white shadow-lg">N</span>
                        <span class="font-extrabold tracking-tight">NDE NYAMBI</span>
                    </a>
                    <p class="text-sm text-slate-400 max-w-sm leading-relaxed">
                        Senior Full Stack Engineer developing exceptional, high-performance web systems and AI-powered education solutions.
                    </p>
                </div>

                <!-- Navigation Links -->
                <div>
                    <h4 class="text-sm font-semibold tracking-wider text-slate-200 uppercase mb-4">Navigation</h4>
                    <ul class="space-y-3">
                        <li><a href="/" class="text-sm text-slate-400 hover:text-white transition-colors">Home</a></li>
                        <li><a href="/about" class="text-sm text-slate-400 hover:text-white transition-colors">About</a></li>
                        <li><a href="/contact" class="text-sm text-slate-400 hover:text-white transition-colors">Contact</a></li>
                    </ul>
                </div>

                <!-- Connect Socials -->
                <div>
                    <h4 class="text-sm font-semibold tracking-wider text-slate-200 uppercase mb-4">Connect</h4>
                    <div class="flex space-x-4 mb-4">
                        <?php foreach ($socials as $platform => $url): ?>
                            <a href="<?php echo htmlspecialchars($url); ?>" target="_blank" class="w-10 h-10 rounded-xl bg-white/5 hover:bg-brand-500/20 hover:text-brand-500 border border-white/10 flex items-center justify-center text-slate-400 transition-all">
                                <i class="fab fa-<?php echo htmlspecialchars($platform); ?> text-lg"></i>
                            </a>
                        <?php endforeach; ?>
                    </div>
                    <p class="text-xs text-slate-500">Available for contract, freelance & full-time roles.</p>
                </div>
            </div>

            <div class="border-t border-white/5 mt-12 pt-8 flex flex-col sm:flex-row items-center justify-between text-xs text-slate-500">
                <p>&copy; <?php echo date('Y'); ?> Nfor Nde Nyambi. All rights reserved.</p>
                <p class="mt-2 sm:mt-0">Powered by <a href="https://ndetek.com" target="_blank" class="text-brand-500 hover:underline">NdeTek</a></p>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script>
        // Mobile menu toggle
        const mobileMenuBtn = document.getElementById('mobile-menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        const menuIcon = document.getElementById('menu-icon');

        mobileMenuBtn.addEventListener('click', () => {
            const isHidden = mobileMenu.classList.toggle('hidden');
            if (isHidden) {
                menuIcon.setAttribute('d', 'M4 6h16M4 12h16M4 18h16');
            } else {
                // Change to 'X' icon
                menuIcon.setAttribute('d', 'M6 18L18 6M6 6l12 12');
            }
        });

        // Intersection Observer for scroll animation reveals
        const revealOptions = {
            threshold: 0.15,
            rootMargin: '0px'
        };

        const revealObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animate-reveal');
                    entry.target.style.opacity = '1';
                    revealObserver.unobserve(entry.target);
                }
            });
        }, revealOptions);

        document.querySelectorAll('.reveal-on-scroll').forEach(el => {
            el.style.opacity = '0';
            revealObserver.observe(el);
        });
    </script>
</body>

</html>