<?php
header('Content-Type: application/json');
$settingsFile = 'settings.json';

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if (file_exists($settingsFile)) {
        echo file_get_contents($settingsFile);
    } else {
        echo json_encode(['maintenance_mode' => false]);
    }
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $maintenance_mode = isset($_POST['maintenance_mode']) && $_POST['maintenance_mode'] === 'true';
    $data = ['maintenance_mode' => $maintenance_mode];
    file_put_contents($settingsFile, json_encode($data));
    echo json_encode(['success' => true]);
    exit;
}
?>
