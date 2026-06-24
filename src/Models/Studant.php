<?php

namespace Src\Models;

use PDO;
use Src\Config\Database;

require_once __DIR__ . '/../Config/Database.php';

class Studant
{
    private $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    public function all()
    {
        return $this->db->query('SELECT * FROM studants ORDER BY id DESC')->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findById($id)
    {
        $stmt = $this->db->prepare("SELECT * FROM studants WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }


    public function create($data)
    {
        $stmt = $this->db->prepare("INSERT INTO studants (name, email, bi, birth_date) VALUES (?, ?, ?, ?)");
        return $stmt->execute([
            $data['name'],
            $data['email'],
            $data['bi'],
            $data['birth_date']
        ]);
    }

    public function update($id, $data)
    {
        $stmt = $this->db->prepare('UPDATE studants SET name = ?, email = ?, bi = ?, birth_date = ? WHERE id = ?');
        
        return $stmt->execute([
            $data['name'],
            $data['email'],
            $data['bi'],
            $data['birth_date'],
            $id
        ]);
    }

    public function delete($id)
    {
        $stmt = $this->db->prepare("DELETE FROM studants WHERE id = ?");
        return $stmt->execute([$id]);
    }
}