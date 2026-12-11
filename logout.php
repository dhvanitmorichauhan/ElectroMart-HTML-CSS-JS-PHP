<?php

session_start();

// =========================================
// DESTROY SESSION
// =========================================

session_unset();
session_destroy();

header("Location: login.php");
exit;

?>