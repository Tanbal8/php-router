<?php

require_once __DIR__ . '/../../../utils/dataManager.php';
require_once __DIR__ . '/../../../utils/response.php';

$dataPath = __DIR__ . '/../../../data/data.json';

$jsonFile = new DataManager($dataPath);

$data = $jsonFile->load();

switch ($method) {
    
    case 'DELETE':
        $result = $jsonFile->remove($id);
        echo json_encode($result);
        break;

    case 'PATCH':
        $newValues = json_decode(file_get_contents('php://input'), true);
        if (!is_array($newValues)) {
            sendError('Invalid data', 400);
        }
        $result = $jsonFile->edit($id, $newValues);
        echo json_encode($result);
        break;

    default:
        sendError('Invalid method', 405);
        break;
}