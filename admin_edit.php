<?php
/** @var PDO $conn */
session_start();
require_once 'includes/dp.php';
$row = ['id' => '', 'nazev' => '', 'cena' => '', 'skladem' => ''];
if (isset($_GET['id'])) {
    $stmt = $conn->prepare("SELECT * FROM produkty WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    $fetchedRow = $stmt->fetch();
    if ($fetchedRow) $row = $fetchedRow;
}

if (isset($_POST['update'])) {
    $sql = "UPDATE produkty SET nazev = ?, cena = ?, skladem = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    if($stmt->execute([$_POST['nazev'], $_POST['cena'], $_POST['skladem'], $_POST['id']])) {
        $_SESSION['message'] = "Produkt byl úspěšně upraven.";
    }
    header("Location: admin_sprava.php");
    exit();
}

include 'includes/header.php';
?>

    <div class="max-w-2xl mx-auto p-8">
        <h2 class="text-3xl font-bold text-slate-800 dark:text-white mb-8">✏️ Editace produktu</h2>
        <div class="bg-white dark:bg-slate-800 p-8 rounded-2xl shadow-xl border border-slate-200 dark:border-slate-700">
            <form method="POST" class="space-y-6">
                <input type="hidden" name="id" value="<?= htmlspecialchars($row['id']) ?>">
                <div>
                    <label class="block text-sm font-bold text-slate-600 dark:text-slate-300 mb-2">Název produktu</label>
                    <input type="text" name="nazev" value="<?= htmlspecialchars($row['nazev']) ?>" class="w-full p-3 bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-600 rounded-xl focus:ring-2 focus:ring-cyan-500 dark:text-white outline-none">
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-bold text-slate-600 dark:text-slate-300 mb-2">Cena (Kč)</label>
                        <input type="text" name="cena" value="<?= htmlspecialchars($row['cena']) ?>" class="w-full p-3 bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-600 rounded-xl focus:ring-2 focus:ring-cyan-500 dark:text-white outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-600 dark:text-slate-300 mb-2">Skladem (ks)</label>
                        <input type="text" name="skladem" value="<?= htmlspecialchars($row['skladem']) ?>" class="w-full p-3 bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-600 rounded-xl focus:ring-2 focus:ring-cyan-500 dark:text-white outline-none">
                    </div>
                </div>
                <button type="submit" name="update" class="w-full py-4 bg-cyan-500 text-white font-bold rounded-xl hover:bg-cyan-600 transition shadow-lg shadow-cyan-500/20">Uložit změny</button>
            </form>
        </div>
    </div>
<?php include 'includes/footer.php'; ?>