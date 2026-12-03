<?php
require __DIR__.'/../config/config.php'; require __DIR__.'/../includes/functions.php';
if($_SERVER['REQUEST_METHOD']!=='POST')redirect('index.php');
$id=trim($_POST['id']??'');
try{$stmt=$pdo->prepare("DELETE FROM buku WHERE id_buku=?");$stmt->execute([$id]);set_flash($stmt->rowCount()?'success':'warning',$stmt->rowCount()?'Buku berhasil dihapus.':'Data buku tidak ditemukan.');}
catch(PDOException $e){if((int)($e->errorInfo[1]??0)===1451)set_flash('danger','Buku tidak dapat dihapus karena sudah memiliki riwayat peminjaman.');else throw $e;}
redirect('index.php');
