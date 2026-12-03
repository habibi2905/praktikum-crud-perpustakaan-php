<?php
require __DIR__.'/../config/config.php'; require __DIR__.'/../includes/functions.php';
$q=trim($_GET['q']??'');
if($q!==''){
 $stmt=$pdo->prepare("SELECT * FROM buku WHERE judul LIKE :q1 OR pengarang LIKE :q2 ORDER BY id_buku");
 $stmt->execute([':q1'=>"%$q%",':q2'=>"%$q%"]);
}else{$stmt=$pdo->query("SELECT * FROM buku ORDER BY id_buku");}
$daftar=$stmt->fetchAll();
$total=(int)$pdo->query("SELECT COUNT(*) FROM buku")->fetchColumn();
$title='Data Buku'; require __DIR__.'/../includes/header.php';
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3"><div><h3 class="page-title mb-1">Data Buku</h3><div class="text-muted small">Kelola koleksi buku perpustakaan</div></div><a href="tambah.php" class="btn btn-success">+ Tambah Buku</a></div>
<div class="row g-3 mb-3"><div class="col-md-4"><div class="card stat-card p-3"><div class="text-muted small">Total judul buku</div><div class="fs-3 fw-bold"><?= $total ?></div></div></div></div>
<form method="get" class="mb-3"><div class="input-group"><input name="q" class="form-control" placeholder="Cari judul / pengarang..." value="<?= e($q) ?>"><button class="btn btn-outline-primary">Cari</button><?php if($q!==''): ?><a class="btn btn-outline-secondary" href="index.php">Reset</a><?php endif; ?></div></form>
<div class="card p-3"><div class="table-responsive"><table class="table table-bordered table-striped mb-0"><thead class="table-light"><tr><th>ID</th><th>Judul</th><th>Pengarang</th><th>Penerbit</th><th>Tahun</th><th>Stok</th><th>Aksi</th></tr></thead><tbody>
<?php foreach($daftar as $b): ?><tr><td><?= e($b['id_buku']) ?></td><td class="fw-semibold"><?= e($b['judul']) ?></td><td><?= e($b['pengarang']) ?></td><td><?= e($b['penerbit']??'-') ?></td><td><?= e($b['tahun_terbit']??'-') ?></td><td><span class="badge bg-<?= (int)$b['stok']>0?'success':'secondary' ?>"><?= e($b['stok']) ?></span></td><td class="text-nowrap"><a href="edit.php?id=<?= urlencode($b['id_buku']) ?>" class="btn btn-sm btn-warning">Edit</a> <form action="hapus.php" method="post" class="d-inline" onsubmit="return confirm('Hapus buku ini?')"><input type="hidden" name="id" value="<?= e($b['id_buku']) ?>"><button class="btn btn-sm btn-danger">Hapus</button></form></td></tr><?php endforeach; ?>
<?php if(!$daftar): ?><tr><td colspan="7" class="text-center text-muted py-4">Data tidak ditemukan</td></tr><?php endif; ?>
</tbody></table></div></div>
<?php require __DIR__.'/../includes/footer.php'; ?>
