<?php
require_once __DIR__ . "/session.php";
sp_start_session();
$_SESSION = [];
session_regenerate_id(true);
$_SESSION["login_flash"] = "You have logged out successfully and your session was securely cleared";
header("Location: login.php");
exit();
