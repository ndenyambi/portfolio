<!DOCTYPE html>
<html lang="en" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title ?? 'Nfor Nde Nyambi - Portfolio'; ?></title>
    <meta name="description" content="Passionate Senior Software Engineer with expertise in React, Node.js, Laravel, and modern web technologies.">

    <meta name="author" content="Nfor Nde Nyambi">
    <link rel="canonical" href="https://nde.ndetek.com/">

    <!-- Open Graph (Facebook, LinkedIn, etc.) -->
    <meta property="og:title" content="Nfor Nde Nyambi - Portfolio">
    <meta property="og:description" content="Passionate Senior Software Engineer with expertise in React, Node.js, Laravel, and modern web technologies.">
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://nde.ndetek.com/">
    <meta property="og:image" content="https://nde.ndetek.com/assets/img/nde.png">
    <meta property=" og:site_name" content="Nfor Nde Nyambi - Portfolio">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Nfor Nde Nyambi - Portfolio">
    <meta name="twitter:description" content="Passionate Senior Software Engineer with expertise in React, Node.js, Laravel, and modern web technologies.">
    <meta name="twitter:image" content="https://nde.ndetek.com/assets/img/nde.png">

    <link rel="icon" href="/assets/img/icon.png" type="image/png">


    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Tailwind Config -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#3B82F6',
                        secondary: '#8B5CF6',
                        dark: '#0F172A',
                        light: '#F8FAFC'
                    }
                }
            }
        }
    </script>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Custom Styles -->
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        .gradient-text {
            background: linear-gradient(135deg, #3B82F6 0%, #8B5CF6 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .gradient-bg {
            background: linear-gradient(135deg, #3B82F6 0%, #8B5CF6 100%);
        }

        .card-hover {
            transition: all 0.3s ease;
        }

        .card-hover:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        }

        /* Smooth scroll */
        html {
            scroll-behavior: smooth;
        }

        /* Mobile menu animation */
        .mobile-menu {
            transition: transform 0.3s ease-in-out, opacity 0.3s ease-in-out;
        }

        .mobile-menu.hidden {
            transform: translateX(100%);
            opacity: 0;
        }

        /* Loading animation */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fade-in {
            animation: fadeIn 0.6s ease-out forwards;
        }

        /* Skill bar animation */
        .skill-bar {
            transition: width 1.5s ease-in-out;
        }
    </style>
</head>

<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="fixed w-full bg-white/90 backdrop-blur-sm shadow-sm z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Logo -->
                <a href="/" class="text-2xl font-bold gradient-text">
                    <img src="/assets/img/logo.png" alt="Nfor Nde Nyambi" class="w-20 object-contain">
                </a>

                <!-- Desktop Menu -->
                <div class="hidden md:flex space-x-8">
                    <a href="/" class="nav-link <?php echo ($currentPage ?? '') === 'home' ? 'text-primary font-semibold' : 'text-gray-700 hover:text-primary'; ?> transition-colors">
                        Home
                    </a>
                    <a href="/about" class="nav-link <?php echo ($currentPage ?? '') === 'about' ? 'text-primary font-semibold' : 'text-gray-700 hover:text-primary'; ?> transition-colors">
                        About
                    </a>
                    <a href="/contact" class="nav-link <?php echo ($currentPage ?? '') === 'contact' ? 'text-primary font-semibold' : 'text-gray-700 hover:text-primary'; ?> transition-colors">
                        Contact
                    </a>
                </div>

                <!-- CTA Button -->
                <div class="hidden md:block">
                    <a href="<?php echo $personal['resume']; ?>" download class="gradient-bg text-white px-6 py-2 rounded-full hover:opacity-90 transition-opacity">
                        Download CV
                    </a>
                </div>

                <!-- Mobile Menu Button -->
                <button id="mobile-menu-btn" class="md:hidden text-gray-700 focus:outline-none">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div id="mobile-menu" class="mobile-menu hidden md:hidden bg-white border-t">
            <div class="px-4 py-4 space-y-3">
                <a href="/" class="block text-gray-700 hover:text-primary transition-colors <?php echo ($currentPage ?? '') === 'home' ? 'font-semibold text-primary' : ''; ?>">
                    Home
                </a>
                <a href="/about" class="block text-gray-700 hover:text-primary transition-colors <?php echo ($currentPage ?? '') === 'about' ? 'font-semibold text-primary' : ''; ?>">
                    About
                </a>
                <a href="/contact" class="block text-gray-700 hover:text-primary transition-colors <?php echo ($currentPage ?? '') === 'contact' ? 'font-semibold text-primary' : ''; ?>">
                    Contact
                </a>
                <a href="<?php echo $personal['resume']; ?>" download class="block gradient-bg text-white px-6 py-2 rounded-full text-center hover:opacity-90 transition-opacity">
                    Download CV
                </a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="pt-16">
        <?php echo $content; ?>
    </main>

    <!-- Footer -->
    <footer class="bg-dark text-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- About -->
                <div>
                    <h3 class="text-2xl font-bold gradient-text mb-4">
                        <img src="/assets/img/logo_2.png" alt="Nfor Nde Nyambi" class="w-36 object-cover">
                    </h3>
                    <p class="text-gray-400">
                        Passionate Senior Software Engineer building innovative solutions for the web.
                    </p>
                </div>

                <!-- Quick Links -->
                <div>
                    <h4 class="text-lg font-semibold mb-4">Quick Links</h4>
                    <ul class="space-y-2">
                        <li><a href="/" class="text-gray-400 hover:text-primary transition-colors">Home</a></li>
                        <li><a href="/about" class="text-gray-400 hover:text-primary transition-colors">About</a></li>
                        <li><a href="/contact" class="text-gray-400 hover:text-primary transition-colors">Contact</a></li>
                    </ul>
                </div>

                <!-- Social -->
                <div>
                    <h4 class="text-lg font-semibold mb-4">Connect</h4>
                    <div class="flex space-x-4">
                        <?php foreach ($socials as $platform => $url): ?>
                            <a href="<?php echo $url; ?>" target="_blank" class="text-gray-400 hover:text-primary transition-colors text-xl">
                                <i class="fab fa-<?php echo $platform; ?>"></i>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <div class="border-t border-gray-800 mt-8 pt-8 text-center text-gray-400">
                <p>&copy; <?php echo date('Y'); ?> Nfor Nde Nyambi. Powered by <a href="https://ndetek.com" target="_blank" class="text-primary hover:underline">NdeTek</a></p>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script>
        // Mobile menu toggle
        const mobileMenuBtn = document.getElementById('mobile-menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');

        mobileMenuBtn.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });

        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Animate elements on scroll
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -100px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animate-fade-in');
                }
            });
        }, observerOptions);

        document.querySelectorAll('.fade-in-section').forEach(el => {
            observer.observe(el);
        });
    </script>
</body>

</html>