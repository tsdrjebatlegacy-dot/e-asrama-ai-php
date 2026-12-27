<?php
$slots = db()->query('SELECT * FROM wbb_slots ORDER BY id')->fetchAll();
$roles = db()->query("SELECT * FROM sops WHERE grp='hr' ORDER BY sort_order, id")->fetchAll();
?>
<div class="card">
    <h2 class="text-2xl font-extrabold mb-6"><i class="fas fa-clock text-red-600 mr-2"></i>Waktu Bekerja Berperingkat (WBB)</h2>
    <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <?php foreach ($slots as $s): ?>
            <div class="p-6 bg-red-50 rounded-3xl border border-red-100 text-center">
                <div class="label text-red-400"><?= e($s['kod']) ?></div>
                <div class="text-xl font-black text-red-900 font-mono"><?= e($s['waktu']) ?></div>
            </div>
        <?php endforeach; ?>
    </div>
    <div class="grid md:grid-cols-2 gap-6">
        <?php foreach ($roles as $r): ?>
            <div class="p-6 bg-slate-50 rounded-3xl border">
                <h3 class="font-bold mb-3"><i class="fas <?= e($r['icon']) ?> mr-2 text-blue-600"></i><?= e($r['title']) ?></h3>
                <p class="text-sm text-slate-500 italic"><?= e($r['body']) ?></p>
            </div>
        <?php endforeach; ?>
    </div>
</div>
