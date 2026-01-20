<?php
require_once '../utils/DataManager.php';
require_once '../utils/Security.php';

header('Content-Type: application/json; charset=utf-8');

$currentDir = dirname(__DIR__);
$dataManager = new DataManager($currentDir . '/data/navData.json');

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        handleGet();
        break;
    case 'POST':
        handlePost();
        break;
    case 'PUT':
        handlePut();
        break;
    case 'DELETE':
        handleDelete();
        break;
    default:
        response(405, ['error' => '不支持的请求方法']);
        break;
}

function handleGet() {
    global $dataManager;
    
    if (isset($_GET['id'])) {
        $id = $_GET['id'];
        $category = $dataManager->getCategory($id);
        
        if ($category) {
            response(200, ['category' => $category]);
        } else {
            response(404, ['error' => '分类不存在']);
        }
    } else {
        $status = isset($_GET['status']) ? $_GET['status'] : null;
        $categories = $dataManager->getCategories($status);
        response(200, ['categories' => $categories]);
    }
}

function handlePost() {
    global $dataManager;
    
    $rawInput = file_get_contents('php://input');
    $input = json_decode($rawInput, true);
    
    if (!$input) {
        response(400, ['error' => '无效的JSON数据', 'raw_input' => $rawInput]);
    }
    
    $input = Security::sanitizeInput($input);
    $errors = Security::validateCategoryData($input);
    
    if (!empty($errors)) {
        response(400, ['errors' => $errors, 'input' => $input]);
    }
    
    $category = $dataManager->createCategory(
        $input['name'],
        isset($input['icon']) ? $input['icon'] : '',
        isset($input['sort']) ? (int)$input['sort'] : 1,
        isset($input['status']) ? $input['status'] : 'active'
    );
    
    if ($category) {
        response(201, ['category' => $category, 'message' => '分类创建成功']);
    } else {
        response(500, ['error' => '分类创建失败']);
    }
}

function handlePut() {
    global $dataManager;
    
    $input = json_decode(file_get_contents('php://input'), true);
    if (!$input) {
        response(400, ['error' => '无效的JSON数据']);
    }
    
    if (!isset($_GET['id'])) {
        response(400, ['error' => '缺少分类ID']);
    }
    
    $id = $_GET['id'];
    
    $input = Security::sanitizeInput($input);
    $errors = Security::validateCategoryData($input);
    
    if (!empty($errors)) {
        response(400, ['errors' => $errors]);
    }
    
    $category = $dataManager->updateCategory($id, $input);
    
    if ($category) {
        response(200, ['category' => $category, 'message' => '分类更新成功']);
    } else {
        response(404, ['error' => '分类不存在或更新失败']);
    }
}

function handleDelete() {
    global $dataManager;
    
    if (!isset($_GET['id'])) {
        response(400, ['error' => '缺少分类ID']);
    }
    
    $id = $_GET['id'];
    
    if ($dataManager->deleteCategory($id)) {
        response(200, ['message' => '分类删除成功']);
    } else {
        response(404, ['error' => '分类不存在或删除失败']);
    }
}

function response($statusCode, $data) {
    http_response_code($statusCode);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}
?>