<?php ob_start(); ?>

<!-- Hero Section -->
<section class="py-20 relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-6 sm:px-8 lg:px-12 relative z-10">
        <div class="text-center mb-4 space-y-3">
            <h1 class="text-4xl sm:text-6xl font-extrabold text-white">
                About <span class="gradient-text">Me</span>
            </h1>
            <p class="text-slate-400 max-w-2xl mx-auto text-base sm:text-lg">
                My career trajectory, educational background, and engineering philosophy.
            </p>
        </div>
    </div>
</section>

<!-- About Details -->
<section class="pb-24 reveal-on-scroll">
    <div class="max-w-7xl mx-auto px-6 sm:px-8 lg:px-12">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-16 items-start">
            
            <!-- Left Info Cards -->
            <div class="lg:col-span-5 space-y-8">
                <!-- Personal Info Glass Card -->
                <div class="glass-panel p-8 rounded-3xl border border-white/5 shadow-2xl space-y-6">
                    <h3 class="text-xl font-bold text-white tracking-wide border-b border-white/5 pb-4">Personal Details</h3>
                    <div class="grid grid-cols-1 gap-4">
                        <div class="flex items-center space-x-4">
                            <div class="w-10 h-10 rounded-xl bg-brand-500/10 flex items-center justify-center text-brand-500">
                                <i class="fas fa-birthday-cake text-base"></i>
                            </div>
                            <div>
                                <p class="text-xs text-slate-500 font-medium">Birthday</p>
                                <p class="text-sm font-semibold text-slate-200">August 30, 2003</p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-4">
                            <div class="w-10 h-10 rounded-xl bg-brand-500/10 flex items-center justify-center text-brand-500">
                                <i class="fas fa-globe text-base"></i>
                            </div>
                            <div>
                                <p class="text-xs text-slate-500 font-medium">Nationality</p>
                                <p class="text-sm font-semibold text-slate-200">Cameroonian</p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-4">
                            <div class="w-10 h-10 rounded-xl bg-brand-500/10 flex items-center justify-center text-brand-500">
                                <i class="fas fa-map-marker-alt text-base"></i>
                            </div>
                            <div>
                                <p class="text-xs text-slate-500 font-medium">Location</p>
                                <p class="text-sm font-semibold text-slate-200"><?php echo htmlspecialchars($personal['city']); ?></p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-4">
                            <div class="w-10 h-10 rounded-xl bg-brand-500/10 flex items-center justify-center text-brand-500">
                                <i class="fas fa-envelope text-base"></i>
                            </div>
                            <div>
                                <p class="text-xs text-slate-500 font-medium">Email</p>
                                <a href="mailto:<?php echo htmlspecialchars($personal['email']); ?>" class="text-sm font-semibold text-brand-400 hover:underline"><?php echo htmlspecialchars($personal['email']); ?></a>
                            </div>
                        </div>
                        <div class="flex items-center space-x-4">
                            <div class="w-10 h-10 rounded-xl bg-brand-500/10 flex items-center justify-center text-brand-500">
                                <i class="fas fa-briefcase text-base"></i>
                            </div>
                            <div>
                                <p class="text-xs text-slate-500 font-medium">Status</p>
                                <p class="text-sm font-semibold text-slate-200"><?php echo htmlspecialchars($personal['freelance']); ?></p>
                            </div>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-white/5">
                        <a href="<?php echo htmlspecialchars($personal['resume']); ?>" download class="w-full text-center py-3 bg-gradient-to-tr from-brand-600 to-indigo-500 hover:from-brand-500 hover:to-indigo-400 text-white font-semibold rounded-xl inline-block transition-colors shadow-lg shadow-brand-500/10 text-sm">
                            <i class="fas fa-download mr-2"></i>Download Full Resume
                        </a>
                    </div>
                </div>
            </div>

            <!-- Right Profile Text -->
            <div class="lg:col-span-7 space-y-6 text-slate-300 leading-relaxed text-base">
                <h2 class="text-2xl sm:text-3xl font-extrabold text-white">
                    Hi, I'm <span class="gradient-text"><?php echo htmlspecialchars($personal['name']); ?></span>
                </h2>
                <p>
                    I currently lead a 10-person engineering team at <span class="text-white font-semibold">NdeTek</span>, where we build and scale AI-powered educational platforms, serving thousands of students across Cameroon. I specialize in designing flexible frontend architectures, building high-performing backend APIs, and establishing standardized GitLab version control workflows.
                </p>
                <p>
                    Throughout my career, I've had the opportunity to deliver measurable performance improvements and lead developer teams at remote and local organizations, such as Yaakyi (UK), Zinger Systems, and Wandaprep. My engineering philosophy centers on removing development bottlenecks, automating content production, and helping companies scale.
                </p>
                <p>
                    I enjoy mentoring junior engineers and developers, fostering collaborative team spaces, and maintaining modern code quality standards.
                </p>
            </div>

        </div>
    </div>
</section>

<!-- Education & Journey Section -->
<section class="py-24 bg-dark-100/50 border-t border-white/5 reveal-on-scroll">
    <div class="max-w-7xl mx-auto px-6 sm:px-8 lg:px-12">
        <div class="max-w-3xl mx-auto text-center mb-16 space-y-3">
            <h2 class="text-3xl sm:text-4xl font-bold tracking-tight text-white">
                Education
            </h2>
            <p class="text-slate-400">My academic path and training in software engineering.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-5xl mx-auto">
            <?php foreach ($education as $edu): ?>
                <div class="glass-panel p-8 rounded-2xl border border-white/5 hover:border-brand-500/30 transition-all duration-300 space-y-4">
                    <span class="inline-flex items-center space-x-1.5 text-xs text-brand-500 font-semibold bg-brand-500/10 px-3 py-1 rounded-full border border-brand-500/20">
                        <i class="far fa-calendar mr-1"></i><?php echo htmlspecialchars($edu['year']); ?>
                    </span>
                    <div>
                        <h3 class="text-xl font-bold text-white"><?php echo htmlspecialchars($edu['certificate']); ?></h3>
                        <p class="text-brand-500 font-medium text-sm mt-0.5"><?php echo htmlspecialchars($edu['grade']); ?></p>
                        <p class="text-xs text-slate-500 mt-1"><?php echo htmlspecialchars($edu['institution']); ?></p>
                    </div>
                    <p class="text-slate-400 text-sm leading-relaxed"><?php echo htmlspecialchars($edu['description']); ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/layout.php';
?>