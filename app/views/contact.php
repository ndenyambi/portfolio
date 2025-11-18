<?php ob_start(); ?>

<!-- Hero Section -->
<section class="py-20 bg-gradient-to-br from-blue-50 via-purple-50 to-pink-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h1 class="text-5xl md:text-6xl font-bold text-gray-900 mb-6">
                Get In <span class="gradient-text">Touch</span>
            </h1>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                Have a project in mind or just want to say hi? Feel free to reach out!
            </p>
        </div>
    </div>
</section>

<!-- Contact Section -->
<section class="py-20 bg-white fade-in-section">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
            <!-- Contact Info -->
            <div>
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-6">
                    Let's talk about your project
                </h2>
                <p class="text-lg text-gray-600 mb-8">
                    I'm always interested in hearing about new projects and opportunities. Whether you have a question or just want to say hi, I'll try my best to get back to you!
                </p>

                <!-- Contact Cards -->
                <div class="space-y-6">
                    <!-- Email -->
                    <div class="flex items-start space-x-4 p-6 bg-gradient-to-r from-blue-50 to-purple-50 rounded-2xl card-hover">
                        <div class="bg-white p-4 rounded-full">
                            <i class="fas fa-envelope text-primary text-2xl"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-1">Email</h3>
                            <a href="mailto:<?php echo $personal['email']; ?>" class="text-primary hover:underline">
                                <?php echo $personal['email']; ?>
                            </a>
                        </div>
                    </div>

                    <!-- Phone -->
                    <div class="flex items-start space-x-4 p-6 bg-gradient-to-r from-purple-50 to-pink-50 rounded-2xl card-hover">
                        <div class="bg-white p-4 rounded-full">
                            <i class="fas fa-phone text-primary text-2xl"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-1">Phone</h3>
                            <a href="tel:<?php echo $personal['phone']; ?>" class="text-primary hover:underline">
                                <?php echo $personal['phone']; ?>
                            </a>
                        </div>
                    </div>

                    <!-- Location -->
                    <div class="flex items-start space-x-4 p-6 bg-gradient-to-r from-pink-50 to-blue-50 rounded-2xl card-hover">
                        <div class="bg-white p-4 rounded-full">
                            <i class="fas fa-map-marker-alt text-primary text-2xl"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-1">Location</h3>
                            <p class="text-gray-700"><?php echo $personal['city']; ?></p>
                        </div>
                    </div>
                </div>

                <!-- Social Links -->
                <div class="mt-8">
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">Connect with me</h3>
                    <div class="flex gap-4">
                        <?php foreach ($socials as $platform => $url): ?>
                            <a href="<?php echo $url; ?>" target="_blank" class="w-12 h-12 bg-gradient-to-r from-blue-500 to-purple-500 rounded-full flex items-center justify-center text-white hover:shadow-lg transition-all transform hover:scale-110">
                                <i class="fab fa-<?php echo $platform; ?> text-xl"></i>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="bg-gray-50 p-8 rounded-3xl shadow-lg">
                <form id="contact-form" class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">
                                Your Name *
                            </label>
                            <input type="text" id="name" name="name" required class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition-all">
                        </div>

                        <div>
                            <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">
                                Your Email *
                            </label>
                            <input type="email" id="email" name="email" required class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition-all">
                        </div>
                    </div>

                    <div>
                        <label for="subject" class="block text-sm font-semibold text-gray-700 mb-2">
                            Subject *
                        </label>
                        <input type="text" id="subject" name="subject" required class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition-all">
                    </div>

                    <div>
                        <label for="message" class="block text-sm font-semibold text-gray-700 mb-2">
                            Message *
                        </label>
                        <textarea id="message" name="message" rows="6" required class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition-all resize-none"></textarea>
                    </div>

                    <!-- Status Messages -->
                    <div id="form-loading" class="hidden text-center">
                        <div class="inline-block animate-spin rounded-full h-8 w-8 border-4 border-primary border-t-transparent"></div>
                        <p class="text-gray-600 mt-2">Sending message...</p>
                    </div>

                    <div id="form-success" class="hidden bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-xl">
                        <i class="fas fa-check-circle mr-2"></i>
                        <span>Message sent successfully! I'll get back to you soon.</span>
                    </div>

                    <div id="form-error" class="hidden bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl">
                        <i class="fas fa-exclamation-circle mr-2"></i>
                        <span id="error-message">Something went wrong. Please try again.</span>
                    </div>

                    <button type="submit" class="w-full gradient-bg text-white px-8 py-4 rounded-xl font-semibold hover:opacity-90 transition-opacity">
                        Send Message
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- Map Section (Optional) -->
<section class="py-20 bg-gray-50 fade-in-section">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">
                Find Me Here
            </h2>
            <p class="text-lg text-gray-600">Based in <?php echo $personal['city']; ?></p>
        </div>

        <div class="bg-white p-4 rounded-3xl shadow-lg">
            <div class="aspect-video w-full rounded-2xl overflow-hidden bg-gray-200">
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d127236.94937778394!2d9.185366999999999!3d4.153333!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x1061250ba68e0ae1%3A0xf99208447008e7f1!2sBuea!5e0!3m2!1sen!2scm!4v1234567890123!5m2!1sen!2scm"
                    width="100%"
                    height="100%"
                    style="border:0;"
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