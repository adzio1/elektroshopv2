<?php
require_once 'includes/dp.php';
/** @var PDO $conn */

try {
    // Vytáhneme 4 nejnovější produkty
    $stmt = $conn->query("SELECT * FROM produkty ORDER BY datum_pridani DESC LIMIT 4");
    $novinky = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $novinky = [];
}
?>
<?php include 'includes/header.php'; ?>

<div class="max-w-6xl mx-auto p-6">
    <div class="p-8 bg-slate-800 rounded-2xl shadow-2xl border border-slate-700 text-center max-w-sm mx-auto mb-12">
        <h3 class="text-3xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 to-blue-500 mb-2">
            Vítejte v ElectroShopu
        </h3>
        <p class="text-slate-400 text-sm">Nejlepší elektronika na jednom místě.</p>
    </div>

    <h2 class="text-2xl font-bold text-slate-800 dark:text-white mb-6">Poslední novinky</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <?php foreach ($novinky as $p): ?>
            <div class="bg-white dark:bg-slate-800 p-4 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-lg hover:border-cyan-500 transition-all">
                <img src="img/produkty/<?= htmlspecialchars($p['obrazek']) ?>" class="w-full h-40 object-contain mb-4 rounded-lg">
                <h4 class="font-bold text-slate-800 dark:text-white"><?= htmlspecialchars($p['nazev']) ?></h4>
                <p class="text-cyan-500 font-black mt-2"><?= number_format($p['cena'], 2) ?> Kč</p>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
