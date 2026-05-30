<?php
session_start();
require_once 'includes/dp.php';
/** @var PDO $conn */

if (!isset($_SESSION['uzivatel_id'])) {
    header("Location: login.php"); // Pokud není přihlášen, pošli ho na login
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['produkt_id'])) {
    $uid = $_SESSION['uzivatel_id'];
    $pid = (int)$_POST['produkt_id'];

    // Zkontroluj, jestli už produkt v košíku je
    $stmt = $conn->prepare("SELECT id, mnozstvi FROM kosik WHERE uzivatel_id = :uid AND produkt_id = :pid");
    $stmt->execute(['uid' => $uid, 'pid' => $pid]);
    $polozka = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($polozka) {
        // Pokud je, jen přičti +1
        $stmt = $conn->prepare("UPDATE kosik SET mnozstvi = mnozstvi + 1 WHERE id = :id");
        $stmt->execute(['id' => $polozka['id']]);
    } else {
        // Pokud není, vlož nový řádek
        $stmt = $conn->prepare("INSERT INTO kosik (uzivatel_id, produkt_id, mnozstvi) VALUES (:uid, :pid, 1)");
        $stmt->execute(['uid' => $uid, 'pid' => $pid]);
    }
}

// Po přidání ho vrať zpět tam, kde byl
header("Location: produkty.php");
exit;