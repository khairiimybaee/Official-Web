<?php
declare(strict_types=1);
require __DIR__ . '/config.php';
$wasMember = !empty($_SESSION['member_id']);
$_SESSION = [];
session_destroy();
redirect($wasMember ? 'member-login.php' : 'login.php');
