<?php

require_once __DIR__ . '/../../../utils/dataManager.php';
require_once __DIR__ . '/../../../utils/response.php';

$dataPath = __DIR__ . '/../../../data/data.json';

$dataManager = new DataManager($dataPath);

$data = $dataManager->load();

$id = (int) $id;

switch ($method) {
    
    case 'DELETE':
        $result = $dataManager->remove($id);
        echo json_encode($result);
        break;

    case 'PATCH':
        $newValues = json_decode(file_get_contents('php://input'), true);
        $result = $dataManager->edit($id, $newValues);
        echo json_encode($result);
        break;

    default:
        sendError('Invalid method', 405);
        break;
}