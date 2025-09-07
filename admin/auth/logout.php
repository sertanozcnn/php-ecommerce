<?php declare(strict_types=1); 
include __DIR__ . '/../layouts/components/top.php';
unset($_SESSION['admin']);
header('location: '.ADMIN_URL.'auth/login.php');
exit;



