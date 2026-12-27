<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';

/** Senarai halaman (whitelist). nav=true akan dipaparkan dalam menu. */
$pages = [
    'chat'      => ['title' => 'Chat AI',          'label' => 'Chat AI', 'icon' => 'fa-robot',          'nav' => true],
    'fail'      => ['title' => 'Pusat Fail',       'label' => 'Fail',    'icon' => 'fa-folder-open',    'nav' => true],
    'borang'    => ['title' => 'Borang AMal',      'label' => 'Borang',  'icon' => 'fa-file-signature', 'nav' => true],
    'skpa'      => ['title' => 'Kalkulator SKPA',  'label' => 'SKPA',    'icon' => 'fa-chart-pie',      'nav' => true],
    'sajian'    => ['title' => 'Kalkulator Sajian','label' => 'Sajian',  'icon' => 'fa-utensils',       'nav' => true],
    'siska'     => ['title' => 'SisKA Merit-Demerit','label' => 'SisKA', 'icon' => 'fa-user-shield',    'nav' => true],
    'hr'        => ['title' => 'HR & WBB',         'label' => 'HR',      'icon' => 'fa-users-cog',      'nav' => true],
    'prokem'    => ['title' => 'ProKEM',           'label' => 'ProKEM',  'icon' => 'fa-hand-sparkles',  'nav' => true],
    'rutin'     => ['title' => 'Jadual Harian',    'label' => 'Rutin',   'icon' => 'fa-calendar-check', 'nav' => true],
    'kecemasan' => ['title' => 'SOP Kecemasan',    'label' => 'Kecemasan','icon' => 'fa-bullhorn',      'nav' => false],
];

$page = $_GET['page'] ?? 'chat';
if (!is_string($page) || !isset($pages[$page])) {
    $page = 'chat';
}

require __DIR__ . '/includes/header.php';
require __DIR__ . '/pages/' . $page . '.php';
require __DIR__ . '/includes/footer.php';
