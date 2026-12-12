<?php
$sessionExpired = isset($_GET['timeout']) && $_GET['timeout'] === '1';
session_start();
session_unset();
session_destroy();
header('Location: login.php' . ($sessionExpired ? '?timeout=1' : ''));
exit;
