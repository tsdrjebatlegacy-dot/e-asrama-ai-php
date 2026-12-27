<?php
/** Kalkulator SKPA: skor = 80% SKPA + 20% GPA (ditukar kepada peratus). */
$type = ($_POST['type'] ?? 'menengah') === 'rendah' ? 'rendah' : 'menengah';
$skpa = $_POST['skpa'] ?? '';
$gpa  = $_POST['gpa'] ?? '';
$result = null;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_check($_POST['csrf'] ?? null)) {
        $error = 'Sesi tidak sah. Muat semula halaman.';
    } elseif (!is_numeric($skpa) || !is_numeric($gpa) || $skpa < 0 || $skpa > 100 || $gpa < 0) {
        $error = 'Sila masukkan skor SKPA (0-100) dan GPA yang sah.';
    } else {
        $s = (float)$skpa; $g = (float)$gpa;
        $gpaPerc = $type === 'rendah' ? (1 - ($g - 1) / 4) * 100 : (1 - ($g / 9)) * 100;
        $gpaPerc = max(0, min(100, $gpaPerc));
        $result = 0.8 * $s + 0.2 * $gpaPerc;
        $band = $result >= ($type === 'menengah' ? 80 : 75) ? 'BAND 1' : 'BAND 2+';
    }
}
?>
<div class="grid lg:grid-cols-3 gap-6">
    <div class="card lg:col-span-2">
        <h2 class="text-2xl font-extrabold mb-6"><i class="fas fa-calculator text-blue-600 mr-2"></i>Kalkulator Skor Komposit SKPA</h2>
        <?php if ($error): ?><p class="mb-4 p-3 rounded-xl bg-red-50 text-red-700 text-sm font-bold"><?= e($error) ?></p><?php endif; ?>
        <div class="grid md:grid-cols-2 gap-8">
            <form method="post" class="space-y-5">
                <?= csrf_field() ?>
                <div><label class="label">Peringkat Sekolah</label>
                    <select name="type" class="input">
                        <option value="menengah" <?= $type === 'menengah' ? 'selected' : '' ?>>Sekolah Menengah (SPM)</option>
                        <option value="rendah" <?= $type === 'rendah' ? 'selected' : '' ?>>Sekolah Rendah (UPSR/Rendah)</option>
                    </select></div>
                <div><label class="label">Skor Audit SKPA (80%)</label>
                    <input class="input" type="number" step="0.01" min="0" max="100" name="skpa" value="<?= e($skpa) ?>" placeholder="0 - 100" required></div>
                <div><label class="label">GPA Sekolah (20%)</label>
                    <input class="input" type="number" step="0.01" min="0" name="gpa" value="<?= e($gpa) ?>" placeholder="Cth: 2.50" required></div>
                <button class="btn w-full" type="submit">Jana Keputusan</button>
            </form>
            <div class="bg-blue-50 rounded-3xl p-8 flex flex-col items-center justify-center border border-blue-100 text-center">
                <?php if ($result !== null): ?>
                    <p class="label text-blue-400">Skor Komposit Akhir</p>
                    <div class="text-6xl font-black text-blue-600 mb-4"><?= number_format($result, 2) ?>%</div>
                    <span class="px-5 py-2 rounded-full font-black bg-white border border-blue-200 text-xs text-blue-900"><?= e($band) ?></span>
                <?php else: ?>
                    <i class="fas fa-file-invoice text-blue-200 text-6xl mb-4"></i>
                    <p class="text-blue-900 font-bold text-sm">Masukkan data audit asrama untuk melihat band.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <div class="bg-indigo-900 text-white rounded-3xl p-8 text-sm space-y-4">
        <h3 class="font-bold uppercase text-xs tracking-widest text-indigo-300">Nota Audit SKPA 2015</h3>
        <p>Asrama dinilai berdasarkan dimensi utama SKPA bagi memastikan standard kualiti KPM dipatuhi.</p>
        <div class="bg-white/10 p-4 rounded-2xl"><b class="text-blue-300">Sekolah Menengah:</b><br>Skor komposit &ge; 80 = BAND 1</div>
        <div class="bg-white/10 p-4 rounded-2xl"><b class="text-emerald-300">Sekolah Rendah:</b><br>Skor komposit &ge; 75 = BAND 1</div>
    </div>
</div>
