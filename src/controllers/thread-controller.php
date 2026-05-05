<?php

require_once "lib/auth.php";
require_once "models/threads.php";

function indexAction() {
    $model = new Thread();
    $threads = $model->all();

    include "views/home.php";
}

function viewAction() {
    $model = new Thread();

    $id = $_GET['id'];
    $thread = $model->find($id);

    include "views/thread.php";
}

function createAction() {
    requireAuth();

    $model = new Thread();

    $model->create([
        "title" => $_POST['title'],
        "content" => $_POST['content'],
        "user" => currentUser()['name']
    ]);

    header("Location: index.php");
}

function commentAction() {
    requireAuth();

    $model = new Thread();

    $model->addComment($_POST['id'], $_POST['text']);

    header("Location: index.php?c=thread&a=view&id=" . $_POST['id']);
}