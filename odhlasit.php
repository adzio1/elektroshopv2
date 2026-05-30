<?php
session_start();
// kompletne vymazeme session data uzivatele
session_unset();
session_destroy();

// presmerujeme zpet na hlavni stranu
header("Location: index.php");
exit;