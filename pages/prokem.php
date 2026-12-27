<?php
$rows = db()->query("SELECT * FROM sops WHERE grp='prokem' ORDER BY sort_order, id")->fetchAll();
?>
<div class="card">
    <h2 class="text-2xl font-extrabold mb-6"><i class="fas fa-shield-virus text-blue-600 mr-2"></i>ProKEM 2022: Piawaian Keselamatan</h2>
    <div class="grid md:grid-cols-2 gap-6">
        <?php foreach ($rows as $r): ?>
            <div class="p-6 bg-blue-50 border border-blue-100 rounded-3xl flex items-center justify-between">
                <div>
                    <p class="label text-blue-600"><?= e($r['title']) ?></p>
                    <p class="text-3xl font-black text-blue-900"><?= e($r['value']) ?></p>
                </div>
                <i class="fas <?= e($r['icon']) ?> text-5xl text-blue-100"></i>
            </div>
        <?php endforeach; ?>
    </div>
</div>
