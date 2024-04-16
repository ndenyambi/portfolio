<?php include_once "./components/utils.php" ?>

<!-- ======= Resume Section ======= -->
<section id="resume" class="resume">
    <div class="container">

        <div class="d-lg-flex justify-content-between">
            <div class="section-title">
                <h2>Resume</h2>
                <p>Check My Resume</p>
            </div>
            <div class="my-5 my-lg-0">
                <a href="./new_resume.pdf" class="button" download="nfor_nde_nyambi_resume.pdf">
                    <i class="bi bi-download"></i>
                    <span>Download Resume</span>
                </a>
            </div>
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
                <?php foreach ($experience as $e) : ?>
                    <div class="resume-item">
                        <h4><?php echo $e['position'] ?></h4>
                        <h5><?php echo $e['year'] ?></h5>
                        <p><em><?php echo $e['company'] ?></em></p>
                        <p><?php echo $e['description'] ?></p>
                    </div>
                <?php endforeach ?>
            </div>
        </div>

    </div>
</section><!-- End Resume Section -->