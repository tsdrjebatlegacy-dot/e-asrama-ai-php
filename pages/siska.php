<?php
$q = trim((string)($_GET['q'] ?? ''));
$stmt = db()->prepare('SELECT * FROM siska_records WHERE jenis LIKE :q OR kod LIKE :q ORDER BY kod');
$stmt->execute([':q' => '%' . addcslashes($q, '%_\\') . '%']);
$rows = $stmt->fetchAll();
?>
<div class="card">
    <div class="grid lg:grid-cols-4 gap-8">
        <div class="space-y-5">
            <div class="bg-blue-900 text-white p-6 rounded-3xl">
                <h3 class="text-[10px] uppercase tracking-widest opacity-60 mb-2">Nisbah In Loco Parentis</h3>
                <div class="text-3xl font-black">1 Guru : 15 Murid</div>
                <p class="text-xs mt-3 opacity-80">Memastikan setiap murid asrama mendapat asuhan keluarga yang akrab dan peduli.</p>
            </div>
            <div class="bg-blue-50 p-6 rounded-3xl border border-blue-100">
                <h4 class="label text-blue-900">Teras Utama SisKA</h4>
                <ul class="space-y-2 font-bold text-blue-900 text-sm">
                    <li><i class="fas fa-heart mr-2"></i>Kasih Sayang</li>
                    <li><i class="fas fa-eye mr-2"></i>Kepedulian</li>
                    <li><i class="fas fa-handshake mr-2"></i>Kekitaan</li>
                </ul>
            </div>
        </div>
        <div class="lg:col-span-3">
            <div class="flex flex-col md:flex-row justify-between gap-4 mb-6">
                <div>
                    <h2 class="text-2xl font-extrabold">Merit-Demerit (SSDM)</h2>
                    <p class="text-slate-500 text-sm">Pengurusan disiplin asrama</p>
                </div>
                <form method="get" class="w-full md:w-72">
                    <input type="hidden" name="page" value="siska">
                    <input class="input" type="search" name="q" value="<?= e($q) ?>" placeholder="Cari kod atau kesalahan...">
                </form>
            </div>
            <div class="overflow-x-auto rounded-2xl border">
                <table class="w-full text-left">
                    <thead class="bg-slate-100 text-slate-500 uppercase text-[10px] tracking-widest">
                        <tr><th class="p-4">Kod</th><th class="p-4">Kesalahan</th><th class="p-4 text-center">Markah Penalti</th></tr>
                    </thead>
                    <tbody class="bg-white">
                        <?php foreach ($rows as $r): ?>
                            <tr class="border-t hover:bg-slate-50">
                                <td class="p-4 font-black text-blue-600"><?= e($r['kod']) ?></td>
                                <td class="p-4 font-bold text-sm"><?= e($r['jenis']) ?></td>
                                <td class="p-4 text-center"><span class="px-3 py-1 rounded-lg bg-red-50 text-red-600 font-black text-xs">-<?= (int)$r['markah'] ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (!$rows): ?><tr><td colspan="3" class="p-12 text-center text-slate-400 font-bold">Tiada padanan ditemui.</td></tr><?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
