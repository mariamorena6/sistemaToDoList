<?php
include "layout.php";
?>
<?php
    session_start();
    $_SESSION = [];
    session_destroy();
    header('Location: login.php');
    exit;
?>
<?php
include "footer.php";
?>