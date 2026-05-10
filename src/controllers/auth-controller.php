<?php

require_once "lib/auth.php";

function indexAction() {

    header("Location: index.php?c=auth&a=login");
    exit;
}

function loginAction() {

    include "views/login.php";
}

function doLoginAction() {

    $email = $_POST['email'];
    $password = $_POST['password'];

    if (login($email, $password)) {

        header("Location: index.php?c=thread");
        exit;
    }

    echo "Login inválido";
}

function registerAction() {

    include "views/register.php";
}

function doRegisterAction() {

    $userModel = new User();

    $userModel->create(array(
        "name" => $_POST['name'],
        "email" => $_POST['email'],
        "age" => $_POST['age'],
        "photo" => $_POST['photo'],
        "password" => $_POST['password']
    ));

    header("Location: index.php?c=auth&a=login");
    exit;
}

function logoutAction() {

    logout();

    header("Location: index.php?c=auth&a=login");
    exit;
}