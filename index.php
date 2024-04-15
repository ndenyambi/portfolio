<?php ob_start() ?>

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