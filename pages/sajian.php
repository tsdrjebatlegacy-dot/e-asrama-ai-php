<?php
/** Kalkulator bahan mentah: (bilangan murid / 50) x kg per 50 porsi. */
$items = db()->query('SELECT * FROM food_items ORDER BY id')->fetchAll();
$selected = (int)($_POST['item'] ?? ($items[0]['id'] ?? 0));
$count = (int)($_POST['count'] ?? 0);
$result = null;
$chosen = null;
foreach ($items as $it) {
    if ((int)$it['id'] === $selected) { $chosen = $it; }
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $chosen && csrf_check($_POST['csrf'] ?? null) && $count > 0 && $count <= 100000) {
    $result = round($count / 50 * (float)$chosen['kg_per_50'], 1);
}
?>
<div class="card">
    <h2 class="text-2xl font-extrabold mb-1"><i class="fas fa-weight-hanging text-emerald-600 mr-2"></i>Kalkulator Bahan Mentah</h2>
    <p class="text-slate-500 text-sm mb-8">Anggaran berdasarkan Resepi Standard KPM 2018 (nisbah 50 porsi)</p>
    <div class="grid lg:grid-cols-2 gap-10">
        <form method="post" class="space-y-5">
            <?= csrf_field() ?>
            <div><label class="label">Bilangan Murid Makan</label>
                <input class="input !text-2xl" type="number" min="1" max="100000" name="count" value="<?= $count ?: '' ?>" placeholder="Contoh: 150" required></div>
            <div class="grid grid-cols-2 gap-3">
                <?php foreach ($items as $it): ?>
                    <label class="cursor-pointer">
                        <input class="peer sr-only" type="radio" name="item" value="<?= (int)$it['id'] ?>" <?= (int)$it['id'] === $selected ? 'checked' : '' ?>>
                        <span class="block p-4 text-center rounded-2xl border bg-white peer-checked:bg-emerald-600 peer-checked:text-white">
                            <i class="fas <?= e($it['icon']) ?> text-xl mb-1"></i>
                            <span class="block text-xs font-black uppercase"><?= e($it['label']) ?></span>
                            <span class="block text-[10px] opacity-70">(<?= e($it['kg_per_50']) ?>kg / 50 porsi)</span>
                        </span>
                    </label>
                <?php endforeach; ?>
            </div>
            <button class="btn btn-green w-full" type="submit">Kira Pesanan (KG)</button>
        </form>
        <div class="bg-emerald-50 rounded-3xl p-10 flex flex-col items-center justify-center border border-emerald-100 text-center">
            <p class="label text-emerald-800">Anggaran Berat Diperlukan</p>
            <div class="text-7xl font-black text-emerald-600"><?= $result !== null ? number_format($result, 1) : '0.0' ?> <span class="text-2xl">KG</span></div>
            <?php if ($result !== null): ?><p class="mt-4 text-emerald-700 font-bold text-sm">Untuk <?= $count ?> murid (<?= e($chosen['label']) ?>)</p><?php endif; ?>
        </div>
    </div>
</div>
