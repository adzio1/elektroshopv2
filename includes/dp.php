<?php
$host = 'localhost';
$db   = 'zaveros3';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

// Nastavení konfigurace pro PDO
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Vyhazuje ciste SQL chyby
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Vraci data jako asociativni pole
    PDO::ATTR_EMULATE_PREPARES   => false,                  // Vypne emulaci, zvysi bezpecnost
];

try {
    // Tímto radkem oficialne startuje PDO pripojeni
    $conn = new PDO("mysql:host=$host;dbname=$db;charset=$charset", $user, $pass, $options);
} catch (\PDOException $e) {
    // Pokud se pripojeni nepovede, vypise se chyba
    die("Chyba připojení k databázi: " . $e->getMessage());
}