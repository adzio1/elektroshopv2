<?php
/** @var PDO $conn */
require_once 'includes/dp.php';

if (isset($_POST['ulozit'])) {
    $nazev = $_POST['nazev'];
    $cena = $_POST['cena'];
    $skladem = $_POST['skladem'];
    $podkategorie_id = $_POST['podkategorie_id'];

    $uploadDir = 'img/produkty/';
    if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

    $fileName = time() . '_' . basename($_FILES['obrazek']['name']);
    $targetPath = $uploadDir . $fileName;

    if (move_uploaded_file($_FILES['obrazek']['tmp_name'], $targetPath)) {
        $sql = "INSERT INTO produkty (nazev, cena, skladem, obrazek, podkategorie_id, vyrobce) VALUES (?, ?, ?, ?, ?, 'Neznámý')";
        $stmt = $conn->prepare($sql);

        if ($stmt->execute([$nazev, $cena, $skladem, $fileName, $podkategorie_id])) {
            // Úspěch: pošle zpět na formulář s parametrem v URL
            header("Location: admin_pridat.php?uspech=1");
            exit();
        }
    }
}
// Pokud se něco nepovede, pošle zpět bez úspěchu
header("Location: admin_pridat.php?chyba=1");
exit();
?>