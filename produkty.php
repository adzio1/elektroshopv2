<?php
require_once 'includes/dp.php';
/** @var PDO $conn */

// 1. Načtení kategorií pro boční lištu
try {
    $stmt_kat = $conn->query("SELECT * FROM kategorie WHERE aktivni = 1");
    $kategorie = $stmt_kat->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $kategorie = [];
}

// 2. Logika filtru a vyhledávání
$kategorie_id = isset($_GET['kategorie_id']) ? (int)$_GET['kategorie_id'] : null;
$hledany_text = isset($_GET['vyhledavani']) ? trim($_GET['vyhledavani']) : '';

try {
    // Základní SQL dotaz
    $sql = "SELECT p.* FROM produkty p 
            LEFT JOIN podkategorie pk ON p.podkategorie_id = pk.id 
            WHERE 1=1";
    $params = [];

    // Pokud je vybrána kategorie
    if ($kategorie_id) {
        $sql .= " AND pk.kategorie_id = :kategorie_id";
        $params['kategorie_id'] = $kategorie_id;
    }

    // Pokud je zadán text v hledání
    if ($hledany_text !== '') {
        $sql .= " AND p.nazev LIKE :hledani";
        $params['hledani'] = '%' . $hledany_text . '%';
    }

    $stmt = $conn->prepare($sql);
    $stmt->execute($params);
    $produkty = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "Chyba při načítání produktů: " . $e->getMessage();
    $produkty = [];
}

include 'includes/header.php';
?>

    <div class="w-full max-w-screen-2xl mx-auto p-4 flex gap-4">
        <aside class="w-52 flex-shrink-0">
            <div class="bg-white dark:bg-slate-800 p-6 rounded-2xl shadow-lg border border-slate-200 dark:border-slate-700">
                <h3 class="font-bold text-slate-800 dark:text-white mb-4">Kategorie</h3>
                <ul class="space-y-2">
                    <li><a href="produkty.php" class="text-slate-600 dark:text-slate-400 hover:text-cyan-500 transition">Všechny</a></li>
                    <?php foreach ($kategorie as $k): ?>
                        <li>
                            <a href="produkty.php?kategorie_id=<?= $k['id'] ?>"
                               class="text-slate-600 dark:text-slate-400 hover:text-cyan-500 transition">
                                <?= htmlspecialchars($k['nazev']) ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </aside>

        <main class="flex-grow">
            <h1 class="text-3xl font-bold text-slate-800 dark:text-white mb-8">Náš sortiment</h1>

            <form method="GET" action="produkty.php" class="mb-6 flex gap-2">
                <?php if ($kategorie_id): ?>
                    <input type="hidden" name="kategorie_id" value="<?= $kategorie_id ?>">
                <?php endif; ?>

                <input type="text" name="vyhledavani" value="<?= htmlspecialchars($hledany_text) ?>"
                       placeholder="Hledat produkt..."
                       class="flex-grow p-2.5 rounded-xl bg-white dark:bg-slate-800 border border-slate-300 dark:border-slate-600 focus:ring-2 focus:ring-cyan-500 outline-none">
                <button type="submit" class="px-6 py-2 bg-cyan-500 hover:bg-cyan-600 text-white font-bold rounded-xl transition">
                    Hledat
                </button>
            </form>

            <?php if (empty($produkty)): ?>
                <p class="text-slate-500">Žádné produkty nenalezeny.</p>
            <?php else: ?>
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                    <?php foreach ($produkty as $p): ?>
                        <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-lg border border-slate-200 dark:border-slate-700 p-4 flex flex-col">
                            <div class="h-32 w-full mb-3 flex items-center justify-center overflow-hidden rounded-xl bg-slate-100">
                                <img src="img/produkty/<?= htmlspecialchars($p['obrazek']) ?>"
                                     alt="<?= htmlspecialchars($p['nazev']) ?>"
                                     class="h-full w-full object-contain">
                            </div>
                            <h2 class="text-sm font-bold text-slate-800 dark:text-white line-clamp-2 min-h-[40px]">
                                <?= htmlspecialchars($p['nazev']) ?>
                            </h2>
                            <p class="text-lg font-black text-cyan-600 dark:text-cyan-400 mt-2 mb-4">
                                <?= number_format($p['cena'], 2) ?> Kč
                            </p>
                            <form action="pridat_do_kosiku.php" method="POST" class="mt-auto">
                                <input type="hidden" name="produkt_id" value="<?= $p['id'] ?>">
                                <button onclick="pridatDoKosiku(${p.id})"
                                        class="w-full py-2 bg-emerald-500 hover:bg-emerald-600 text-white font-bold rounded-lg transition text-sm">
                                    Do košíku
                                </button>
                            </form>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </main>
    </div>

<?php include 'includes/footer.php'; ?>