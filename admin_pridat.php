<?php
/** @var PDO $conn */
include 'includes/header.php';
require_once 'includes/dp.php';
?>
    <div id="zprava-kontejner" class="min-h-[72px] mb-2">
        <?php if (isset($_GET['uspech'])): ?>
            <div id="zprava" style="background-color: rgba(6, 78, 59, 0.3); border: 1px solid rgba(4, 120, 87, 0.5); color: #4ade80; border-radius: 0.75rem; padding: 1rem; font-weight: 500; display: flex; align-items: center; box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);">
                <span class="mr-2" style="margin-right: 0.5rem;">✅</span> Produkt byl úspěšně přidán!
            </div>
            <script>
                setTimeout(() => {
                    const zprava = document.getElementById('zprava');
                    zprava.style.transition = "all 0.5s ease-out";
                    zprava.style.opacity = "0";
                    zprava.style.transform = "translateY(-10px)";
                    setTimeout(() => {
                        zprava.style.display = 'none';
                        window.history.replaceState({}, document.title, window.location.pathname);
                    }, 500);
                }, 3000);
            </script>
        <?php endif; ?>
    </div>

    <div class="max-w-2xl mx-auto p-8 bg-white dark:bg-slate-800 rounded-2xl shadow-xl border border-slate-200 dark:border-slate-700">
        <h2 class="text-2xl font-bold mb-6 text-slate-800 dark:text-white">➕ Přidat nový produkt</h2>


        <form action="ulozit_produkt.php" method="POST" enctype="multipart/form-data" class="space-y-4">
            <div>
                <label class="block text-sm font-medium mb-1">Název produktu</label>
                <input type="text" name="nazev" required class="w-full p-2.5 bg-slate-100 dark:bg-slate-700 rounded-xl border border-slate-300 dark:border-slate-600 outline-none">
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Kategorie</label>
                <select name="podkategorie_id" required class="w-full p-2.5 bg-slate-100 dark:bg-slate-700 rounded-xl border border-slate-300 dark:border-slate-600 outline-none">
                    <option value="">-- Vyberte kategorii --</option>
                    <?php
                    $stmt = $conn->query("SELECT id, nazev FROM podkategorie");
                    while ($row = $stmt->fetch()) {
                        echo "<option value='{$row['id']}'>{$row['nazev']}</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Cena (Kč)</label>
                    <input type="number" name="cena" step="0.01" required class="w-full p-2.5 bg-slate-100 dark:bg-slate-700 rounded-xl border border-slate-300 dark:border-slate-600 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Skladem (ks)</label>
                    <input type="number" name="skladem" required class="w-full p-2.5 bg-slate-100 dark:bg-slate-700 rounded-xl border border-slate-300 dark:border-slate-600 outline-none">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Obrázek produktu</label>
                <input type="file" name="obrazek" accept="image/*" required class="w-full p-2.5 bg-slate-100 dark:bg-slate-700 rounded-xl border border-slate-300 dark:border-slate-600">
            </div>

            <button type="submit" name="ulozit" class="w-full py-3 bg-cyan-500 hover:bg-cyan-600 text-white font-bold rounded-xl transition-all shadow-md">
                Uložit produkt
            </button>
        </form>
    </div>

<?php include 'includes/footer.php'; ?>