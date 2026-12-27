<?php
declare(strict_types=1);
require dirname(__DIR__) . '/includes/bootstrap.php';

$msg = '';
// ---- Log keluar / masuk ----
if (isset($_POST['logout']) && csrf_check($_POST['csrf'] ?? null)) {
    unset($_SESSION['admin']);
}
if (isset($_POST['login']) && csrf_check($_POST['csrf'] ?? null)) {
    $hash = (string)cfg('admin_pass_hash', '');
    usleep(500000); // perlahankan serangan brute-force
    if ($hash !== '' && hash_equals((string)cfg('admin_user'), (string)($_POST['user'] ?? ''))
        && password_verify((string)($_POST['pass'] ?? ''), $hash)) {
        session_regenerate_id(true);
        $_SESSION['admin'] = true;
    } else {
        $msg = 'ID atau kata laluan salah (atau admin belum ditetapkan dalam config.php).';
    }
}
$isAdmin = !empty($_SESSION['admin']);

// ---- Tindakan CRUD (hanya admin + CSRF) ----
if ($isAdmin && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && csrf_check($_POST['csrf'] ?? null)) {
    $pdo = db();
    try {
        switch ($_POST['action']) {
            case 'add_file':
                $url = safe_url($_POST['url'] ?? '');
                $pdo->prepare('INSERT INTO files (name,cat,icon,description,url) VALUES (?,?,?,?,?)')
                    ->execute([trim($_POST['name']), trim($_POST['cat']), 'fa-file-pdf', trim($_POST['description']), $url ?: null]);
                $msg = 'Fail ditambah.';
                break;
            case 'del_file':
                $pdo->prepare('DELETE FROM files WHERE id=?')->execute([(int)$_POST['id']]);
                $msg = 'Fail dipadam.';
                break;
            case 'add_siska':
                $pdo->prepare('INSERT INTO siska_records (kod,jenis,markah) VALUES (?,?,?)')
                    ->execute([strtoupper(trim($_POST['kod'])), trim($_POST['jenis']), (int)$_POST['markah']]);
                $msg = 'Rekod SisKA ditambah.';
                break;
            case 'upd_file':
                $pdo->prepare('UPDATE files SET name=?,cat=?,description=?,url=? WHERE id=?')
                    ->execute([trim($_POST['name']), trim($_POST['cat']), trim($_POST['description']), safe_url($_POST['url'] ?? '') ?: null, (int)$_POST['id']]);
                $msg = 'Fail dikemas kini.';
                break;
            case 'upd_siska':
                $pdo->prepare('UPDATE siska_records SET kod=?,jenis=?,markah=? WHERE id=?')
                    ->execute([strtoupper(trim($_POST['kod'])), trim($_POST['jenis']), (int)$_POST['markah'], (int)$_POST['id']]);
                $msg = 'Rekod SisKA dikemas kini.';
                break;
            case 'upd_routine':
                $pdo->prepare('UPDATE routines SET waktu=?,aktiviti=?,wajib=? WHERE id=?')
                    ->execute([$_POST['waktu'], trim($_POST['aktiviti']), isset($_POST['wajib']) ? 1 : 0, (int)$_POST['id']]);
                $msg = 'Rutin dikemas kini.';
                break;
            case 'upd_sop':
                $pdo->prepare('UPDATE sops SET title=?,value=?,body=? WHERE id=?')
                    ->execute([trim($_POST['title']), trim($_POST['value']) ?: null, trim($_POST['body']) ?: null, (int)$_POST['id']]);
                $msg = 'SOP dikemas kini.';
                break;
            case 'add_routine':
                $pdo->prepare('INSERT INTO routines (waktu,aktiviti,icon,wajib) VALUES (?,?,?,?)')
                    ->execute([$_POST['waktu'], trim($_POST['aktiviti']), 'fa-clock', isset($_POST['wajib']) ? 1 : 0]);
                $msg = 'Rutin ditambah.';
                break;
            case 'del_routine':
                $pdo->prepare('DELETE FROM routines WHERE id=?')->execute([(int)$_POST['id']]);
                $msg = 'Rutin dipadam.';
                break;
            case 'add_sop':
                $grp = in_array($_POST['grp'], ['kecemasan', 'prokem', 'hr'], true) ? $_POST['grp'] : 'kecemasan';
                $pdo->prepare('INSERT INTO sops (grp,title,value,body) VALUES (?,?,?,?)')
                    ->execute([$grp, trim($_POST['title']), trim($_POST['value']) ?: null, trim($_POST['body']) ?: null]);
                $msg = 'SOP ditambah.';
                break;
            case 'del_sop':
                $pdo->prepare('DELETE FROM sops WHERE id=?')->execute([(int)$_POST['id']]);
                $msg = 'SOP dipadam.';
                break;
            case 'del_siska':
                $pdo->prepare('DELETE FROM siska_records WHERE id=?')->execute([(int)$_POST['id']]);
                $msg = 'Rekod dipadam.';
                break;
        }
    } catch (PDOException $ex) {
        $msg = 'Ralat pangkalan data (mungkin kod duplikat).';
    }
}
?><!DOCTYPE html>
<html lang="ms"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Admin - e-Asrama AI</title>
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="../assets/style.css"></head>
<body class="bg-slate-50 p-4"><div class="max-w-4xl mx-auto">
<h1 class="text-2xl font-black mb-4">Panel Admin <a class="text-sm font-normal underline ml-3" href="../index.php">&larr; Laman utama</a></h1>
<?php if ($msg): ?><p class="mb-4 p-3 rounded-xl bg-blue-50 text-blue-800 text-sm font-bold"><?= e($msg) ?></p><?php endif; ?>

