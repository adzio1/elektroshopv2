<?php
include 'includes/header.php';
?>

    <div class="p-8 bg-white dark:bg-slate-800 rounded-2xl shadow-xl border border-slate-200 dark:border-slate-700 text-center max-w-sm mx-auto">
        <form method="post" class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-slate-500 dark:text-slate-400 mb-2 text-left">Zabezpečení instalace</label>
                <input type="password" name="heslo" placeholder="Zadejte heslo" class="w-full p-2.5 bg-slate-100 dark:bg-slate-700 rounded-xl
                    text-slate-900 dark:text-white border border-slate-300 dark:border-slate-600 focus:outline-none focus:ring-2 focus:ring-cyan-500">
            </div>
            <button type="submit" name="odeslat" class="w-full p-2.5 bg-cyan-500 hover:bg-cyan-600 text-white font-bold rounded-xl shadow-md
                       transition-all cursor-pointer">Odeslat</button>
        </form>
    </div>

    <div class="max-w-sm mx-auto mt-6">
        <?php
        if (isset($_POST['odeslat'])) {
            $supr_heslo = "123456";
            $heslo = $_POST['heslo'];

            if ($heslo == $supr_heslo) {
                //1. Nactu PDO pripojeni
                require_once 'includes/dp.php';
                //pomucka aby mi nervalo conn
                /** @var PDO $conn */
                try {
                    //2. nejdrive smazu stare tabulky (v opacnem poradi kvuli cizim klicum)
                    $conn->exec("DROP TABLE IF EXISTS kosik"); // smaze nejdriv kosik
                    $conn->exec("DROP TABLE IF EXISTS produkty");
                    $conn->exec("DROP TABLE IF EXISTS podkategorie");
                    $conn->exec("DROP TABLE IF EXISTS kategorie");
                    $conn->exec("DROP TABLE IF EXISTS uzivatele");

                    //3. definice novych tabulek do promennych

                    //hlavni kategorie (Komponenty, Periferie...)
                    $tabul1 = "CREATE TABLE kategorie (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    nazev VARCHAR(100) NOT NULL,
                    aktivni TINYINT(1) DEFAULT 1
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";//ENGINE=podpora cizich klicu a transakce

                    //podkategorie (Grafiky, Mysi... vazba na hlavni kategorie)
                    $tabul2 = "CREATE TABLE podkategorie (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    kategorie_id INT NOT NULL,
                    nazev VARCHAR(100) NOT NULL,
                    FOREIGN KEY (kategorie_id) REFERENCES kategorie(id) ON DELETE CASCADE
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

                    // TABULKA: UŽIVATELÉ (Pro registraci a login)
                    $tabul_uzivatele = "CREATE TABLE uzivatele (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    jmeno VARCHAR(100) NOT NULL,
                    email VARCHAR(150) NOT NULL UNIQUE,
                    heslo VARCHAR(255) NOT NULL,
                    is_admin TINYINT(1) DEFAULT 0, -- 0 = běžný uživatel, 1 = admin
                    datum_registrace TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

                    // samotne produkty (cisty katalog zbozi na sklade)
                    $tabul3 = "CREATE TABLE produkty (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    podkategorie_id INT NOT NULL,
                    nazev VARCHAR(150) NOT NULL,
                    vyrobce VARCHAR(100) NOT NULL,
                    cena DECIMAL(10, 2) NOT NULL,
                    skladem INT DEFAULT 0,
                    zaruka_roky INT DEFAULT 2,
                    parametr_1 VARCHAR(100) NULL,
                    parametr_2 VARCHAR(100) NULL,
                    popis_produktu TEXT NULL,
                    obrazek VARCHAR(255) NULL,
                    datum_pridani TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    FOREIGN KEY (podkategorie_id) REFERENCES podkategorie(id) ON DELETE CASCADE
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

                    // 5. kosik (spojuje uzivatele a produkty + mnozstvi)
                    $tabul_kosik = "CREATE TABLE kosik (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    uzivatel_id INT NOT NULL,
                    produkt_id INT NOT NULL,
                    mnozstvi INT NOT NULL DEFAULT 1,
                    datum_pridani TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    FOREIGN KEY (uzivatel_id) REFERENCES uzivatele(id) ON DELETE CASCADE,
                    FOREIGN KEY (produkt_id) REFERENCES produkty(id) ON DELETE CASCADE
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

                    //4. postupne spusteni tvorby tabulek prez PDO
                    $conn->exec($tabul1);
                    $conn->exec($tabul2);
                    $conn->exec($tabul_uzivatele);
                    $conn->exec($tabul3);
                    $conn->exec($tabul_kosik); // Kosik se vytvori jako posledni

                    //zeleny alert pri uspechu
                    echo '
            <div class="p-4 bg-green-500/10 border border-green-500 text-green-500 font-medium rounded-xl text-center
                        hover:bg-green-500/20 hover:border-green-600 hover:text-green-600 transition-colors duration-200">
                ⚡ Databáze kompletně připravena! Máme tabulky pro Kategorie, Podkategorie, Uživatele, Produkty a samostatný Košík. Done!
            </div>';

                } catch (\PDOException $e) {
                    //cerveny alert - pokud by v SQL kodu byla chyba
                    echo '
            <div class="p-4 bg-red-500/10 border border-red-500 text-red-500 font-medium rounded-xl text-center">
                ❌ SQL Chyba při resetu databáze: ' . $e->getMessage() . '
            </div>';
                }

            } else {
                //cerveny alert - spatne heslo do instalace
                echo '
        <div class="p-4 bg-red-500/10 border border-red-500 text-red-500 font-medium rounded-xl text-center
                    hover:bg-red-500/20 hover:border-red-600 hover:text-green-600 transition-colors duration-200">
            ❌ GG! Zadal jsi špatné heslo. Zkus to znovu.
        </div>';
            }
        }
        ?>
    </div>

<?php
include 'includes/footer.php';
?>