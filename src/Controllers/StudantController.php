<?php

namespace Src\Controllers;

use Src\Models\Studant;
use Src\Util\Response;

require_once __DIR__ . '/../Models/Studant.php';
require_once __DIR__ . '/../Utils/Response.php';


class StudantController
{
    private $studant;

    public function __construct()
    {
        $this->studant = new Studant();
    }

    public function index()
    {
        Response::json($this->studant->all());
    }

    public function show($id)
    {
        $studant = $this->studant->findById($id);

        if (!$studant) {
            Response::json(["error" => "Aluno não encontrado"], 404);
        }

        Response::json($studant);
    }

    public function store()
    {
        $data = json_decode(file_get_contents('php://input'), true);

        if (!$data || empty($data['name']) || empty($data['email'])) {
            Response::json(['error' => "Dados inválidos"], 400);
        }

        $this->studant->create($data);
        Response::json(["message" => "Aluno cadastrado com sucesso"], 201);

    }

    public function update($id)
    {
        $data = json_decode(file_get_contents('php://input'), true);

        if (!$this->studant->findById($id)) {
            Response::json(["error" => "Aluno não encontrado"], 404);
        }

        $this->studant->update($id, $data);
        Response::json(["message" => "Aluno Atualizado"]);

    }

    public function destroy($id)
    {
        if (!$this->studant->findById($id)) {
            Response::json(["error" => "Aluno não encontrado"], 404);
        }

        $this->studant->delete($id);
        Response::json(["message" => "Aluno Removido com sucesso!"]);

    }
}