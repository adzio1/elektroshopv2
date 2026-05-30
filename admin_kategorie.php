<?php
/** @var PDO $conn */
require_once 'includes/dp.php';

// 1. ZPRACOVÁNÍ FORMULÁŘŮ (Logika musí být před HTML)
if (isset($_POST['pridat_kat'])) {
    $stmt = $conn->prepare("INSERT INTO kategorie (nazev) VALUES (?)");
    if ($stmt->execute([$_POST['kat_nazev']])) {
        header("Location: admin_kategorie.php?uspech_kat=1");
        exit();
    }
}

if (isset($_POST['pridat_podkat'])) {
    $stmt = $conn->prepare("INSERT INTO podkategorie (kategorie_id, nazev) VALUES (?, ?)");
    if ($stmt->execute([$_POST['kategorie_id'], $_POST['podkat_nazev']])) {
        header("Location: admin_kategorie.php?uspech_podkat=1");
        exit();
    }
}

// 2. VYKRESLENÍ STRÁNKY (Až po zpracování)
include 'includes/header.php';
?>

    <div class="max-w-4xl mx-auto p-8 space-y-8">
        <h2 class="text-3xl font-bold text-slate-800 dark:text-white">⚙️ Správa kategorií</h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">

            <form method="POST" class="p-6 bg-white dark:bg-slate-800 rounded-2xl shadow-lg border border-slate-200 dark:border-slate-700">
                <?php if (isset($_GET['uspech_kat'])): ?>
                    <div id="zprava_kat" style="background-color: rgba(6, 78, 59, 0.3); border: 1px solid rgba(4, 120, 87, 0.5); color: #4ade80; padding: 1rem; border-radius: 0.75rem; margin-bottom: 1rem;">
                        ✅ Kategorie byla přidána!
                    </div>
                <?php endif; ?>

                <h3 class="text-xl font-semibold mb-4">Nová hlavní kategorie</h3>
                <input type="text" name="kat_nazev" placeholder="Např. Komponenty" required class="w-full p-2.5 mb-4 bg-slate-100 dark:bg-slate-700 rounded-xl border border-slate-300 dark:border-slate-600">
                <button type="submit" name="pridat_kat" class="w-full py-2 bg-cyan-500 text-white font-bold rounded-xl">Přidat kategorii</button>
            </form>

            <form method="POST" class="p-6 bg-white dark:bg-slate-800 rounded-2xl shadow-lg border border-slate-200 dark:border-slate-700">
                <?php if (isset($_GET['uspech_podkat'])): ?>
                    <div id="zprava_podkat" style="background-color: rgba(6, 78, 59, 0.3); border: 1px solid rgba(4, 120, 87, 0.5); color: #4ade80; padding: 1rem; border-radius: 0.75rem; margin-bottom: 1rem;">
                        ✅ Podkategorie byla přidána!
                    </div>
                <?php endif; ?>

                <h3 class="text-xl font-semibold mb-4">Nová podkategorie</h3>
                <select name="kategorie_id" required class="w-full p-2.5 mb-2 bg-slate-100 dark:bg-slate-700 rounded-xl border border-slate-300 dark:border-slate-600">
                    <?php
                    $kat = $conn->query("SELECT * FROM kategorie");
                    while ($row = $kat->fetch()) {
                        echo "<option value='{$row['id']}'>{$row['nazev']}</option>";
                    }
                    ?>
                </select>
                <input type="text" name="podkat_nazev" placeholder="Např. Grafické karty" required class="w-full p-2.5 mb-4 bg-slate-100 dark:bg-slate-700 rounded-xl border border-slate-300 dark:border-slate-600">
                <button type="submit" name="pridat_podkat" class="w-full py-2 bg-cyan-500 text-white font-bold rounded-xl">Přidat podkategorii</button>
            </form>
        </div>
    </div>

    <script>
        setTimeout(() => {
            ['zprava_kat', 'zprava_podkat'].forEach(id => {
                const el = document.getElementById(id);
                if (el) {
                    el.style.transition = "all 0.5s";
                    el.style.opacity = "0";
                    setTimeout(() => { el.style.display = 'none'; }, 500);
                }
            });
            window.history.replaceState({}, document.title, window.location.pathname);
        }, 3000);
    </script>

<?php include 'includes/footer.php'; ?>