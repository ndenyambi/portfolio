<?php include_once "./components/utils.php" ?>

<!-- ======= About Section ======= -->
<section id="about" class="about">

    <!-- ======= About Me ======= -->
    <div class="about-me container">

        <div class="section-title">
            <h2>About</h2>
            <p>Learn more about me</p>
        </div>

        <div class="row">
            <div class="col-lg-4" data-aos="fade-right">
                <img src="assets/img/me.jpg" class="img-fluid" alt="">
            </div>
            <div class="col-lg-8 pt-4 pt-lg-0 content" data-aos="fade-left">
                <h3>Fullstack Software Engineer</h3>
                <p>
                    Welcome to my portfolio website! My name is Nfor Nde Nyambi, and I'm a passionate fullstack software engineer with 4 years of professional experience. I hold a bachelor's degree in Software Engineering and have a strong foundation in various programming languages and technologies.
                </p>
                <div class="row">
                    <div class="col-lg-6">
                        <ul>
                            <li><i class="bi bi-chevron-right"></i> <strong>Birthday:</strong> <span>30<sup>th</sup> August 2003</span></li>
                            <li><i class="bi bi-chevron-right"></i> <strong>Website:</strong> <a href="https://ndetek.com" target="_blank">https://ndetek.com</a></li>
                            <li><i class="bi bi-chevron-right"></i> <strong>Phone:</strong> <span>+237 675-874-066</span></li>
                            <li><i class="bi bi-chevron-right"></i> <strong>City:</strong> <span>Buea, Cameroon</span></li>
                        </ul>
                    </div>
                    <div class="col-lg-6">
                        <ul>
                            <li><i class="bi bi-chevron-right"></i> <strong>Age:</strong> <span><?php echo calculateAge('30-08-2003') ?> years</span></li>
                            <li><i class="bi bi-chevron-right"></i> <strong>Degree:</strong> <span>Bachelor of Technology</span></li>
                            <li><i class="bi bi-chevron-right"></i> <strong>Email:</strong> <a href="mailto:nfor.nde@ndetek.com">nfor.nde@ndetek.com</a></li>
                            <li><i class="bi bi-chevron-right"></i> <strong>Freelance:</strong> <span>Available</span></li>
                        </ul>
                    </div>
                </div>
                <div>
                    <p>
                        I specialize in front-end development, utilizing HTML5, CSS3, JavaScript, and TypeScript to create stunning and responsive user interfaces. I'm proficient in popular frameworks and libraries such as React.js and Next.js, which I leverage to build dynamic and interactive web applications.
                    </p>
                    <div class="d-lg-none" id="about-more">
                        <p>
                            On the back-end, I have expertise in Node.js, Nest.js, Laravel, and PHP, enabling me to develop robust and scalable server-side solutions. I'm well-versed in database management systems like MySQL and MongoDB, ensuring efficient data storage and retrieval for applications.
                        </p>
                        <p>
                            Throughout my career, I have collaborated on numerous projects, leveraging version control systems like Git, GitHub, GitLab, and Bitbucket to facilitate seamless teamwork and code management. I have experience working in Agile environments, delivering high-quality software solutions within tight deadlines.
                        </p>
                        <p>
                            In addition to my technical skills, I have a keen eye for design and enjoy implementing modern UI frameworks like Tailwind CSS and Bootstrap to create visually appealing and user-friendly interfaces. I also have experience working with content management systems like WordPress, enabling me to build customized websites and extend their functionality.
                        </p>
                        <p>
                            I'm constantly seeking new challenges and opportunities to learn and grow as a software engineer. I'm passionate about leveraging technology to solve real-world problems and deliver impactful solutions. With a strong commitment to clean code, best practices, and continuous learning, I strive for excellence in every project I undertake.
                        </p>
                    </div>
                    <div class="text-end">
                        <button class="d-none link d-lg-inline-block text-decoration-underline" onclick="toggleAbout(this)">
                            View More
                        </button>
                    </div>
                </div>
            </div>
        </div>

    </div><!-- End About Me -->

    <!-- ======= Skills  ======= -->
    <div class="skills container">

        <div class="section-title">
            <h2>Skills</h2>
        </div>

        <div class="row skills-content">
            <div class="col-lg-6">
                <?php $halfCount = ceil(count($skills) / 2); ?>
                <?php $count = 0; ?>
                <?php foreach ($skills as $skill => $percentage) : ?>
                    <?php if ($count == $halfCount) : ?>
            </div>
            <div class="col-lg-6">
            <?php endif ?>
            <div class="progress">
                <span class="skill"><?php echo $skill ?> <i class="val"><?php echo $percentage ?>%</i></span>
                <div class="progress-bar-wrap">
                    <div class="progress-bar" role="progressbar" aria-valuenow="<?php echo $percentage ?>" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
            </div>
            <?php $count++; ?>
        <?php endforeach ?>
            </div>
        </div>

    </div><!-- End Skills -->

    <!-- ======= Interests ======= -->
    <div class="interests container">

        <div class="section-title">
            <h2>Interests</h2>
        </div>

        <div class="row">
            <div class="col-lg-3 col-md-4">
                <div class="icon-box">
                    <i class="ri-store-line" style="color: #ffbb2c;"></i>
                    <h3>Lorem Ipsum</h3>
                </div>
            </div>
            <div class="col-lg-3 col-md-4 mt-4 mt-md-0">
                <div class="icon-box">
                    <i class="ri-bar-chart-box-line" style="color: #5578ff;"></i>
                    <h3>Dolor Sitema</h3>
                </div>
            </div>
            <div class="col-lg-3 col-md-4 mt-4 mt-md-0">
                <div class="icon-box">
                    <i class="ri-calendar-todo-line" style="color: #e80368;"></i>
                    <h3>Sed perspiciatis</h3>
                </div>
            </div>
            <div class="col-lg-3 col-md-4 mt-4 mt-lg-0">
                <div class="icon-box">
                    <i class="ri-paint-brush-line" style="color: #e361ff;"></i>
                    <h3>Magni Dolores</h3>
                </div>
            </div>
            <div class="col-lg-3 col-md-4 mt-4">
                <div class="icon-box">
                    <i class="ri-database-2-line" style="color: #47aeff;"></i>
                    <h3>Nemo Enim</h3>
                </div>
            </div>
            <div class="col-lg-3 col-md-4 mt-4">
                <div class="icon-box">
                    <i class="ri-gradienter-line" style="color: #ffa76e;"></i>
                    <h3>Eiusmod Tempor</h3>
                </div>
            </div>
            <div class="col-lg-3 col-md-4 mt-4">
                <div class="icon-box">
                    <i class="ri-file-list-3-line" style="color: #11dbcf;"></i>
                    <h3>Midela Teren</h3>
                </div>
            </div>
            <div class="col-lg-3 col-md-4 mt-4">
                <div class="icon-box">
                    <i class="ri-price-tag-2-line" style="color: #4233ff;"></i>
                    <h3>Pira Neve</h3>
                </div>
            </div>
            <div class="col-lg-3 col-md-4 mt-4">
                <div class="icon-box">
                    <i class="ri-anchor-line" style="color: #b2904f;"></i>
                    <h3>Dirada Pack</h3>
                </div>
            </div>
            <div class="col-lg-3 col-md-4 mt-4">
                <div class="icon-box">
                    <i class="ri-disc-line" style="color: #b20969;"></i>
                    <h3>Moton Ideal</h3>
                </div>
            </div>
            <div class="col-lg-3 col-md-4 mt-4">
                <div class="icon-box">
                    <i class="ri-base-station-line" style="color: #ff5828;"></i>
                    <h3>Verdo Park</h3>
                </div>
            </div>
            <div class="col-lg-3 col-md-4 mt-4">
                <div class="icon-box">
                    <i class="ri-fingerprint-line" style="color: #29cc61;"></i>
                    <h3>Flavor Nivelanda</h3>
                </div>
            </div>
        </div>

    </div><!-- End Interests -->

</section><!-- End About Section -->