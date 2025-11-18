<?php ob_start(); ?>

<!-- Hero Section -->
<section class="py-20 bg-gradient-to-br from-blue-50 via-purple-50 to-pink-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h1 class="text-5xl md:text-6xl font-bold text-gray-900 mb-6">
                About <span class="gradient-text">Me</span>
            </h1>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                Get to know more about my journey, skills, and what drives me as a software engineer
            </p>
        </div>
    </div>
</section>

<!-- About Me Section -->
<section class="py-20 bg-white fade-in-section">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <!-- Image -->
            <div class="order-2 lg:order-1">
                <div class="relative">
                    <div class="absolute inset-0 gradient-bg rounded-3xl blur-2xl opacity-20"></div>
                    <img src="<?php echo $personal['image']; ?>" alt="<?php echo $personal['name']; ?>" class="relative rounded-3xl shadow-2xl w-full">
                </div>
            </div>

            <!-- Content -->
            <div class="order-1 lg:order-2">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-6">
                    <?php echo $personal['title']; ?>
                </h2>
                <p class="text-lg text-gray-600 mb-6">
                    Welcome! I'm <?php echo $personal['name']; ?>, a passionate fullstack software engineer with <?php echo date('Y') - 2020; ?>+ years of professional experience. I hold a <?php echo $personal['degree']; ?> in Software Engineering and have a strong foundation in various programming languages and technologies.
                </p>
                <p class="text-lg text-gray-600 mb-6">
                    I specialize in front-end development, utilizing HTML5, CSS3, JavaScript, and TypeScript to create stunning and responsive user interfaces. I'm proficient in popular frameworks and libraries such as React.js and Next.js, which I leverage to build dynamic and interactive web applications.
                </p>
                <p class="text-lg text-gray-600 mb-8">
                    On the back-end, I have expertise in Node.js, Nest.js, Laravel, and PHP, enabling me to develop robust and scalable server-side solutions. I'm well-versed in database management systems like MySQL and MongoDB, ensuring efficient data storage and retrieval for applications.
                </p>

                <!-- Personal Info Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-8">
                    <div class="flex items-center space-x-3">
                        <i class="fas fa-birthday-cake text-primary text-xl"></i>
                        <div>
                            <p class="text-sm text-gray-500">Birthday</p>
                            <p class="font-semibold text-gray-900">30th August 2003</p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-3">
                        <i class="fas fa-user text-primary text-xl"></i>
                        <div>
                            <p class="text-sm text-gray-500">Age</p>
                            <p class="font-semibold text-gray-900"><?php echo Data::calculateAge($personal['birthday']); ?> years</p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-3">
                        <i class="fas fa-map-marker-alt text-primary text-xl"></i>
                        <div>
                            <p class="text-sm text-gray-500">City</p>
                            <p class="font-semibold text-gray-900"><?php echo $personal['city']; ?></p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-3">
                        <i class="fas fa-graduation-cap text-primary text-xl"></i>
                        <div>
                            <p class="text-sm text-gray-500">Degree</p>
                            <p class="font-semibold text-gray-900"><?php echo $personal['degree']; ?></p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-3">
                        <i class="fas fa-envelope text-primary text-xl"></i>
                        <div>
                            <p class="text-sm text-gray-500">Email</p>
                            <p class="font-semibold text-gray-900 text-sm"><?php echo $personal['email']; ?></p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-3">
                        <i class="fas fa-briefcase text-primary text-xl"></i>
                        <div>
                            <p class="text-sm text-gray-500">Freelance</p>
                            <p class="font-semibold text-gray-900"><?php echo $personal['freelance']; ?></p>
                        </div>
                    </div>
                </div>

                <a href="<?php echo $personal['resume']; ?>" download class="inline-block gradient-bg text-white px-8 py-4 rounded-full font-semibold hover:opacity-90 transition-opacity">
                    <i class="fas fa-download mr-2"></i>Download Resume
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Skills Section -->
<section class="py-20 bg-gray-50 fade-in-section">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">
                Technical <span class="gradient-text">Skills</span>
            </h2>
            <p class="text-xl text-gray-600">Technologies I'm proficient in</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <?php foreach ($skills as $skill => $percentage): ?>
                <div class="bg-white p-6 rounded-2xl shadow-lg card-hover">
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

<!-- Education Section -->
<section class="py-20 bg-white fade-in-section">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">
                <span class="gradient-text">Education</span>
            </h2>
            <p class="text-xl text-gray-600">My academic background</p>
        </div>

        <div class="space-y-8 max-w-4xl mx-auto">
            <?php foreach ($education as $edu): ?>
                <div class="bg-gradient-to-r from-blue-50 to-purple-50 p-8 rounded-2xl shadow-lg card-hover">
                    <div class="flex flex-col md:flex-row md:items-start md:justify-between mb-4">
                        <div class="flex-1">
                            <h3 class="text-2xl font-bold text-gray-900 mb-2"><?php echo $edu['certificate']; ?></h3>
                            <p class="text-lg text-primary font-semibold mb-1"><?php echo $edu['institution']; ?></p>
                            <p class="text-gray-600 font-medium"><?php echo $edu['grade']; ?></p>
                        </div>
                        <div class="mt-2 md:mt-0">
                            <span class="inline-block bg-white px-4 py-2 rounded-full text-sm font-semibold text-gray-700">
                                <i class="far fa-calendar-alt mr-2"></i><?php echo $edu['year']; ?>
                            </span>
                        </div>
                    </div>
                    <p class="text-gray-700"><?php echo $edu['description']; ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Experience Section -->
<section class="py-20 bg-gray-50 fade-in-section">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">
                Professional <span class="gradient-text">Experience</span>
            </h2>
            <p class="text-xl text-gray-600">My career journey</p>
        </div>

        <div class="space-y-8 max-w-4xl mx-auto">
            <?php foreach ($experience as $exp): ?>
                <div class="bg-white p-8 rounded-2xl shadow-lg card-hover">
                    <div class="flex flex-col md:flex-row md:items-start md:justify-between mb-4">
                        <div class="flex-1">
                            <h3 class="text-2xl font-bold text-gray-900 mb-2"><?php echo $exp['position']; ?></h3>
                            <p class="text-lg text-primary font-semibold"><?php echo $exp['company']; ?></p>
                        </div>
                        <div class="mt-2 md:mt-0">
                            <span class="inline-block gradient-bg text-white px-4 py-2 rounded-full text-sm font-semibold">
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
            Let's work together!
        </h2>
        <p class="text-xl text-white/90 mb-8 max-w-2xl mx-auto">
            I'm available for freelance projects and full-time opportunities. Let's discuss how I can help bring your ideas to life.
        </p>
        <a href="/contact" class="inline-block bg-white text-primary px-8 py-4 rounded-full font-semibold hover:shadow-2xl transition-shadow">
            Get In Touch
        </a>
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
        threshold: 0.5
    });

    skillBars.forEach(bar => skillObserver.observe(bar));
</script>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/layout.php';
?>