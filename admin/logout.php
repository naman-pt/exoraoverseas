<?php
session_start();

/* sab session data remove */
$_SESSION = [];

/* session destroy */
session_destroy();

/* login page par bhejo */
header("Location: login.php");
exit();
