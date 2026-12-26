<?php

function getJsonPostInput() {
    $json = file_get_contents('php://input');
    $result = json_decode($json);

    if (json_last_error() !== JSON_ERROR_NONE) {
        http_response_code(400);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Invalid JSON']);
        exit;
    }
    return $result;
}