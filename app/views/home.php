<?php ob_start(); ?>

<!-- Hero Section -->
<section class="min-h-[90vh] flex items-center justify-center relative overflow-hidden px-6 sm:px-8 lg:px-12 py-16">
    <div class="max-w-7xl mx-auto w-full relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-16 items-center">
            
            <!-- Hero Text -->
            <div class="lg:col-span-7 text-center lg:text-left space-y-6">
                <div class="inline-flex items-center space-x-2 bg-brand-500/10 text-brand-500 px-4 py-2 rounded-full border border-brand-500/20 text-xs font-semibold uppercase tracking-wider">
                    <span class="w-2 h-2 rounded-full bg-brand-500 animate-pulse"></span>
                    <span>Available for Opportunities</span>
                </div>
                <h1 class="text-4xl sm:text-5xl lg:text-7xl font-extrabold tracking-tight leading-tight text-white">
                    Hi, I'm <span class="gradient-text"><?php echo htmlspecialchars($personal['name']); ?></span>
                </h1>
                <h2 class="text-2xl sm:text-3xl font-bold text-slate-300">
                    <?php echo htmlspecialchars($personal['title']); ?>
                </h2>
                <p class="text-base sm:text-lg text-slate-400 max-w-2xl leading-relaxed">
                    Senior Full Stack Engineer with 6+ years of experience across JavaScript and PHP ecosystems. 
                    Specialized in Next.js, NestJS, Laravel, React Native, and MySQL, building scalable, AI-powered applications.
                </p>
                <div class="flex flex-wrap gap-4 justify-center lg:justify-start pt-4">
                    <a href="/contact" class="px-8 py-4 bg-gradient-to-tr from-brand-600 to-indigo-500 hover:from-brand-500 hover:to-indigo-400 text-white rounded-2xl font-semibold shadow-lg shadow-brand-500/25 transition-all transform hover:-translate-y-0.5">
                        Get In Touch
                    </a>
                    <a href="/about" class="px-8 py-4 bg-white/5 hover:bg-white/10 text-white rounded-2xl font-semibold border border-white/10 transition-all transform hover:-translate-y-0.5">
                        Learn More
                    </a>
                </div>

                <!-- Quick Stats / Social Links -->
                <div class="flex flex-wrap gap-4 pt-6 justify-center lg:justify-start items-center">
                    <?php foreach ($socials as $platform => $url): ?>
                        <a href="<?php echo htmlspecialchars($url); ?>" target="_blank" class="w-12 h-12 rounded-2xl bg-white/5 hover:bg-brand-500/20 hover:text-brand-500 border border-white/10 flex items-center justify-center text-slate-400 transition-all">
                            <i class="fab fa-<?php echo htmlspecialchars($platform); ?> text-xl"></i>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Profile Image Container -->
            <div class="lg:col-span-5 flex justify-center lg:justify-end">
                <div class="relative group">
                    <!-- Background glows -->
                    <div class="absolute inset-0 bg-gradient-to-tr from-brand-500 to-purple-500 rounded-3xl blur-3xl opacity-30 group-hover:opacity-40 transition-opacity duration-500"></div>
                    
                    <!-- Decorative border frame -->
                    <div class="relative glass-panel p-3 rounded-3xl border border-white/10 overflow-hidden shadow-2xl">
                        <img src="<?php echo htmlspecialchars($personal['image']); ?>" alt="<?php echo htmlspecialchars($personal['name']); ?>" class="rounded-2xl w-72 h-72 sm:w-80 sm:h-80 lg:w-96 lg:h-96 object-cover transform hover:scale-[1.02] transition-transform duration-500">
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Skills Section -->
<section class="py-24 bg-dark-100/50 border-y border-white/5 reveal-on-scroll">
    <div class="max-w-7xl mx-auto px-6 sm:px-8 lg:px-12">
        <div class="max-w-3xl mx-auto text-center mb-16 space-y-3">
            <h2 class="text-3xl sm:text-4xl font-bold tracking-tight text-white">
                Technical <span class="gradient-text">Expertise</span>
            </h2>
            <p class="text-slate-400">Core engineering stack, languages, and frameworks that I leverage to build scalable software.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 lg:gap-8">
            <?php foreach ($skills as $skill => $percentage): ?>
                <div class="glass-panel p-6 rounded-2xl border border-white/5 shadow-sm space-y-3">
                    <div class="flex justify-between items-center">
                        <h3 class="font-medium text-slate-200"><?php echo htmlspecialchars($skill); ?></h3>
                        <span class="text-brand-500 font-bold text-sm"><?php echo htmlspecialchars($percentage); ?>%</span>
                    </div>
                    <div class="w-full bg-white/5 rounded-full h-2">
                        <div class="skill-bar bg-gradient-to-r from-brand-600 to-indigo-400 h-2 rounded-full" style="width: 0%" data-width="<?php echo htmlspecialchars($percentage); ?>%"></div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Services Section -->
