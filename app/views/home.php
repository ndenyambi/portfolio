<?php ob_start(); ?>

<!-- Hero Section -->
<section class="min-h-screen flex items-center justify-center bg-gradient-to-br from-blue-50 via-purple-50 to-pink-50 relative overflow-hidden">
    <!-- Animated background elements -->
    <div class="absolute inset-0 overflow-hidden">
        <div class="absolute -top-40 -right-40 w-80 h-80 bg-purple-300 rounded-full mix-blend-multiply filter blur-xl opacity-70 animate-blob"></div>
        <div class="absolute -bottom-40 -left-40 w-80 h-80 bg-blue-300 rounded-full mix-blend-multiply filter blur-xl opacity-70 animate-blob animation-delay-2000"></div>
        <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-80 h-80 bg-pink-300 rounded-full mix-blend-multiply filter blur-xl opacity-70 animate-blob animation-delay-4000"></div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <!-- Text Content -->
            <div class="text-center lg:text-left">
                <h1 class="text-5xl md:text-6xl lg:text-7xl font-bold text-gray-900 mb-6">
                    Hi, I'm <span class="gradient-text"><?php echo $personal['name']; ?></span>
                </h1>
                <h2 class="text-2xl md:text-3xl text-gray-700 mb-6">
                    <?php echo $personal['title']; ?>
                </h2>
                <p class="text-lg text-gray-600 mb-8 max-w-2xl">
                    Passionate about creating innovative web solutions with <?php echo date('Y') - 2020; ?>+ years of experience.
                    Specializing in React, Node.js, Laravel, and modern web technologies.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
                    <a href="/contact" class="gradient-bg text-white px-8 py-4 rounded-full font-semibold hover:opacity-90 transition-opacity">
                        Get In Touch
                    </a>
                    <a href="/about" class="bg-white text-gray-800 px-8 py-4 rounded-full font-semibold border-2 border-gray-300 hover:border-primary transition-colors">
                        Learn More
                    </a>
                </div>

                <!-- Social Links -->
                <div class="flex gap-4 mt-8 justify-center lg:justify-start">
                    <?php foreach ($socials as $platform => $url): ?>
                        <a href="<?php echo $url; ?>" target="_blank" class="w-12 h-12 bg-white rounded-full flex items-center justify-center text-gray-700 hover:text-primary hover:shadow-lg transition-all">
                            <i class="fab fa-<?php echo $platform; ?> text-xl"></i>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Image -->
            <div class="flex justify-center lg:justify-end">
                <div class="relative">
                    <div class="absolute inset-0 gradient-bg rounded-full blur-3xl opacity-30"></div>
                    <img src="<?php echo $personal['image']; ?>" alt="<?php echo $personal['name']; ?>" class="relative rounded-full w-64 h-64 md:w-96 md:h-96 object-cover shadow-2xl border-8 border-white">
                </div>
            </div>
        </div>
    </div>

    <!-- Scroll Indicator -->
    <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 animate-bounce">
        <i class="fas fa-chevron-down text-3xl text-gray-400"></i>
    </div>
</section>

<!-- Skills Section -->
<section class="py-20 bg-white fade-in-section">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">
                My <span class="gradient-text">Skills</span>
            </h2>
            <p class="text-xl text-gray-600">Technologies and tools I work with</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <?php foreach ($skills as $skill => $percentage): ?>
                <div class="bg-gray-50 p-6 rounded-2xl card-hover">
                    <div class="flex justify-between items-center mb-3">
                        <h3 class="font-semibold text-gray-800"><?php echo $skill; ?></h3>
                        <span class="text-primary font-bold"><?php echo $percentage; ?>%</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-3">
                        <div class="skill-bar gradient-bg h-3 rounded-full" style="width: 0%" data-width="<?php echo $percentage; ?>%"></div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Services Section -->
<section class="py-20 bg-gray-50 fade-in-section">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">
                My <span class="gradient-text">Services</span>
            </h2>
            <p class="text-xl text-gray-600">What I can do for you</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <?php foreach ($services as $service): ?>
                <div class="bg-white p-8 rounded-2xl shadow-lg card-hover text-center">
                    <div class="text-5xl mb-4"><?php echo $service['icon']; ?></div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3"><?php echo $service['title']; ?></h3>
                    <p class="text-gray-600"><?php echo $service['description']; ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Experience Section -->
<section class="py-20 bg-white fade-in-section">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">
                Work <span class="gradient-text">Experience</span>
            </h2>
            <p class="text-xl text-gray-600">My professional journey</p>
        </div>

        <div class="space-y-8">
            <?php foreach ($experience as $exp): ?>
                <div class="bg-gradient-to-r from-blue-50 to-purple-50 p-8 rounded-2xl card-hover">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-4">
                        <div>
                            <h3 class="text-2xl font-bold text-gray-900"><?php echo $exp['position']; ?></h3>
                            <p class="text-lg text-primary font-semibold"><?php echo $exp['company']; ?></p>
                        </div>
                        <div class="mt-2 md:mt-0">
                            <span class="inline-block bg-white px-4 py-2 rounded-full text-sm font-semibold text-gray-700">
                                <i class="far fa-calendar-alt mr-2"></i><?php echo $exp['year']; ?>
                            </span>
                        </div>
                    </div>
                    <p class="text-gray-700"><?php echo $exp['description']; ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-20 gradient-bg fade-in-section">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-4xl md:text-5xl font-bold text-white mb-6">
            Ready to start a project?
        </h2>
        <p class="text-xl text-white/90 mb-8 max-w-2xl mx-auto">
            Let's work together to bring your ideas to life. Get in touch and let's discuss your next project.
        </p>
        <a href="/contact" class="inline-block bg-white text-primary px-8 py-4 rounded-full font-semibold hover:shadow-2xl transition-shadow">
            Contact Me Now
        </a>
    </div>
</section>

<style>
    @keyframes blob {
        0% {
            transform: translate(0px, 0px) scale(1);
        }

        33% {
            transform: translate(30px, -50px) scale(1.1);
        }

        66% {
            transform: translate(-20px, 20px) scale(0.9);
        }

        100% {
            transform: translate(0px, 0px) scale(1);
        }
    }

    .animate-blob {
        animation: blob 7s infinite;
    }

    .animation-delay-2000 {
        animation-delay: 2s;
    }

    .animation-delay-4000 {
        animation-delay: 4s;
    }
</style>

<script>
    // Animate skill bars on scroll
    const skillBars = document.querySelectorAll('.skill-bar');

    const skillObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const bar = entry.target;
                const width = bar.getAttribute('data-width');
                setTimeout(() => {
                    bar.style.width = width;
                }, 100);
                skillObserver.unobserve(bar);
            }
        });
    }, {
        threshold: 0.5
    });

    skillBars.forEach(bar => skillObserver.observe(bar));
</script>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/layout.php';
?>