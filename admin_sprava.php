<?php
session_start();
/** @var PDO $conn */
require_once 'includes/dp.php';

$search = isset($_GET['search']) ? $_GET['search'] : '';
$sql = "SELECT * FROM produkty WHERE nazev LIKE ?";
$stmt = $conn->prepare($sql);
$stmt->execute(['%' . $search . '%']);
$data = $stmt->fetchAll();

include 'includes/header.php';
?>

<?php if (isset($_SESSION['message'])): ?>
    <div class="zprava-flash m-4 p-4 bg-emerald-900/30 border border-emerald-500/50 text-emerald-400 rounded-xl font-bold flex items-center">
        <span class="mr-2">✅</span> <?= $_SESSION['message'] ?>
    </div>
    <?php unset($_SESSION['message']); ?>
<?php endif; ?>

    <div class="max-w-6xl mx-auto p-8">
        <h2 class="text-3xl font-bold text-slate-800 dark:text-white mb-8">⚙️ Správa produktů</h2>

        <form method="GET" class="mb-8">
            <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="Hledat podle názvu..." class="w-full md:w-1/3 p-3 bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-600 rounded-xl focus:outline-none focus:ring-2 focus:ring-cyan-500 text-slate-800 dark:text-white">
            <button type="submit" class="ml-2 px-6 py-3 bg-cyan-500 text-white font-bold rounded-xl hover:bg-cyan-600 transition">Hledat</button>
        </form>

        <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-xl overflow-hidden border border-slate-200 dark:border-slate-700">

            <table class="w-full text-left border-collapse">
                <thead class="bg-slate-100 dark:bg-slate-700 text-slate-700 dark:text-slate-200 uppercase text-xs font-bold tracking-wider border-b border-slate-200 dark:border-slate-600">
                <tr>
                    <th class="p-4">ID</th>
                    <th class="p-4">Název</th>
                    <th class="p-4">Cena</th>
                    <th class="p-4">Skladem</th>
                    <th class="p-4 text-center">Akce</th>
                </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 dark:divide-slate-700 text-slate-700 dark:text-slate-300">
                <?php foreach ($data as $row): ?>
                    <tr class="hover:bg-slate-50 dark:hover:bg-slate-700/30 transition">
                        <td class="p-4"><?= htmlspecialchars($row['id']) ?></td>
                        <td class="p-4 font-semibold"><?= htmlspecialchars($row['nazev']) ?></td>
                        <td class="p-4"><?= number_format($row['cena'], 2, ',', ' ') ?> Kč</td>
                        <td class="p-4"><?= htmlspecialchars($row['skladem']) ?> ks</td>
                        <td class="p-4 flex justify-center gap-2">
                            <a href="admin_edit.php?id=<?= $row['id'] ?>" class="bg-green-500 hover:bg-green-600 text-white p-2 rounded-lg transition">✏️</a>
                            <a href="admin_delete.php?id=<?= $row['id'] ?>" onclick="return confirm('Opravdu smazat?')" class="bg-red-500 hover:bg-red-600 text-white p-2 rounded-lg transition">🗑️</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        // Automatické skrytí zprávy po 3 sekundách
        setTimeout(() => {
            document.querySelectorAll('.zprava-flash').forEach(el => {
                el.style.transition = "opacity 0.5s";
                el.style.opacity = "0";
                setTimeout(() => el.remove(), 500);
            });
            window.history.replaceState({}, document.title, window.location.pathname);
        }, 3000);
    </script>

<?php include 'includes/footer.php'; ?>