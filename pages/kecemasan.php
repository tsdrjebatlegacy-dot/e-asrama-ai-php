<?php
$rows = db()->query("SELECT * FROM sops WHERE grp='kecemasan' ORDER BY sort_order, id")->fetchAll();
?>
<div class="bg-red-600 rounded-3xl p-8 text-white">
    <h2 class="text-3xl font-black mb-8"><i class="fas fa-bullhorn mr-3"></i>SOP KECEMASAN ASRAMA</h2>
    <div class="grid md:grid-cols-2 gap-6">
        <?php foreach ($rows as $r): ?>
            <div class="bg-white/10 p-6 rounded-3xl border border-white/20">
                <h3 class="text-xl font-bold mb-3"><i class="fas <?= e($r['icon']) ?> mr-3"></i><?= e($r['title']) ?></h3>
                <p class="text-sm leading-relaxed opacity-90"><?= e($r['body']) ?></p>
            </div>
        <?php endforeach; ?>
    </div>
</div>
