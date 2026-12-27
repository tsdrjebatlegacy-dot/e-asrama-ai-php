<?php
$f = db()->query("SELECT url FROM files WHERE cat='Borang' AND url IS NOT NULL ORDER BY id LIMIT 1")->fetch();
$url = safe_url($f['url'] ?? '');
?>
<div class="card">
    <h2 class="text-3xl font-black mb-4"><i class="fas fa-file-pdf text-red-600 mr-3"></i>Permohonan Program Asrama</h2>
    <p class="text-slate-600 mb-8">Program Asrama Malaysia (AMal) membuka peluang kepada murid Tingkatan 1 yang layak merasai pengalaman pendidikan integrasi nasional di asrama perintis KPM.</p>
    <div class="grid md:grid-cols-2 gap-6 mb-8">
        <div class="bg-slate-50 p-6 rounded-3xl border">
            <h4 class="label text-blue-600">Syarat Kelayakan</h4>
            <ul class="text-sm space-y-2 text-slate-600 list-disc pl-5">
                <li>Warganegara Malaysia (Tingkatan 1).</li>
                <li>Pendapatan keluarga rendah/sederhana.</li>
                <li>Aktif kokurikulum &amp; sukan.</li>
                <li>Pencalonan oleh Guru Besar/Pentadbir.</li>
            </ul>
        </div>
        <div class="bg-slate-50 p-6 rounded-3xl border">
            <h4 class="label text-emerald-600">Dokumen Lampiran</h4>
            <ul class="text-sm space-y-2 text-slate-600 list-disc pl-5">
                <li>Salinan Sijil Lahir Murid.</li>
                <li>Keputusan Pentaksiran Bilik Darjah (PBD).</li>
                <li>Sijil aktiviti &amp; pencapaian.</li>
                <li>Slip gaji / pengesahan pendapatan ibu bapa.</li>
            </ul>
        </div>
    </div>
    <div class="flex flex-col sm:flex-row gap-4">
        <?php if ($url): ?><a class="btn" target="_blank" rel="noopener noreferrer" href="<?= e($url) ?>"><i class="fas fa-download mr-2"></i>Muat Turun Borang</a><?php endif; ?>
        <a class="btn btn-outline" href="index.php?page=chat&amp;q=<?= urlencode('Bagaimana cara memohon Program Asrama Malaysia AMal?') ?>">Tanya AI Mengenai Borang</a>
    </div>
</div>