<section class="py-24 reveal-on-scroll">
    <div class="max-w-7xl mx-auto px-6 sm:px-8 lg:px-12">
        <div class="max-w-3xl mx-auto text-center mb-20 space-y-3">
            <h2 class="text-3xl sm:text-4xl font-bold tracking-tight text-white">
                What I <span class="gradient-text">Deliver</span>
            </h2>
            <p class="text-slate-400">Comprehensive software engineering services spanning full product lifecycles.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <?php foreach ($services as $service): ?>
                <div class="glass-panel p-8 rounded-2xl border border-white/5 glass-card-hover flex flex-col justify-between">
                    <div class="space-y-4">
                        <div class="w-14 h-14 rounded-2xl bg-brand-500/10 border border-brand-500/20 flex items-center justify-center text-3xl">
                            <?php echo $service['icon']; ?>
                        </div>
                        <h3 class="text-xl font-bold text-white"><?php echo htmlspecialchars($service['title']); ?></h3>
                        <p class="text-slate-400 text-sm leading-relaxed"><?php echo htmlspecialchars($service['description']); ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Work Experience Section -->
<section class="py-24 bg-dark-100/50 border-t border-white/5 reveal-on-scroll">
    <div class="max-w-7xl mx-auto px-6 sm:px-8 lg:px-12">
        <div class="max-w-3xl mx-auto text-center mb-20 space-y-3">
            <h2 class="text-3xl sm:text-4xl font-bold tracking-tight text-white">
                Professional <span class="gradient-text">Journey</span>
            </h2>
            <p class="text-slate-400">A timeline of leading teams, engineering products, and delivering impactful results.</p>
        </div>

        <div class="relative max-w-4xl mx-auto">
            <!-- Central timeline indicator (vertical) -->
            <div class="absolute left-4 md:left-1/2 top-0 bottom-0 w-0.5 timeline-line transform -translate-x-1/2"></div>

            <div class="space-y-12">
                <?php foreach ($experience as $index => $exp): ?>
                    <div class="relative flex flex-col md:flex-row items-stretch <?php echo $index % 2 === 0 ? '' : 'md:flex-row-reverse'; ?>">
                        
                        <!-- Spacing column for desktop -->
                        <div class="w-full md:w-1/2 hidden md:block px-8"></div>
                        
                        <!-- Timeline circle node -->
                        <div class="absolute left-4 md:left-1/2 w-4 h-4 bg-brand-500 border-4 border-dark-200 rounded-full transform -translate-x-1/2 top-8 z-10"></div>
                        
                        <!-- Content Card -->
                        <div class="w-full md:w-1/2 pl-12 md:pl-0 md:px-8">
                            <div class="glass-panel p-8 rounded-2xl border border-white/5 hover:border-brand-500/30 transition-all duration-300 shadow-xl space-y-4">
                                <span class="inline-flex items-center space-x-1.5 text-xs text-brand-500 font-semibold bg-brand-500/10 px-3 py-1 rounded-full border border-brand-500/20">
                                    <i class="far fa-calendar mr-1"></i><?php echo htmlspecialchars($exp['year']); ?>
                                </span>
                                <div>
                                    <h3 class="text-xl font-bold text-white"><?php echo htmlspecialchars($exp['position']); ?></h3>
                                    <p class="text-brand-500 font-medium text-sm mt-0.5"><?php echo htmlspecialchars($exp['company']); ?></p>
                                </div>
                                <p class="text-slate-400 text-sm leading-relaxed"><?php echo htmlspecialchars($exp['description']); ?></p>
                            </div>
                        </div>

                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action (CTA) -->
<section class="py-24 relative overflow-hidden border-t border-white/5 reveal-on-scroll">
    <!-- Overlay Gradient background -->
    <div class="absolute inset-0 bg-gradient-to-tr from-brand-900/30 to-indigo-900/30 opacity-70 z-0"></div>
    
    <div class="max-w-4xl mx-auto text-center px-6 relative z-10 space-y-6">
        <h2 class="text-3xl sm:text-5xl font-extrabold text-white">
            Let's build something exceptional together
        </h2>
        <p class="text-slate-400 text-base sm:text-lg max-w-2xl mx-auto leading-relaxed">
            Whether you want to construct a secure web app, scale your backend, or need fractional tech leadership, I am ready to collaborate.
        </p>
        <div class="pt-4">
            <a href="/contact" class="px-8 py-4 bg-brand-500 hover:bg-brand-600 text-white font-semibold rounded-2xl shadow-xl shadow-brand-500/10 transition-colors inline-block">
                Contact Me Now
            </a>
        </div>
    </div>
</section>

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
        threshold: 0.2
    });

    skillBars.forEach(bar => skillObserver.observe(bar));
</script>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/layout.php';
?>