<?php
session_start();

// clear semua session
session_unset();
session_destroy();

// redirect balik ke login page
header("Location: ../index.php");
exit;
