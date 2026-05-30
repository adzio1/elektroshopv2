<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!doctype html>
<html lang="cs" id="theme-root">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ElectroShop - Závěrečná práce</title>
    <link rel="icon" type="image/x-icon" href="img/logo.svg">
    <link rel="stylesheet" href="css/style.css">
</head>

<body class="bg-slate-100 text-slate-900 dark:bg-slate-900 dark:text-slate-100 min-h-screen flex flex-col font-sans">

<div class="bg-slate-900 text-slate-400 text-xs py-2 border-b border-slate-700">
    <div class="max-w-6xl mx-auto px-4 flex justify-end gap-6">
        <div class="flex items-center gap-2">
            <span>📞 +420 123 456 789</span>
        </div>
        <div class="flex items-center gap-2">
            <span>✉️ info@elektroshop.cz</span>
        </div>
    </div>
</div>

<nav class="bg-white dark:bg-slate-800 shadow-md border-b border-slate-200 dark:border-slate-700 p-4">
    <div class="max-w-6xl mx-auto flex justify-between items-center">
        <a href="index.php" class="text-2xl font-extrabold text-cyan-500 tracking-wider">⚡ ELECTROSHOP</a>

        <div class="flex items-center gap-6 font-medium">
            <a href="index.php" class="hover:text-cyan-500 transition-colors">Domů</a>
            <a href="tvorb_tabulky.php" class="hover:text-cyan-500 transition-colors">Vytvoření tabulek</a>
            <a href="produkty.php" class="hover:text-cyan-500 transition-colors">Produkty</a>
            <button id="kosik-btn" class="relative hover:text-cyan-500 transition-colors">
                🛒 Košík
                <span id="kosik-pocet" class="absolute -top-2 -right-3 bg-red-500 text-white text-[10px] px-1.5 rounded-full">0</span>
            </button>

            <div id="kosik-drawer" class="fixed top-0 right-0 h-full w-96 bg-white dark:bg-slate-800 shadow-2xl z-50 transform translate-x-full transition-transform duration-300 border-l border-slate-200 dark:border-slate-700">
                <div class="p-6 flex justify-between items-center border-b dark:border-slate-700">
                    <h2 class="text-xl font-bold">Tvůj košík</h2>
                    <button id="close-kosik" class="text-2xl">✕</button>
                </div>
                <div id="kosik-obsah" class="p-4 overflow-y-auto h-[calc(100vh-150px)]">
                    <p class="text-slate-500 text-center mt-10">Košík je zatím prázdný.</p>
                </div>
            </div>
            <?php if (isset($_SESSION['uzivatel_is_admin']) && $_SESSION['uzivatel_is_admin'] === true): ?>
                <div class="relative inline-block text-left">
                    <button type="button" id="admin-dropdown-btn" class="inline-flex justify-center items-center gap-x-1.5 rounded-xl bg-red-500 hover:bg-red-600 px-4 py-2 text-sm font-bold text-white shadow transition-all cursor-pointer">
                        Admin
                        <svg class="-mr-1 h-5 w-5 text-white" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
                        </svg>
                    </button>

                    <div id="admin-dropdown-menu" class="hidden absolute right-0 z-50 mt-3 w-72 origin-top-right rounded-2xl bg-white dark:bg-slate-700 shadow-2xl border border-slate-200 dark:border-slate-600 overflow-hidden transition-all">
                        <div class="py-3">
                            <a href="admin_pridat.php" class="flex items-center gap-4 px-6 py-4 text-base font-semibold text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-600 transition-colors border-b border-slate-100 dark:border-slate-600">
                                <span class="text-xl">➕</span> Přidání výrobku
                            </a>
                            <a href="admin_sprava.php" class="flex items-center gap-4 px-6 py-4 text-base font-semibold text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-600 transition-colors">
                                <span class="text-xl">⚙️</span> Editace + Mazání
                            </a>
                            <a href="admin_kategorie.php" class="flex items-center gap-4 px-6 py-4 text-base font-semibold text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-600 transition-colors">
                                <span class="text-xl">➕</span> kategorie + podkategorie
                            </a>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <button id="theme-toggle" class="flex items-center gap-2 px-3 py-2 rounded-xl bg-slate-100 dark:bg-slate-700 hover:bg-slate-200 dark:hover:bg-slate-600 border border-slate-200 dark:border-slate-600 transition-all cursor-pointer">
                <span class="dark:hidden flex items-center gap-2">🌙 Tmavý režim</span>
                <span class="hidden dark:flex items-center gap-2">☀️ Světlý režim</span>
            </button>

            <?php if (isset($_SESSION['uzivatel_jmeno'])): ?>
                <div class="flex items-center gap-4 border-l border-slate-300 dark:border-slate-600 pl-4">
                    <span class="text-sm font-semibold text-cyan-600 dark:text-cyan-400">
                        👤 <?php echo htmlspecialchars($_SESSION['uzivatel_jmeno']); ?>
                    </span>
                    <a href="odhlasit.php" class="text-xs bg-red-500 hover:bg-red-600 text-white px-2.5 py-1.5 rounded-lg shadow transition-all">
                        Odhlásit
                    </a>
                </div>
            <?php else: ?>
                <a href="login.php" class="border-l border-slate-300 dark:border-slate-600 pl-4 text-cyan-500 hover:text-cyan-600 font-bold transition-colors">
                    Přihlásit se →
                </a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<main class="flex-grow w-full">