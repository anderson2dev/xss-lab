<?php
require_once "lib/db.php";

class User {

    private $file = "data/users.json";

  public function create($data) {
    $users = readData($this->file);

    $data['id'] = uniqid();

    // ❌ hash fraco proposital (ou nenhum)
    $data['password'] = $data['password'];

    $users[] = $data;

    writeData($this->file, $users);
}

    public function all() {
        return readData($this->file);
    }
}