<?php ob_start(); ?>

<!-- Hero Section -->
<section class="py-20 relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-6 sm:px-8 lg:px-12 relative z-10">
        <div class="text-center mb-4 space-y-3">
            <h1 class="text-4xl sm:text-6xl font-extrabold text-white">
                Get In <span class="gradient-text">Touch</span>
            </h1>
            <p class="text-slate-400 max-w-2xl mx-auto text-base sm:text-lg">
                Let's discuss new projects, leadership roles, or collaboration opportunities.
            </p>
        </div>
    </div>
</section>

<!-- Contact Form and Details -->
<section class="pb-24 reveal-on-scroll">
    <div class="max-w-7xl mx-auto px-6 sm:px-8 lg:px-12">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-16 items-start">
            
            <!-- Contact Info -->
            <div class="lg:col-span-5 space-y-8">
                <div class="space-y-4">
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-white">Let's talk about your next project</h2>
                    <p class="text-slate-400 leading-relaxed text-sm sm:text-base">
                        Feel free to drop a message or reach out on any of my channels. I'm always open to talking about software engineering architecture, integrations, and performance optimizations.
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-6">
                    <!-- Email Card -->
                    <div class="glass-panel p-6 rounded-2xl border border-white/5 shadow-lg flex items-start space-x-4">
                        <div class="w-12 h-12 rounded-xl bg-brand-500/10 border border-brand-500/20 flex items-center justify-center text-brand-500 text-xl flex-shrink-0">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div>
                            <h3 class="text-sm font-bold text-slate-300">Email Address</h3>
                            <a href="mailto:<?php echo htmlspecialchars($personal['email']); ?>" class="text-base font-semibold text-brand-400 hover:underline"><?php echo htmlspecialchars($personal['email']); ?></a>
                        </div>
                    </div>

                    <!-- Phone Card -->
                    <div class="glass-panel p-6 rounded-2xl border border-white/5 shadow-lg flex items-start space-x-4">
                        <div class="w-12 h-12 rounded-xl bg-brand-500/10 border border-brand-500/20 flex items-center justify-center text-brand-500 text-xl flex-shrink-0">
                            <i class="fas fa-phone"></i>
                        </div>
                        <div>
                            <h3 class="text-sm font-bold text-slate-300">Phone Number</h3>
                            <a href="tel:<?php echo htmlspecialchars(str_replace(' ', '', $personal['phone'])); ?>" class="text-base font-semibold text-brand-400 hover:underline"><?php echo htmlspecialchars($personal['phone']); ?></a>
                        </div>
                    </div>

                    <!-- Location Card -->
                    <div class="glass-panel p-6 rounded-2xl border border-white/5 shadow-lg flex items-start space-x-4">
                        <div class="w-12 h-12 rounded-xl bg-brand-500/10 border border-brand-500/20 flex items-center justify-center text-brand-500 text-xl flex-shrink-0">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div>
                            <h3 class="text-sm font-bold text-slate-300">Location</h3>
                            <p class="text-base font-semibold text-slate-200"><?php echo htmlspecialchars($personal['city']); ?></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contact Form Card -->
            <div class="lg:col-span-7">
                <div class="glass-panel p-8 sm:p-10 rounded-3xl border border-white/5 shadow-2xl">
                    <form id="contact-form" class="space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label for="name" class="block text-sm font-medium text-slate-400">Your Name *</label>
                                <input type="text" id="name" name="name" required class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl focus:border-brand-500 focus:ring-1 focus:ring-brand-500/50 outline-none text-white transition-all text-sm">
                            </div>
                            <div class="space-y-2">
                                <label for="email" class="block text-sm font-medium text-slate-400">Your Email *</label>
                                <input type="email" id="email" name="email" required class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl focus:border-brand-500 focus:ring-1 focus:ring-brand-500/50 outline-none text-white transition-all text-sm">
                            </div>
                        </div>

                        <div class="space-y-2">
                            <label for="subject" class="block text-sm font-medium text-slate-400">Subject *</label>
                            <input type="text" id="subject" name="subject" required class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl focus:border-brand-500 focus:ring-1 focus:ring-brand-500/50 outline-none text-white transition-all text-sm">
                        </div>

                        <div class="space-y-2">
                            <label for="message" class="block text-sm font-medium text-slate-400">Message *</label>
                            <textarea id="message" name="message" rows="5" required class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl focus:border-brand-500 focus:ring-1 focus:ring-brand-500/50 outline-none text-white transition-all resize-none text-sm"></textarea>
                        </div>

                        <!-- Status Messages -->
                        <div id="form-loading" class="hidden text-center py-2">
                            <div class="inline-block animate-spin rounded-full h-8 w-8 border-4 border-brand-500 border-t-transparent"></div>
                            <p class="text-xs text-slate-400 mt-2">Sending message...</p>
                        </div>

                        <div id="form-success" class="hidden bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 px-4 py-3 rounded-xl text-sm">
                            <i class="fas fa-check-circle mr-2"></i>
                            <span>Message sent successfully! I'll get back to you soon.</span>
                        </div>

                        <div id="form-error" class="hidden bg-rose-500/10 border border-rose-500/20 text-rose-400 px-4 py-3 rounded-xl text-sm">
                            <i class="fas fa-exclamation-circle mr-2"></i>
                            <span id="error-message">Something went wrong. Please try again.</span>
                        </div>

                        <button type="submit" class="w-full py-4 bg-brand-500 hover:bg-brand-600 text-white font-semibold rounded-xl shadow-lg shadow-brand-500/10 transition-colors">
                            Send Message
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Maps Section -->
<section class="py-24 bg-dark-100/50 border-t border-white/5 reveal-on-scroll">
    <div class="max-w-7xl mx-auto px-6 sm:px-8 lg:px-12">
        <div class="max-w-3xl mx-auto text-center mb-16 space-y-3">
            <h2 class="text-3xl font-bold text-white">Find Me Here</h2>
            <p class="text-slate-400">Based in <?php echo htmlspecialchars($personal['city']); ?></p>
        </div>

        <div class="glass-panel p-3 rounded-3xl border border-white/5 shadow-2xl">
            <div class="aspect-video w-full rounded-2xl overflow-hidden bg-slate-900 border border-white/5">
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d127236.94937778394!2d9.185366999999999!3d4.153333!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x1061250ba68e0ae1%3A0xf99208447008e7f1!2sBuea!5e0!3m2!1sen!2scm!4v1234567890123!5m2!1sen!2scm"
                    width="100%"
                    height="100%"
                    style="border:0; filter: invert(90%) hue-rotate(180deg);"
                    allowfullscreen=""
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>
        </div>
    </div>
