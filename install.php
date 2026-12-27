<?php
declare(strict_types=1);
/**
 * Pemasang automatik. Muat naik, buka /install.php, isi borang.
 * SELEPAS SELESAI: PADAM fail ini daripada pelayan.
 */
session_start();
$configFile = __DIR__ . '/config.php';
$schemaFile = __DIR__ . '/sql/schema.sql';
$e = fn($v) => htmlspecialchars((string)$v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$done = false;
$err = '';

if (is_file($configFile)) {
    http_response_code(403);
    exit('Sudah dipasang (config.php wujud). Padam install.php daripada pelayan.');
}
if (empty($_SESSION['ic'])) {
    $_SESSION['ic'] = bin2hex(random_bytes(16));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $p = fn($k) => trim((string)($_POST[$k] ?? ''));
    if (!hash_equals($_SESSION['ic'], $p('csrf'))) {
        $err = 'Sesi tidak sah.';
    } elseif (strlen($_POST['admin_pass'] ?? '') < 8) {
        $err = 'Kata laluan admin mesti sekurang-kurangnya 8 aksara.';
    } else {
        try {
            $pdo = new PDO(
                sprintf('mysql:host=%s;dbname=%s;charset=utf8mb4', $p('db_host'), $p('db_name')),
                $p('db_user'), (string)($_POST['db_pass'] ?? ''),
                [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
            );
            $pdo->exec((string)file_get_contents($schemaFile));
            $cfg = [
                'db_host' => $p('db_host'), 'db_name' => $p('db_name'),
                'db_user' => $p('db_user'), 'db_pass' => (string)($_POST['db_pass'] ?? ''),
                'gemini_api_key' => $p('gemini_api_key'), 'gemini_model' => 'gemini-2.5-flash',
                'admin_user' => $p('admin_user') ?: 'admin',
                'admin_pass_hash' => password_hash((string)$_POST['admin_pass'], PASSWORD_DEFAULT),
                'chat_rate_limit' => 20, 'app_name' => 'e-Asrama AI',
            ];
            file_put_contents($configFile, "<?php\nreturn " . var_export($cfg, true) . ";\n", LOCK_EX);
            @chmod($configFile, 0640);
            $done = true;
        } catch (Throwable $ex) {
            $err = 'Gagal: ' . $ex->getMessage();
        }
    }
}
?><!DOCTYPE html>
<html lang="ms"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Pemasangan e-Asrama AI</title><script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="assets/style.css"></head>
<body class="bg-slate-50 p-4"><div class="max-w-lg mx-auto card">
<h1 class="text-2xl font-black mb-4">Pemasangan e-Asrama AI</h1>
<?php if ($done): ?>
    <p class="p-3 rounded-xl bg-green-50 text-green-800 font-bold mb-4">Pemasangan berjaya.</p>
    <p class="mb-4 text-sm"><b class="text-red-600">PENTING:</b> padam <code>install.php</code> daripada pelayan sekarang.</p>
    <a class="btn" href="index.php">Buka Aplikasi</a>
<?php else: ?>
    <?php if ($err): ?><p class="p-3 rounded-xl bg-red-50 text-red-700 text-sm font-bold mb-4"><?= $e($err) ?></p><?php endif; ?>
    <form method="post" class="space-y-3">
        <input type="hidden" name="csrf" value="<?= $e($_SESSION['ic']) ?>">
        <div><label class="label">Hos MySQL</label><input class="input" name="db_host" value="localhost" required></div>
        <div><label class="label">Nama Pangkalan Data</label><input class="input" name="db_name" required></div>
        <div><label class="label">Pengguna DB</label><input class="input" name="db_user" required></div>
        <div><label class="label">Kata Laluan DB</label><input class="input" type="password" name="db_pass"></div>
        <div><label class="label">Kunci API Gemini (pilihan)</label><input class="input" name="gemini_api_key"></div>
        <hr>
        <div><label class="label">ID Admin</label><input class="input" name="admin_user" value="admin" required></div>
        <div><label class="label">Kata Laluan Admin (min 8)</label><input class="input" type="password" name="admin_pass" minlength="8" required></div>
        <button class="btn w-full">Pasang</button>
    </form>
<?php endif; ?>
</div></body></html>
