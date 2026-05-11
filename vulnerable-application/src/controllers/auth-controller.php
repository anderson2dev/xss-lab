<?php

require_once "lib/auth.php";
require_once "models/users.php";

function indexAction() {
    header("Location: index.php?c=thread&a=index");
    exit;
}

function loginAction() {
    header("Location: index.php?c=thread&a=index");
    exit;
}

function registerAction() {
    header("Location: index.php?c=thread&a=index");
    exit;
}

function doLoginAction() {
    $email = $_POST['email'];
    $password = $_POST['password'];

    if (login($email, $password)) {
        header("Location: index.php?c=thread&a=index");
        exit;
    }

    header("Location: index.php?c=thread&a=index&login_error=1");
    exit;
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

    header("Location: index.php?c=thread&a=index&registered=1");
    exit;
}

function logoutAction() {
    logout();

    header("Location: index.php?c=thread&a=index");
    exit;
}