<?php
include 'includes/header.php';
require_once 'includes/dp.php';
/** @var PDO $conn */

$chyba = "";
$uspech = "";

// Zpracování odeslaných formulářů
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // --- AKCE: PŘIHLÁŠENÍ ---
    if (isset($_POST['akce']) && $_POST['akce'] === 'login') {
        $email = trim($_POST['email']);
        $heslo = $_POST['heslo'];

        if (empty($email) || empty($heslo)) {
            $chyba = "Vyplňte všechna pole!";
        } else {
            $stmt = $conn->prepare("SELECT * FROM uzivatele WHERE email = :email");
            $stmt->execute(['email' => $email]);
            $uzivatel = $stmt->fetch();

            // BEZPEČNÉ OVĚŘENÍ: Porovnáme zadané heslo s hashem z databáze
            if ($uzivatel && password_verify($heslo, $uzivatel['heslo'])) {
                $_SESSION['uzivatel_id'] = $uzivatel['id'];
                $_SESSION['uzivatel_jmeno'] = $uzivatel['jmeno'];

                // --- TATO ŘÁDKA ZAJISTÍ FUNKČNOST ADMIN ROLE ---
                $_SESSION['uzivatel_is_admin'] = (bool)$uzivatel['is_admin'];

                $uspech = "Přihlášení proběhlo úspěšně!";
                header("Refresh: 1; url=index.php");
            } else {
                $chyba = "Nesprávný e-mail nebo heslo!";
            }
        }
    }

    // --- AKCE: REGISTRACE ---
    if (isset($_POST['akce']) && $_POST['akce'] === 'register') {
        $jmeno = trim($_POST['jmeno']);
        $email = trim($_POST['email']);
        $heslo = $_POST['heslo'];
        $heslo_potvrzeni = $_POST['heslo_potvrzeni'];

        if (empty($jmeno) || empty($email) || empty($heslo)) {
            $chyba = "Všechna pole jsou povinná!";
        } elseif ($heslo !== $heslo_potvrzeni) {
            $chyba = "Hesla se neshodují!";
        } else {
            try {
                $heslo_hash = password_hash($heslo, PASSWORD_BCRYPT);

                $stmt = $conn->prepare("INSERT INTO uzivatele (jmeno, email, heslo) VALUES (:jmeno, :email, :heslo)");
                $stmt->execute([
                        'jmeno' => $jmeno,
                        'email' => $email,
                        'heslo' => $heslo_hash
                ]);

                // --- ODESLÁNÍ STYLIZOVANÉHO HTML E-MAILU ---
                $to = $email;
                $subject = "=?UTF-8?B?".base64_encode("Vítejte v ElectroShopu! ⚡")."?=";

                $message = '
                <html>
                <head>
                    <meta charset="UTF-8">
                    <title>Registrace úspěšná</title>
                </head>
                <body style="margin: 0; padding: 0; font-family: \'Segoe UI\', Tahoma, Geneva, Verdana, sans-serif; background-color: #f1f5f9; color: #334155;">
                    <table align="center" border="0" cellpadding="0" cellspacing="0" width="100%" style="max-width: 600px; margin: 20px auto; background-color: #ffffff; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); border-collapse: collapse;">
                        <tr>
                            <td bgcolor="#06b6d4" style="padding: 30px 20px; text-align: center;">
                                <h1 style="color: #ffffff; margin: 0; font-size: 28px; font-weight: 800; letter-spacing: 0.05em;">⚡ ELECTROSHOP</h1>
                            </td>
                        </tr>
                        <tr>
                            <td style="padding: 40px 30px;">
                                <h2 style="color: #0f172a; margin-top: 0; font-size: 22px;">Ahoj ' . htmlspecialchars($jmeno) . ',</h2>
                                <p style="font-size: 16px; line-height: 1.6; color: #475569;">
                                    Tvoje registrace do e-shopu <strong>ElectroShop</strong> proběhla úspěšně!
                                </p>
                                <table border="0" cellpadding="0" cellspacing="0" style="margin: 0 auto;">
                                    <tr>
                                        <td align="center" bgcolor="#06b6d4" style="border-radius: 12px;">
                                            <a href="http://localhost/zaveros/login.php" target="_blank" style="display: inline-block; padding: 14px 30px; font-size: 16px; color: #ffffff; font-weight: bold; text-decoration: none; letter-spacing: 0.5px;">Přihlásit se k účtu →</a>
                                        </td>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                    </table>
                </body>
                </html>
                ';

                $headers = "MIME-Version: 1.0" . "\r\n";
                $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
                $headers .= "From: no-reply@electroshop.cz" . "\r\n";

                @mail($to, $subject, $message, $headers);

                $uspech = "Registrace hotová! Nyní budete přesměrováni na přihlášení.";
                header("Refresh: 2; url=login.php");

            } catch (PDOException $e) {
                if ($e->getCode() == 23000) {
                    $chyba = "Tento e-mail už u nás existuje!";
                } else {
                    $chyba = "Chyba: " . $e->getMessage();
                }
            }
        }
    }
}
?>

    <div class="w-full max-w-md mx-auto mt-12 px-4">
        <?php if (!empty($chyba)): ?>
            <div class="mb-4 p-3 bg-red-500/10 border border-red-500 text-red-500 rounded-xl text-center text-sm font-medium"><?php echo $chyba; ?></div>
        <?php endif; ?>
        <?php if (!empty($uspech)): ?>
            <div class="mb-4 p-3 bg-green-500/10 border border-green-500 text-green-500 rounded-xl text-center text-sm font-medium"><?php echo $uspech; ?></div>
        <?php endif; ?>

        <div class="bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-100 rounded-2xl shadow-xl border border-slate-200 dark:border-slate-700 overflow-hidden">
            <div id="form-title" class="bg-cyan-500 text-white font-bold text-center py-4 text-lg uppercase tracking-wide transition-colors duration-300">
                Přihlášení uživatele
            </div>
            <div class="p-6">
                <form id="login-form" method="post" class="space-y-4">
                    <input type="hidden" name="akce" value="login">
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-500 dark:text-slate-400 mb-1">E-mail:</label>
                        <input type="email" name="email" required class="w-full p-2.5 bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-600 rounded-xl focus:outline-none focus:ring-2 focus:ring-cyan-500 dark:text-white">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-500 dark:text-slate-400 mb-1">Heslo:</label>
                        <div class="relative flex items-center">
                            <input type="password" id="login-heslo" name="heslo" required class="w-full p-2.5 pr-12 bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-600 rounded-xl focus:outline-none focus:ring-2 focus:ring-cyan-500 dark:text-white">
                            <button type="button" onclick="toggleHeslo('login-heslo', 'oko-login')" class="absolute right-3 p-1 text-slate-400 hover:text-slate-600 cursor-pointer">
                                <svg id="oko-login" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5"><path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88" /></svg>
                            </button>
                        </div>
                    </div>
                    <button type="submit" class="w-full py-2.5 bg-cyan-500 hover:bg-cyan-600 text-white font-bold rounded-xl shadow transition-all cursor-pointer">Přihlásit se</button>
                    <p class="text-center text-xs text-slate-500 dark:text-slate-400 mt-4">
                        Nemáš účet? <a href="#" onclick="prepniFormular(true)" class="text-cyan-500 font-bold hover:underline">Zaregistruj se</a>
                    </p>
                </form>

                <form id="register-form" method="post" class="space-y-4 hidden">
                    <input type="hidden" name="akce" value="register">
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-500 dark:text-slate-400 mb-1">Celé jméno:</label>
                        <input type="text" name="jmeno" class="w-full p-2.5 bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-600 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500 dark:text-white">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-500 dark:text-slate-400 mb-1">E-mail:</label>
                        <input type="email" name="email" class="w-full p-2.5 bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-600 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500 dark:text-white">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-500 dark:text-slate-400 mb-1">Heslo:</label>
                        <div class="relative flex items-center">
                            <input type="password" id="reg-heslo" name="heslo" class="w-full p-2.5 pr-20 bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-600 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500 dark:text-white">
                            <span id="stav-hesla-1" class="absolute right-12 text-sm font-bold"></span>
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-500 dark:text-slate-400 mb-1">Potvrzení hesla:</label>
                        <div class="relative flex items-center">
                            <input type="password" id="reg-heslo-potvrzeni" name="heslo_potvrzeni" class="w-full p-2.5 pr-20 bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-600 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500 dark:text-white">
                            <span id="stav-hesla-2" class="absolute right-12 text-sm font-bold"></span>
                        </div>
                    </div>
                    <button type="submit" class="w-full py-2.5 bg-emerald-500 hover:bg-emerald-600 text-white font-bold rounded-xl shadow transition-all cursor-pointer">Vytvořit účet</button>
                    <p class="text-center text-xs text-slate-500 dark:text-slate-400 mt-4">
                        Už máš účet? <a href="#" onclick="prepniFormular(false)" class="text-cyan-500 font-bold hover:underline">Přihlásit se</a>
                    </p>
                </form>
            </div>
        </div>
    </div>
    <script src="js/script.js" defer></script>
<?php include 'includes/footer.php'; ?>