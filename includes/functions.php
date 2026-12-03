<?php
if (session_status() !== PHP_SESSION_ACTIVE) session_start();

function e($value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
function set_flash(string $type, string $message): void {
    $_SESSION['flash'] = ['type'=>$type, 'message'=>$message];
}
function get_flash(): ?array {
    if (empty($_SESSION['flash'])) return null;
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}
function redirect(string $url): void {
    header("Location: $url");
    exit;
}
function tampil_errors(array $errors): void {
    if (!$errors) return;
    echo '<div class="alert alert-danger"><ul class="mb-0">';
    foreach ($errors as $error) echo '<li>' . e($error) . '</li>';
    echo '</ul></div>';
}
function ambil_input_buku(array $src): array {
    return [
        'id_buku'=>strtoupper(trim($src['id_buku'] ?? '')),
        'judul'=>trim($src['judul'] ?? ''),
        'pengarang'=>trim($src['pengarang'] ?? ''),
        'penerbit'=>trim($src['penerbit'] ?? ''),
        'tahun_terbit'=>trim($src['tahun_terbit'] ?? ''),
        'stok'=>trim($src['stok'] ?? '0'),
    ];
}
function validasi_buku(array $b): array {
    $errors=[];
    if (!preg_match('/^B\d{3}$/', $b['id_buku'])) $errors[]='ID buku harus berformat Bxxx, contoh B008.';
    if ($b['judul']==='') $errors[]='Judul wajib diisi.';
    if (mb_strlen($b['judul'])>100) $errors[]='Judul maksimal 100 karakter.';
    if ($b['pengarang']==='') $errors[]='Pengarang wajib diisi.';
    if (mb_strlen($b['pengarang'])>50) $errors[]='Pengarang maksimal 50 karakter.';
    if ($b['penerbit']!=='' && mb_strlen($b['penerbit'])>50) $errors[]='Penerbit maksimal 50 karakter.';
    if ($b['tahun_terbit']!=='' && (!ctype_digit($b['tahun_terbit']) || (int)$b['tahun_terbit']<1900 || (int)$b['tahun_terbit']>2100)) $errors[]='Tahun terbit harus antara 1900 sampai 2100.';
    if (!ctype_digit($b['stok'])) $errors[]='Stok harus bilangan bulat >= 0.';
    return $errors;
}
function param_buku(array $b): array {
    return [
        ':id'=>$b['id_buku'], ':judul'=>$b['judul'], ':pengarang'=>$b['pengarang'],
        ':penerbit'=>$b['penerbit']!=='' ? $b['penerbit'] : null,
        ':tahun'=>$b['tahun_terbit']!=='' ? (int)$b['tahun_terbit'] : null,
        ':stok'=>(int)$b['stok']
    ];
}
