<?php
session_start();
require_once 'includes/dp.php';
/** @var PDO $conn */

// 1. Ověříme, zda je uživatel přihlášen
if (isset($_SESSION['uzivatel_id'])) {
    try {
        // 2. Smažeme všechny položky z košíku pro tohoto uživatele
        $stmt = $conn->prepare("DELETE FROM kosik WHERE uzivatel_id = :uid");
        $stmt->execute(['uid' => $_SESSION['uzivatel_id']]);

        // 3. Pošleme odpověď zpět pro JavaScript
        echo json_encode(['status' => 'success']);
    } catch (PDOException $e) {
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Nepřihlášen']);
}