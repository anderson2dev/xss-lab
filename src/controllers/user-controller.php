<?php
require_once "models/user.php";

function profileAction() {
    include "views/profile.php";
}

function createAction() {
    $model = new User();

    $model->create([
        "name" => $_POST['name'],
        "email" => $_POST['email'],
        "age" => $_POST['age'],
        "photo" => $_POST['photo'],
        "password" => $_POST['password']
    ]);

    header("Location: index.php?c=auth&a=login");
}