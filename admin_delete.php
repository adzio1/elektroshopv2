<?php
/** @var PDO $conn */
session_start();
require_once 'includes/dp.php';

if (isset($_GET['id'])) {
    $stmt = $conn->prepare("DELETE FROM produkty WHERE id = ?");
    if($stmt->execute([$_GET['id']])) {
        $_SESSION['message'] = "Produkt byl úspěšně smazán.";
    }
}
header("Location: admin_sprava.php");
exit();
