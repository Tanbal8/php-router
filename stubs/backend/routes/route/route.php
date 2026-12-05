<?php

require_once __DIR__ . '/../../utils/dataManager.php';
require_once __DIR__ . '/../../utils/response.php';

$dataPath = __DIR__ . '/../../data/data.json';

$jsonFile = new DataManager($dataPath);

$data = $jsonFile->load();

switch ($method) {
    
    case 'GET':
        echo json_encode(["data" => $data]);
        break;

    case 'POST':
        $input = json_decode(file_get_contents('php://input'), true);
        if (!is_array($input)) {
            sendError('Invalid data', 400);
        }
        $result = $jsonFile->add($input);
        echo json_encode($result);
        break;

    case 'PATCH':
        $updates = json_decode(file_get_contents('php://input'), true);
        $result = $dataManager->updateMultiple($updates);
        if ($result === false) {
            sendError('No items were updated', 400);
        }
        echo json_encode($result);
        break;

    default:
        sendError('Invalid method', 405);
        break;
}