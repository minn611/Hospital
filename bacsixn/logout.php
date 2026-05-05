<?php
session_start();
session_destroy();
header('location: ../loginxn.php');
?>