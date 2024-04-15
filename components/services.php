<?php include_once "./components/utils.php" ?>

<!-- ======= Services Section ======= -->
<section id="services" class="services">
    <div class="container">

        <div class="section-title">
            <h2>Services</h2>
            <p>My Services</p>
        </div>

        <div class="row">
            <?php foreach ($services as $s) : ?>
                <div class="col-xxl-4 col-lg-6 d-flex align-items-stretch mb-4">
                    <div class="icon-box">
                        <div class="icon"><i class="bx bx-<?php echo $s['icon'] ?>"></i></div>
                        <h4><a href=""><?php echo $s['title'] ?></a></h4>
                        <p><?php echo $s['description'] ?></p>
                    </div>
                </div>
            <?php endforeach ?>
        </div>

    </div>
</section><!-- End Services Section -->