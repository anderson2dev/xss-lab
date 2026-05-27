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
    $photoPath = "";

    if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = __DIR__ . "/../uploads";

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $tmpName = $_FILES['photo']['tmp_name'];
        $origName = basename($_FILES['photo']['name']);
        $ext = pathinfo($origName, PATHINFO_EXTENSION);
        $safeName = uniqid('user_', true) . ($ext ? "." . $ext : "");
        $destination = $uploadDir . "/" . $safeName;

        if (move_uploaded_file($tmpName, $destination)) {
            $photoPath = 'uploads/' . $safeName;
        }
    }

    $userModel->create(array(
        "name" => $_POST['name'],
        "email" => $_POST['email'],
        "age" => $_POST['age'],
        "photo" => $photoPath,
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