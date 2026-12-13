<?php
require_once __DIR__ . '/includes/functions.php';
session_regenerate_id(true);
unset($_SESSION['user_id'], $_SESSION['user_name'], $_SESSION['user_email'], $_SESSION['user_role']);
flash('success','You have been logged out.');
redirect(BASE_URL . 'index.php');