<?php include_once "./components/utils.php" ?>

<!-- ======= Resume Section ======= -->
<section id="resume" class="resume">
    <div class="container">

        <div class="section-title">
            <h2>Resume</h2>
            <p>Check My Resume</p>
        </div>

        <div class="row">
            <div class="col-lg-6">
                <h3 class="resume-title">Sumary</h3>
                <div class="resume-item pb-0">
                    <h4>Nfor Nde Nyambi</h4>
                    <p>
                        Passionate Fullstack Software Engineer with 4 years of experience and a bachelor of technology in software engineering. Proficient in a wide range of programming languages and technologies, including HTML5, CSS3, JavaScript, TypeScript, Python, C/C++, Java, React.js, Next.js, Node.js, Nest.js, Tailwind CSS, Bootstrap, PHP, Laravel, MySQL, MongoDB, Git, GitHub, GitLab, Bitbucket, and WordPress. I strive to create impactful solutions by leveraging my skills and staying updated with industry trends. Let's connect and explore opportunities to collaborate on innovative projects together.
                    </p>
                    <p>
                    <ul>
                        <li>Buea, Cameroon</li>
                        <li>+237 675-874-066</li>
                        <li><a href="mailto:nfor.nde@ndetek.com">nfor.nde@ndetek.com</a></li>
                    </ul>
                    </p>
                </div>

                <h3 class="resume-title">Education</h3>
                <?php foreach ($education as $e) : ?>
                    <div class="resume-item">
                        <h4><?php echo $e['certificate'] ?></h4>
                        <div>
                            <h5><?php echo $e['year'] ?></h5>
                            <h5 class="ms-3"><?php echo $e['grade'] ?></h5>
                        </div>
                        <p><em><?php echo $e['institution'] ?></em></p>
                        <p><?php echo $e['description'] ?></p>
                    </div>
                <?php endforeach ?>
            </div>
            <div class="col-lg-6">
                <h3 class="resume-title">Professional Experience</h3>
                <div class="resume-item">
                    <h4>Senior graphic design specialist</h4>
                    <h5>2019 - Present</h5>
                    <p><em>Experion, New York, NY </em></p>
                    <p>
                    <ul>
                        <li>Lead in the design, development, and implementation of the graphic, layout, and production communication materials</li>
                        <li>Delegate tasks to the 7 members of the design team and provide counsel on all aspects of the project. </li>
                        <li>Supervise the assessment of all graphic materials in order to ensure quality and accuracy of the design</li>
                        <li>Oversee the efficient use of production project budgets ranging from $2,000 - $25,000</li>
                    </ul>
                    </p>
                </div>
                <div class="resume-item">
                    <h4>Graphic design specialist</h4>
                    <h5>2017 - 2018</h5>
                    <p><em>Stepping Stone Advertising, New York, NY</em></p>
                    <p>
                    <ul>
                        <li>Developed numerous marketing programs (logos, brochures,infographics, presentations, and advertisements).</li>
                        <li>Managed up to 5 projects or tasks at a given time while under pressure</li>
                        <li>Recommended and consulted with clients on the most appropriate graphic design</li>
                        <li>Created 4+ design presentations and proposals a month for clients and account managers</li>
                    </ul>
                    </p>
                </div>
            </div>
        </div>

    </div>
</section><!-- End Resume Section -->