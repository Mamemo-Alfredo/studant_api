<?php

use Src\Controllers\StudantController;
use Src\Util\Response;

require_once __DIR__ . '/../Controllers/StudantController.php';
require_once __DIR__ . '/../Utils/Response.php';


$request_uri = trim($_SERVER['REQUEST_URI'], '/');

$uri = explode('/', $request_uri);
$controller = new StudantController();
$method = $_SERVER['REQUEST_METHOD'];

if ($uri[0] !== 'studants') 
{
    Response::json(["error" => "Invalid route"], 404);
}

switch ($method)
{
    case 'GET':
        isset($uri[1]) ? $controller->show($uri[1]) : $controller->index();
        break;
    
    case 'POST':
        $controller->store();
        break;
    case 'PUT':
        $controller->update($uri[1]) ?? null;
        break;
    
    case 'DELETE':
        $controller->destroy($uri[1]) ?? null;
        break;
}


/*





if (strpos($request_uri, "crud_api/") === 0)
{
    $request_uri = substr($request_uri, 4);
    $request_uri = trim($request_uri, '/');
}

$uri = explode('/', $request_uri);
$method = $_SERVER['REQUEST_METHOD'];

$controller = new StudantController();

if ($uri[0] !== 'studants') 
{
    Response::json(["error" => "Invalid route"], 404);
}

switch ($method)
{
    case 'GET':
        isset($uri[1]) ? $controller->show($uri[1]) : $controller->index();
        break;
    
    case 'POST':
        $controller->store();
        break;
    case 'PUT':
        $controller->update($uri[1]) ?? null;
        break;
    
    case 'DELETE':
        $controller->destroy($uri[1]) ?? null;
        break;
}

Response::json(["error" => "Method not found route"], 400);

*/