</section>

<script>
    // Contact Form Handling
    const form = document.getElementById('contact-form');
    const loading = document.getElementById('form-loading');
    const success = document.getElementById('form-success');
    const error = document.getElementById('form-error');
    const errorMessage = document.getElementById('error-message');

    form.addEventListener('submit', async (e) => {
        e.preventDefault();

        // Hide all messages
        loading.classList.remove('hidden');
        success.classList.add('hidden');
        error.classList.add('hidden');

        // Get form data
        const formData = {
            name: document.getElementById('name').value,
            email: document.getElementById('email').value,
            subject: document.getElementById('subject').value,
            message: document.getElementById('message').value
        };

        try {
            const response = await fetch('/api/contact', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(formData)
            });

            const data = await response.json();

            loading.classList.add('hidden');

            if (data.success) {
                success.classList.remove('hidden');
                form.reset();

                // Hide success message after 5 seconds
                setTimeout(() => {
                    success.classList.add('hidden');
                }, 5000);
            } else {
                error.classList.remove('hidden');
                errorMessage.textContent = data.message || 'Something went wrong. Please try again.';
            }
        } catch (err) {
            loading.classList.add('hidden');
            error.classList.remove('hidden');
            errorMessage.textContent = 'Network error. Please check your connection and try again.';
        }
    });
</script>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/layout.php';
?>