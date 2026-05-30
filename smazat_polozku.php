<?php
session_start();
require_once 'includes/dp.php';
/** @var PDO $conn */

$data = json_decode(file_get_contents('php://input'), true);
if (isset($data['id']) && isset($_SESSION['uzivatel_id'])) {
    $stmt = $conn->prepare("DELETE FROM kosik WHERE id = :id AND uzivatel_id = :uid");
    $stmt->execute(['id' => $data['id'], 'uid' => $_SESSION['uzivatel_id']]);
}