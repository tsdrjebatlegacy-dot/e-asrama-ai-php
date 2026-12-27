<?php
/**
 * SALIN fail ini kepada config.php dan isi maklumat anda.
 * config.php TIDAK boleh dimuat naik ke GitHub (sudah dalam .gitignore).
 */
return [
    // Maklumat MySQL daripada cPanel > MySQL Databases
    'db_host' => 'localhost',
    'db_name' => 'cpuser_easrama',
    'db_user' => 'cpuser_easrama',
    'db_pass' => 'KATA_LALUAN_DB',

    // Kunci API Gemini (https://aistudio.google.com/apikey). Kosongkan jika tidak mahu Chat AI.
    'gemini_api_key' => '',
    'gemini_model'   => 'gemini-2.5-flash',

    // Log masuk panel admin (/admin). Jana hash dengan:  php -r "echo password_hash('katalaluan', PASSWORD_DEFAULT);"
    'admin_user'     => 'admin',
    'admin_pass_hash' => '',

    // Had soalan Chat AI setiap pengguna setiap 10 minit
    'chat_rate_limit' => 20,

    'app_name' => 'e-Asrama AI',
];
