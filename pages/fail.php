<?php
/** Halaman: Pusat Fail (carian melalui GET, query berparameter). */
$q = trim((string)($_GET['q'] ?? ''));
$stmt = db()->prepare('SELECT * FROM files WHERE name LIKE :q OR cat LIKE :q ORDER BY sort_order, id');
$stmt->execute([':q' => '%' . addcslashes($q, '%_\\') . '%']);
$files = $stmt->fetchAll();
?>
<div class="card">
    <div class="flex flex-col md:flex-row md:items-center justify-between mb-8 gap-4">
        <div>
            <h2 class="text-2xl font-extrabold">Pusat Fail &amp; Dokumen SOP</h2>
            <p class="text-sm text-slate-500">Arkib rujukan rasmi pengurusan asrama harian KPM</p>
        </div>
        <form method="get" class="w-full md:w-96">
            <input type="hidden" name="page" value="fail">
            <input class="input" type="search" name="q" value="<?= e($q) ?>" placeholder="Cari nama dokumen atau kategori...">
        </form>
    </div>
    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php foreach ($files as $f): $url = safe_url($f['url']); ?>
            <div class="p-6 border border-slate-100 rounded-3xl hover:shadow-lg hover:border-blue-200 transition">
                <div class="flex items-center space-x-4 mb-4">
                    <div class="w-14 h-14 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center text-xl"><i class="fas <?= e($f['icon']) ?>"></i></div>
                    <div>
                        <p class="text-[10px] font-black text-blue-400 uppercase tracking-widest"><?= e($f['cat']) ?></p>
                        <h4 class="font-extrabold"><?= e($f['name']) ?></h4>
                    </div>
                </div>
                <p class="text-xs text-slate-500 mb-5"><?= e($f['description']) ?></p>
                <div class="flex gap-2">
                    <a class="btn btn-outline flex-1 text-center" href="index.php?page=chat&amp;q=<?= urlencode('Berikan ringkasan untuk ' . $f['name']) ?>">Tanya AI</a>
                    <?php if ($url): ?><a class="btn" target="_blank" rel="noopener noreferrer" href="<?= e($url) ?>"><i class="fas fa-download"></i></a><?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    <?php if (!$files): ?><p class="py-20 text-center text-slate-400 font-bold">Tiada dokumen ditemui.</p><?php endif; ?>
</div>
