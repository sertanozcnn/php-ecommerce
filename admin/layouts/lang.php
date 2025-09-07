<?php declare(strict_types=1); ?>

<?php 
$available_languages = ['tr', 'en', 'fr'];
$lang = 'tr'; // default

if (isset($_GET['lang']) && in_array($_GET['lang'], $available_languages)) {
    $lang = $_GET['lang'];
    $_SESSION['lang'] = $lang;
} elseif (isset($_SESSION['lang'])) {
    $lang = $_SESSION['lang'];
}

// Dil dosyasını yükle
$translations = include __DIR__ . "/../../lang/$lang.php";



?>

