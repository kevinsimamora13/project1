<?php
session_start();
session_destroy();
header("Location: login.php?sukses=Anda telah logout");
exit;
?>