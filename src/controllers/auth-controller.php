<?php
require_once "lib/auth.php";

function loginAction() {
    include "views/login.php";
}

function doLoginAction() {
    $email = $_POST['email'];
    $password = $_POST['password'];

    if (login($email, $password)) {
        header("Location: index.php");
    } else {
        echo "Login inválido";
    }
}

function logoutAction() {
    logout();
    header("Location: index.php");
}