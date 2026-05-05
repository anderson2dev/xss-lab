<?php
session_start();

require_once "models/users.php";

function login($email, $password) {
    $userModel = new User();
    $users = $userModel->all();

    foreach ($users as $u) {
        // ❌ comparação direta (sem hash forte)
        if ($u['email'] == $email && $u['password'] == $password) {
            $_SESSION['user'] = $u;
            return true;
        }
    }
    return false;
}

function logout() {
    session_destroy();
}

function isAuthenticated() {
    return isset($_SESSION['user']);
}

function requireAuth() {
    if (!isAuthenticated()) {
        header("Location: index.php?c=auth&a=login");
        exit;
    }
}

function currentUser() {
    return $_SESSION['user'];
}