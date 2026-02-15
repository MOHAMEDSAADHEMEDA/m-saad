<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// معالجة طلبات OPTIONS
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

$dataFile = '../data/products.json';

// قراءة جميع المنتجات
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if (file_exists($dataFile)) {
        $products = json_decode(file_get_contents($dataFile), true);
        echo json_encode($products);
    } else {
        http_response_code(404);
        echo json_encode(['error' => 'File not found']);
    }
    exit();
}

// إضافة أو تحديث منتج
if ($_SERVER['REQUEST_METHOD'] === 'POST' || $_SERVER['REQUEST_METHOD'] === 'PUT') {
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($input['name']) || !isset($input['price'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Missing required fields']);
        exit();
    }
    
    $products = [];
    if (file_exists($dataFile)) {
        $products = json_decode(file_get_contents($dataFile), true);
    }
    
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // إضافة منتج جديد
        $newId = count($products) > 0 ? max(array_map(fn($p) => intval($p['id']), $products)) + 1 : 1;
        $newProduct = [
            'id' => (string)$newId,
            'name' => $input['name'],
            'category' => $input['category'] ?? '',
            'price' => floatval($input['price']),
            'description' => $input['description'] ?? '',
            'image' => $input['image'] ?? 'assets/images/placeholder.jpg'
        ];
        $products[] = $newProduct;
        
        if (file_put_contents($dataFile, json_encode($products, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE))) {
            http_response_code(201);
            echo json_encode(['success' => true, 'product' => $newProduct]);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Failed to save']);
        }
    } else {
        // تحديث منتج موجود
        $productId = $input['id'] ?? null;
        if (!$productId) {
            http_response_code(400);
            echo json_encode(['error' => 'Product ID required']);
            exit();
        }
        
        $found = false;
        foreach ($products as &$product) {
            if ($product['id'] === $productId) {
                $product['name'] = $input['name'];
                $product['category'] = $input['category'] ?? $product['category'];
                $product['price'] = floatval($input['price']);
                $product['description'] = $input['description'] ?? $product['description'];
                $product['image'] = $input['image'] ?? $product['image'];
                $found = true;
                break;
            }
        }
        
        if ($found && file_put_contents($dataFile, json_encode($products, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE))) {
            http_response_code(200);
            echo json_encode(['success' => true, 'message' => 'Product updated']);
        } else {
            http_response_code($found ? 500 : 404);
            echo json_encode(['error' => $found ? 'Failed to save' : 'Product not found']);
        }
    }
    exit();
}

// حذف منتج
if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    $input = json_decode(file_get_contents('php://input'), true);
    $productId = $input['id'] ?? null;
    
    if (!$productId) {
        http_response_code(400);
        echo json_encode(['error' => 'Product ID required']);
        exit();
    }
    
    if (!file_exists($dataFile)) {
        http_response_code(404);
        echo json_encode(['error' => 'File not found']);
        exit();
    }
    
    $products = json_decode(file_get_contents($dataFile), true);
    $originalCount = count($products);
    $products = array_values(array_filter($products, fn($p) => $p['id'] !== $productId));
    
    if (count($products) < $originalCount) {
        if (file_put_contents($dataFile, json_encode($products, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE))) {
            http_response_code(200);
            echo json_encode(['success' => true, 'message' => 'Product deleted']);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Failed to save']);
        }
    } else {
        http_response_code(404);
        echo json_encode(['error' => 'Product not found']);
    }
    exit();
}

http_response_code(405);
echo json_encode(['error' => 'Method not allowed']);
?>
