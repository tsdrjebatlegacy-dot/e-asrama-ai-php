<?php
/** @var string $page */
/** @var array $pages */
?><!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pages[$page]['title']) ?> - <?= e(cfg('app_name', 'e-Asrama AI')) ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body class="bg-slate-50 text-slate-800">
<header class="bg-white border-b sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 flex justify-between h-20 items-center">
        <a href="index.php" class="flex items-center space-x-4">
            <span class="bg-blue-900 p-3 rounded-2xl"><i class="fas fa-hotel text-white text-xl"></i></span>
            <span>
                <span class="block text-xl font-extrabold text-blue-950">e-Asrama <span class="text-blue-600">AI</span></span>
                <span class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest">Sistem Penasihat Pintar Asrama</span>
            </span>
        </a>
        <a href="index.php?page=kecemasan" class="bg-red-50 hover:bg-red-600 hover:text-white text-red-600 p-3 rounded-2xl border border-red-100" title="SOP Kecemasan">
            <i class="fas fa-briefcase-medical text-xl"></i>
        </a>
    </div>
</header>
<main class="max-w-7xl mx-auto w-full px-4 py-8">
    <nav class="grid grid-cols-3 md:grid-cols-5 lg:grid-cols-9 gap-3 mb-10">
        <?php foreach ($pages as $slug => $p): if (empty($p['nav'])) continue; ?>
            <a href="index.php?page=<?= e($slug) ?>"
               class="p-3 rounded-2xl flex flex-col items-center space-y-2 border shadow-sm transition <?= $slug === $page ? 'bg-blue-900 text-white border-blue-900' : 'bg-white text-slate-500 border-slate-100 hover:text-blue-600' ?>">
                <i class="fas <?= e($p['icon']) ?> text-lg"></i>
                <span class="text-[10px] font-black uppercase tracking-widest"><?= e($p['label']) ?></span>
            </a>
        <?php endforeach; ?>
    </nav>
