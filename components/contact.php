<?php include_once "./components/utils.php" ?>

<!-- ======= Contact Section ======= -->
<section id="contact" class="contact">
    <div class="container">

        <div class="section-title">
            <h2>Contact</h2>
            <p>Contact Me</p>
        </div>

        <div class="row mt-2">

            <div class="col-md-6 d-flex align-items-stretch">
                <div class="info-box">
                    <i class="bx bx-map"></i>
                    <h3>My Address</h3>
                    <p>Buea, Cameroon</p>
                </div>
            </div>

            <div class="col-md-6 mt-4 mt-md-0 d-flex align-items-stretch">
                <div class="info-box">
                    <i class="bx bx-share-alt"></i>
                    <h3>Social Profiles</h3>
                    <div class="social-links">
                        <?php foreach ($socials as $icon => $link) : ?>
                            <a href="<?php echo $link ?>" target="_blank">
                                <i class="bi bi-<?php echo $icon ?>"></i>
                            </a>
                        <?php endforeach ?>
                    </div>
                </div>
            </div>

            <div class="col-md-6 mt-4 d-flex align-items-stretch">
                <div class="info-box">
                    <i class="bx bx-envelope"></i>
                    <h3>Email Me</h3>
                    <p><a href="mailto:nfor.nde@ndetek.com">nfor.nde@ndetek.com</a></p>
                </div>
            </div>
            <div class="col-md-6 mt-4 d-flex align-items-stretch">
                <div class="info-box">
                    <i class="bx bx-phone-call"></i>
                    <h3>Call Me</h3>
                    <p>+237 675-874-066</p>
                </div>
            </div>
        </div>

        <form method="post" role="form" class="php-email-form mt-4" id="contact-form">
            <div class="row">
                <div class="col-md-6 form-group">
                    <input type="text" class="form-control" id="name" placeholder="Your Name">
                </div>
                <div class="col-md-6 form-group mt-3 mt-md-0">
                    <input type="text" class="form-control" id="email" placeholder="Your Email">
                </div>
            </div>
            <div class="form-group mt-3">
                <input type="text" class="form-control" id="subject" placeholder="Subject">
            </div>
            <div class="form-group mt-3">
                <textarea class="form-control" id="message" rows="5" placeholder="Message"></textarea>
            </div>
            <div class="my-3">
                <div class="loading">Sending...</div>
                <div class="error-message"></div>
                <div class="sent-message">Your message has been sent. Thank you!</div>
            </div>
            <div class="text-center"><button type="submit">Send Message</button></div>
        </form>

    </div>
</section><!-- End Contact Section -->