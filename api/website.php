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
    case 'SEARCH':
        handleSearch();
        break;
    default:
        response(405, ['error' => '不支持的请求方法']);
        break;
}

function handleGet() {
    global $dataManager;
    
    if (isset($_GET['categoryId'])) {
        $categoryId = $_GET['categoryId'];
        
        if (isset($_GET['websiteId'])) {
            $websiteId = $_GET['websiteId'];
            $website = $dataManager->getWebsite($categoryId, $websiteId);
            
            if ($website) {
                response(200, ['website' => $website]);
            } else {
                response(404, ['error' => '网站不存在']);
            }
        } else {
            $websites = $dataManager->getWebsites($categoryId);
            response(200, ['websites' => $websites]);
        }
    } else {
        $websites = $dataManager->getWebsites();
        response(200, ['websites' => $websites]);
    }
}

function handlePost() {
    global $dataManager;
    
    $input = json_decode(file_get_contents('php://input'), true);
    if (!$input) {
        response(400, ['error' => '无效的JSON数据']);
    }
    
    if (!isset($input['categoryId'])) {
        response(400, ['error' => '缺少分类ID']);
    }
    
    $categoryId = $input['categoryId'];
    
    $input = Security::sanitizeInput($input);
    $errors = Security::validateWebsiteData($input);
    
    if (!empty($errors)) {
        response(400, ['errors' => $errors]);
    }
    
    $website = $dataManager->createWebsite(
        $categoryId,
        $input['name'],
        $input['url'],
        isset($input['icon']) ? $input['icon'] : '',
        isset($input['description']) ? $input['description'] : '',
        isset($input['sort']) ? (int)$input['sort'] : 1
    );
    
    if ($website) {
        response(201, ['website' => $website, 'message' => '网站创建成功']);
    } else {
        response(500, ['error' => '网站创建失败']);
    }
}

function handlePut() {
    global $dataManager;
    
    $input = json_decode(file_get_contents('php://input'), true);
    if (!$input) {
        response(400, ['error' => '无效的JSON数据']);
    }
    
    if (!isset($_GET['categoryId']) || !isset($_GET['websiteId'])) {
        response(400, ['error' => '缺少分类ID或网站ID']);
    }
    
    $categoryId = $_GET['categoryId'];
    $websiteId = $_GET['websiteId'];
    
    $input = Security::sanitizeInput($input);
    $errors = Security::validateWebsiteData($input);
    
    if (!empty($errors)) {
        response(400, ['errors' => $errors]);
    }
    
    $website = $dataManager->updateWebsite($categoryId, $websiteId, $input);
    
    if ($website) {
        response(200, ['website' => $website, 'message' => '网站更新成功']);
    } else {
        response(404, ['error' => '网站不存在或更新失败']);
    }
}

function handleDelete() {
    global $dataManager;
    
    if (!isset($_GET['categoryId']) || !isset($_GET['websiteId'])) {
        response(400, ['error' => '缺少分类ID或网站ID']);
    }
    
    $categoryId = $_GET['categoryId'];
    $websiteId = $_GET['websiteId'];
    
    if ($dataManager->deleteWebsite($categoryId, $websiteId)) {
        response(200, ['message' => '网站删除成功']);
    } else {
        response(404, ['error' => '网站不存在或删除失败']);
    }
}

function handleSearch() {
    global $dataManager;
    
    $input = json_decode(file_get_contents('php://input'), true);
    if (!$input || !isset($input['keyword'])) {
        response(400, ['error' => '缺少搜索关键词']);
    }
    
    $keyword = Security::sanitizeInput($input['keyword']);
    $results = $dataManager->searchWebsites($keyword);
    
    response(200, ['results' => $results, 'count' => count($results)]);
}

function response($statusCode, $data) {
    http_response_code($statusCode);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}
?>