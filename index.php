<?php ob_start() ?>

<?php
// Set security headers
header("Strict-Transport-Security: max-age=31536000; includeSubDomains");
header("X-Content-Type-Options: nosniff");
header("X-Frame-Options: SAMEORIGIN");
header("X-XSS-Protection: 1; mode=block");
header("Referrer-Policy: no-referrer");
?>

<?php require_once "./components/about.php" ?>

<?php require_once "./components/resume.php" ?>

<?php require_once "./components/services.php" ?>

<?php require_once "./components/portfolio.php" ?>

<?php require_once "./components/contact.php" ?>

<?php
$showHeader = true;
$content = ob_get_clean();
require_once "./components/layout.php";
?>