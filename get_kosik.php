<?php
session_start();
require_once 'includes/dp.php';
/** @var PDO $conn */

header('Content-Type: application/json');

if (!isset($_SESSION['uzivatel_id'])) {
    echo json_encode(['error' => 'Nepřihlášen']);
    exit;
}

$stmt = $conn->prepare("
    SELECT k.*, p.nazev, p.cena, p.obrazek 
    FROM kosik k 
    JOIN produkty p ON k.produkt_id = p.id 
    WHERE k.uzivatel_id = :uid");
$stmt->execute(['uid' => $_SESSION['uzivatel_id']]);
echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));