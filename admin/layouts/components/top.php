<?php  
declare(strict_types=1); 

include __DIR__ . '/../../../config/config.php';
include __DIR__ . '/header.php'; 

$cur_page = basename($_SERVER["SCRIPT_NAME"]);

if($cur_page != "login.php" && $cur_page != "forget-password.php" && $cur_page != "reset-password.php"){
    include __DIR__ . '/nav.php'; 
    include __DIR__ . '/sidebar.php';
}
?>
