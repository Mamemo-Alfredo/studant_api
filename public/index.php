<?php
/**
 * Content-Type: application/json -> Para a api
 * charset=UTF-8 -> Permitir caracteres especiais
 */
header("Content-Type: application/json; charset=UTF-8");

// Para poder ser acessado de qualquer lugar
header("Access-Control-Allow-Origin: *");

// Permitir os metodos
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");

// Permitir os cabeçalhos
header("Access-Control-Allow-Headers: Content-Type");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit;
}

require_once __DIR__ . "/../src/Routes/api.php";