<?php if (!$isAdmin): ?>
    <form method="post" class="card max-w-sm space-y-4">
        <?= csrf_field() ?><input type="hidden" name="login" value="1">
        <div><label class="label">ID Admin</label><input class="input" name="user" required></div>
        <div><label class="label">Kata Laluan</label><input class="input" type="password" name="pass" required></div>
        <button class="btn w-full">Log Masuk</button>
    </form>
<?php else:
    $files = db()->query('SELECT * FROM files ORDER BY sort_order,id')->fetchAll();
    $siska = db()->query('SELECT * FROM siska_records ORDER BY kod')->fetchAll();
    $routines = db()->query('SELECT * FROM routines ORDER BY waktu')->fetchAll();
    $sops = db()->query('SELECT * FROM sops ORDER BY grp, sort_order, id')->fetchAll(); ?>
    <form method="post" class="mb-6"><?= csrf_field() ?><button class="btn btn-outline" name="logout" value="1">Log Keluar</button></form>

    <?php
    // Borang edit (dibuka melalui ?edit=jenis:id)
    $edit = null; $kind = '';
    if (preg_match('/^(file|siska|routine|sop):(\d+)$/', (string)($_GET['edit'] ?? ''), $m)) {
        $kind = $m[1];
        $tbl = ['file' => 'files', 'siska' => 'siska_records', 'routine' => 'routines', 'sop' => 'sops'][$kind];
        $st = db()->prepare("SELECT * FROM $tbl WHERE id=?"); // $tbl daripada whitelist di atas
        $st->execute([(int)$m[2]]);
        $edit = $st->fetch() ?: null;
    }
    if ($edit): ?>
    <section class="card mb-8 border-blue-400">
        <h2 class="font-extrabold mb-4">Sunting rekod (<?= e($kind) ?> #<?= (int)$edit['id'] ?>)</h2>
        <form method="post" class="grid md:grid-cols-2 gap-3">
            <?= csrf_field() ?><input type="hidden" name="action" value="upd_<?= e($kind) ?>"><input type="hidden" name="id" value="<?= (int)$edit['id'] ?>">
            <?php if ($kind === 'file'): ?>
                <input class="input" name="name" value="<?= e($edit['name']) ?>" required maxlength="190">
                <input class="input" name="cat" value="<?= e($edit['cat']) ?>" required maxlength="60">
                <input class="input md:col-span-2" name="description" value="<?= e($edit['description']) ?>" required>
                <input class="input md:col-span-2" name="url" value="<?= e($edit['url']) ?>" maxlength="500">
            <?php elseif ($kind === 'siska'): ?>
                <input class="input" name="kod" value="<?= e($edit['kod']) ?>" required maxlength="20">
                <input class="input" name="jenis" value="<?= e($edit['jenis']) ?>" required maxlength="190">
                <input class="input" type="number" name="markah" value="<?= (int)$edit['markah'] ?>" required min="0">
            <?php elseif ($kind === 'routine'): ?>
                <input class="input" type="time" name="waktu" value="<?= e(substr($edit['waktu'], 0, 5)) ?>" required>
                <input class="input" name="aktiviti" value="<?= e($edit['aktiviti']) ?>" required maxlength="190">
                <label class="flex items-center gap-2 text-sm font-bold"><input type="checkbox" name="wajib" <?= $edit['wajib'] ? 'checked' : '' ?>> Wajib</label>
            <?php else: ?>
                <input class="input" name="title" value="<?= e($edit['title']) ?>" required maxlength="190">
                <input class="input" name="value" value="<?= e($edit['value']) ?>" maxlength="60">
                <input class="input md:col-span-2" name="body" value="<?= e($edit['body']) ?>">
            <?php endif; ?>
            <div class="md:col-span-2 flex gap-3"><button class="btn">Simpan</button><a class="btn btn-outline" href="index.php">Batal</a></div>
        </form>
    </section>
    <?php endif; ?>

    <section class="card mb-8">
        <h2 class="font-extrabold mb-4">Dokumen / Fail</h2>
        <form method="post" class="grid md:grid-cols-2 gap-3 mb-6">
            <?= csrf_field() ?><input type="hidden" name="action" value="add_file">
            <input class="input" name="name" placeholder="Nama dokumen" required maxlength="190">
            <input class="input" name="cat" placeholder="Kategori" required maxlength="60">
            <input class="input md:col-span-2" name="description" placeholder="Penerangan" required>
            <input class="input" name="url" placeholder="https:// pautan muat turun (pilihan)" maxlength="500">
            <button class="btn">Tambah</button>
        </form>
        <?php foreach ($files as $f): ?>
            <form method="post" class="flex justify-between items-center border-t py-2 text-sm">
                <?= csrf_field() ?><input type="hidden" name="action" value="del_file"><input type="hidden" name="id" value="<?= (int)$f['id'] ?>">
                <span><b><?= e($f['name']) ?></b> <span class="text-slate-400">(<?= e($f['cat']) ?>)</span> <a class="text-blue-600 font-bold ml-2" href="?edit=file:<?= (int)$f['id'] ?>">Sunting</a></span>
                <button class="text-red-600 font-bold" onclick="return confirm('Padam?')">Padam</button>
            </form>
        <?php endforeach; ?>
    </section>

    <section class="card">
        <h2 class="font-extrabold mb-4">Merit-Demerit SisKA</h2>
        <form method="post" class="grid md:grid-cols-4 gap-3 mb-6">
            <?= csrf_field() ?><input type="hidden" name="action" value="add_siska">
            <input class="input" name="kod" placeholder="Kod" required maxlength="20">
            <input class="input" name="jenis" placeholder="Kesalahan" required maxlength="190">
            <input class="input" type="number" name="markah" placeholder="Markah" required min="0">
            <button class="btn">Tambah</button>
        </form>
        <?php foreach ($siska as $s): ?>
            <form method="post" class="flex justify-between items-center border-t py-2 text-sm">
                <?= csrf_field() ?><input type="hidden" name="action" value="del_siska"><input type="hidden" name="id" value="<?= (int)$s['id'] ?>">
                <span><b><?= e($s['kod']) ?></b> <?= e($s['jenis']) ?> (-<?= (int)$s['markah'] ?>) <a class="text-blue-600 font-bold ml-2" href="?edit=siska:<?= (int)$s['id'] ?>">Sunting</a></span>
                <button class="text-red-600 font-bold" onclick="return confirm('Padam?')">Padam</button>
            </form>
        <?php endforeach; ?>
    </section>

    <section class="card mt-8">
        <h2 class="font-extrabold mb-4">Jadual Harian (Rutin)</h2>
        <form method="post" class="grid md:grid-cols-4 gap-3 mb-6">
            <?= csrf_field() ?><input type="hidden" name="action" value="add_routine">
            <input class="input" type="time" name="waktu" required>
            <input class="input" name="aktiviti" placeholder="Aktiviti" required maxlength="190">
            <label class="flex items-center gap-2 text-sm font-bold"><input type="checkbox" name="wajib"> Wajib</label>
            <button class="btn">Tambah</button>
        </form>
        <?php foreach ($routines as $r): ?>
            <form method="post" class="flex justify-between items-center border-t py-2 text-sm">
                <?= csrf_field() ?><input type="hidden" name="action" value="del_routine"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                <span><b><?= e(substr($r['waktu'], 0, 5)) ?></b> <?= e($r['aktiviti']) ?><?= $r['wajib'] ? ' (wajib)' : '' ?> <a class="text-blue-600 font-bold ml-2" href="?edit=routine:<?= (int)$r['id'] ?>">Sunting</a></span>
                <button class="text-red-600 font-bold" onclick="return confirm('Padam?')">Padam</button>
            </form>
        <?php endforeach; ?>
    </section>

    <section class="card mt-8">
        <h2 class="font-extrabold mb-4">SOP (Kecemasan / ProKEM / HR)</h2>
        <form method="post" class="grid md:grid-cols-2 gap-3 mb-6">
            <?= csrf_field() ?><input type="hidden" name="action" value="add_sop">
            <select class="input" name="grp"><option value="kecemasan">Kecemasan</option><option value="prokem">ProKEM</option><option value="hr">HR</option></select>
            <input class="input" name="title" placeholder="Tajuk" required maxlength="190">
            <input class="input" name="value" placeholder="Nilai (cth 0°C - 4°C, untuk ProKEM)" maxlength="60">
            <input class="input" name="body" placeholder="Huraian">
            <button class="btn md:col-span-2">Tambah</button>
        </form>
        <?php foreach ($sops as $s): ?>
            <form method="post" class="flex justify-between items-center border-t py-2 text-sm">
                <?= csrf_field() ?><input type="hidden" name="action" value="del_sop"><input type="hidden" name="id" value="<?= (int)$s['id'] ?>">
                <span><span class="text-slate-400">[<?= e($s['grp']) ?>]</span> <b><?= e($s['title']) ?></b> <a class="text-blue-600 font-bold ml-2" href="?edit=sop:<?= (int)$s['id'] ?>">Sunting</a></span>
                <button class="text-red-600 font-bold" onclick="return confirm('Padam?')">Padam</button>
            </form>
        <?php endforeach; ?>
    </section>
<?php endif; ?>
</div></body></html>
