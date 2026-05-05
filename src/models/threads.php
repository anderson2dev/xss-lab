<?php
require_once "lib/db.php";

class Thread {

    private $file = "data/threads.json";

    public function all() {
        return readData($this->file);
    }

    public function find($id) {
        $threads = $this->all();

        foreach ($threads as $t) {
            if ($t['id'] == $id) return $t;
        }
    }

    public function create($data) {
        $threads = $this->all();

        $data['id'] = uniqid();
        $data['comments'] = [];

        $threads[] = $data;

        writeData($this->file, $threads);
    }

    public function addComment($id, $comment) {
        $threads = $this->all();

        foreach ($threads as &$t) {
            if ($t['id'] == $id) {
                $t['comments'][] = [
                    "id" => uniqid(),
                    "text" => $comment
                ];
            }
        }

        writeData($this->file, $threads);
    }
}