<?php
session_start();

$form = $_GET['form'] ?? 'login';

if ($form === 'login-form') {
    $_SESSION['active_form'] = "login";
} 
elseif ($form === 'register-form') {
    $_SESSION['active_form'] = "register";
}
?>
