<?php
require 'function.php'; // sudah ada session_start()

// hapus semua session
$_SESSION = [];
session_unset();
session_destroy();

// balik ke halaman login
header("Location: login.php");
exit;
