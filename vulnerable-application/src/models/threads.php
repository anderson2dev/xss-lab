<?php
require_once "lib/db.php";

class Thread
{

    private $file = "data/threads.json";

    public function all()
    {
        return readData($this->file) ?? [];
    }

    public function find($id)
    {

        $threads = $this->all();

        foreach ($threads as $thread) {

            if ($thread['id'] == $id) {

                return $thread;
            }
        }

        return null;
    }
    public function create($data)
    {
        $threads = $this->all();

        $data['id'] = uniqid();
        $data['comments'] = [];

        $threads[] = $data;

        writeData($this->file, $threads);
    }

    public function addComment($id, $comment)
    {
        $threads = $this->all();

        foreach ($threads as &$thread) {
            if ($thread['id'] == $id) {
                $thread['comments'][] = $comment;
                break;
            }
        }

        writeData($this->file, $threads);
    }
}