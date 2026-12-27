<?php
$rows = db()->query('SELECT * FROM routines ORDER BY waktu')->fetchAll();
?>
<div class="card">
    <h2 class="text-2xl font-extrabold mb-6">Jadual Harian Asrama (2018)</h2>
    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-5">
        <?php foreach ($rows as $r): $w = (bool)$r['wajib']; ?>
            <div class="<?= $w ? 'bg-red-50 border-red-100' : 'bg-white' ?> p-6 rounded-3xl border flex items-center space-x-4">
                <div class="<?= $w ? 'bg-red-600 text-white' : 'bg-blue-50 text-blue-600' ?> w-12 h-12 rounded-2xl flex items-center justify-center text-xl shrink-0"><i class="fas <?= e($r['icon']) ?>"></i></div>
                <div>
                    <p class="label !mb-0 <?= $w ? 'text-red-400' : '' ?>"><?= e(date('h:i A', strtotime($r['waktu']))) ?></p>
                    <p class="font-extrabold text-sm"><?= e($r['aktiviti']) ?></p>
                    <?php if ($w): ?><span class="text-[9px] font-black uppercase text-red-600">Aktiviti Wajib</span><?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
