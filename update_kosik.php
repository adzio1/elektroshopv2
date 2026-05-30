<?php
session_start();
require_once 'includes/dp.php';
/** @var PDO $conn */

if (!isset($_SESSION['uzivatel_id'])) exit;

$data = json_decode(file_get_contents('php://input'), true);
$kosik_id = $data['id'];
$akce = $data['akce']; // 'plus' nebo 'minus'

if ($akce === 'plus') {
    $stmt = $conn->prepare("UPDATE kosik SET mnozstvi = mnozstvi + 1 WHERE id = :id AND uzivatel_id = :uid");
} else {
    $stmt = $conn->prepare("UPDATE kosik SET mnozstvi = mnozstvi - 1 WHERE id = :id AND uzivatel_id = :uid AND mnozstvi > 1");
}

$stmt->execute(['id' => $kosik_id, 'uid' => $_SESSION['uzivatel_id']]);
echo json_encode(['status' => 'ok']);