<?php

require_once "lib/auth.php";
require_once "models/threads.php";

function indexAction()
{
    $model = new Thread();

    $page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
    $perPage = 8;

    $threads = $model->all();

    $totalThreads = count($threads);
    $totalPages = ceil($totalThreads / $perPage);

    $offset = ($page - 1) * $perPage;
    $pagedThreads = array_slice($threads, $offset, $perPage);

    $recentThreads = array_reverse($threads);
    $recentThreads = array_slice($recentThreads, 0, 10);

    include "views/threads/index.php";
}

function viewAction()
{
    $model = new Thread();

    $id = $_GET['id'];
    $thread = $model->find($id);

    if (!$thread) {
        die("Tópico não encontrado");
    }

    $threads = $model->all();

    $recentThreads = array_reverse($threads);
    $recentThreads = array_slice($recentThreads, 0, 10);

    include "views/threads/view.php";
}



function createFormAction()
{
    requireAuth();

    include "views/threads/create.php";
}

function createAction()
{
    requireAuth();

    $model = new Thread();
    $user = currentUser();

    $model->create(array(
        "title" => $_POST['title'],
        "content" => $_POST['content'],
        "author" => $user['name'],
        "email" => $user['email'],
        "age" => $user['age'],
        "photo" => $user['photo'],
        "created_at" => date("d/m/Y H:i")
    ));

    header("Location: index.php?c=thread&a=index");
    exit;
}

function commentAction() {
    requireAuth();

    $model = new Thread();
    $user = currentUser();

    $model->addComment($_POST['id'], array(
        "author" => $user['name'],
        "email" => $user['email'],
        "age" => $user['age'],
        "photo" => $user['photo'],
        "text" => $_POST['text'],
        "created_at" => date("d/m/Y H:i")
    ));

    header("Location: index.php?c=thread&a=view&id=" . $_POST['id']);
    exit;
}