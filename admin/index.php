<?php
require_once __DIR__ . '/../includes/functions.php';
requireRole(['admin']);
$pageTitle = 'Admin';
require_once __DIR__ . '/../includes/Database.php';
$db = Database::getInstance()->getConnection();
$users = $db->query("SELECT * FROM users ORDER BY id DESC")->fetchAll();
$blocked = array_filter($users, fn($u)=>$u['is_blocked']);
require __DIR__ . '/../includes/header.php';
?>
<h2>Admin irányítópult</h2>
<div class="row g-3 mb-4">
  <div class="col-md-3"><div class="card text-center shadow-sm"><div class="card-body"><h3><?= count($users) ?></h3><small>Felhasználó</small></div></div></div>
  <div class="col-md-3"><div class="card text-center shadow-sm"><div class="card-body"><h3><?= count(array_filter($users, fn($x)=>$x['role']==='teacher')) ?></h3><small>Tanár</small></div></div></div>
  <div class="col-md-3"><div class="card text-center shadow-sm"><div class="card-body"><h3><?= count($blocked) ?></h3><small>Blokkolt</small></div></div></div>
  <div class="col-md-3"><div class="card text-center shadow-sm"><div class="card-body"><h3><?= $db->query("SELECT COUNT(*) FROM bookings")->fetchColumn() ?></h3><small>Foglalás</small></div></div></div>
</div>

<h4>Blokkolt fiókok</h4>
<div class="card shadow-sm mb-4"><div class="card-body table-responsive">
<table class="table table-sm">
  <tr><th>ID</th><th>Név</th><th>Email</th><th>Pont</th><th>Művelet</th></tr>
  <?php foreach($blocked as $u): ?>
    <tr>
      <td><?= $u['id'] ?></td>
      <td><?= e($u['name']) ?></td>
      <td><?= e($u['email']) ?></td>
      <td><?= (int)$u['negative_points'] ?></td>
      <td><a href="<?= url('/admin/unblock.php') ?>?id=<?= $u['id'] ?>" class="btn btn-sm btn-warning">Feloldás</a></td>
    </tr>
  <?php endforeach; ?>
  <?php if(empty($blocked)): ?><tr><td colspan="5" class="text-muted">Nincs blokkolt fiók.</td></tr><?php endif; ?>
</table>
</div></div>

<h4>Összes felhasználó</h4>
<div class="card shadow-sm"><div class="card-body table-responsive">
<table class="table table-hover table-sm">
<thead><tr><th>ID</th><th>Név</th><th>Email</th><th>Role</th><th>Aktív</th><th>Pont</th><th>Blokk</th><th></th></tr></thead>
<tbody>
<?php foreach($users as $u): ?>
<tr>
  <td><?= $u['id'] ?></td>
  <td><?= e($u['name']) ?></td>
  <td><?= e($u['email']) ?></td>
  <td><?= e($u['role']) ?></td>
  <td><?= $u['is_active']?'igen':'nem' ?></td>
  <td><?= (int)$u['negative_points'] ?></td>
  <td><?= $u['is_blocked']?'IGEN':'-' ?></td>
  <td>
    <a href="<?= url('/admin/edit_user.php') ?>?id=<?= $u['id'] ?>" class="btn btn-sm btn-outline-primary">Szerk.</a>
    <a href="<?= url('/admin/delete_user.php') ?>?id=<?= $u['id'] ?>" onclick="return confirm('Törlöm?')" class="btn btn-sm btn-outline-danger">Töröl</a>
  </td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
<a href="<?= url('/admin/add_user.php') ?>" class="btn btn-success btn-sm">+ Új felhasználó / tanár</a>
<a href="<?= url('/admin/bookings.php') ?>" class="btn btn-info btn-sm">Összes foglalás megtekintése</a>
<a href="<?= url('/admin/generate_slots.php') ?>" class="btn btn-warning btn-sm">Időpontok generálása</a>
</div></div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
