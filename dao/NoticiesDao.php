<?php
class NoticiesDao
{
    public SQLite3 $db;
    public function __construct(SQLITE3 $db)
    {
        $this->db = $db;
    }

    public function getAllMusics()
    {
        $sql = "SELECT * FROM musics";
        $stmt = $this->db->prepare($sql);
        $result = $stmt->execute();
        $imatges = [];
        while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
            $imatges[] = $row;
        }
        return $imatges;
    }

    public function getMusic(int $id)
    {
        $sql = "SELECT * FROM musics WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id', $id, SQLITE3_INTEGER);
        $result = $stmt->execute();

        $imatges = [];
        while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
            $imatges[] = $row;
        }
        return $imatges;
    }

}