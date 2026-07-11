<?php
require_once __DIR__ . '/../includes/functions.php';
requireRole(['admin']);
require_once __DIR__ . '/../includes/Database.php';
require_once __DIR__ . '/../includes/User.php';
$db = Database::getInstance()->getConnection();
$id = (int)($_GET['id'] ?? 0);
$stmt=$db->prepare("SELECT * FROM users WHERE id=?");
$stmt->execute([$id]);
$user=$stmt->fetch();
if(!$user){ die('Nincs ilyen user'); }
if($_SERVER['REQUEST_METHOD']==='POST'){
  $name=trim($_POST['name']??'');
  $email=trim(strtolower($_POST['email']??''));
  $role=$_POST['role']??'student';
  $phone=trim($_POST['phone']??'');
  $is_active = isset($_POST['is_active'])?1:0;
  $is_blocked = isset($_POST['is_blocked'])?1:0;
  $negative_points=(int)($_POST['negative_points']??0);
  $db->prepare("UPDATE users SET name=?, email=?, role=?, phone=?, is_active=?, is_blocked=?, negative_points=? WHERE id=?")
    ->execute([$name,$email,$role,$phone,$is_active,$is_blocked,$negative_points,$id]);
  if(!empty($_POST['new_password'])){
    $u = new User();
    $u->changePassword($id, $_POST['new_password']);
  }
  flash('success','Mentve');
  header('Location: ' . url('/admin/index.php'));
  exit;
}
$pageTitle='Felhasználó szerkesztése';
require __DIR__ . '/../includes/header.php';
?>
<h3>Felhasználó szerkesztése #<?= $user['id'] ?></h3>
<div class="card shadow-sm"><div class="card-body col-md-6">
<form method="post">
<label>Név</label><input name="name" class="form-control mb-2" value="<?= e($user['name']) ?>">
<label>Email</label><input name="email" type="email" class="form-control mb-2" value="<?= e($user['email']) ?>">
<label>Telefon</label><input name="phone" class="form-control mb-2" value="<?= e($user['phone']) ?>">
<label>Role</label>
<select name="role" class="form-select mb-2">
 <?php foreach(['student','teacher','admin'] as $r): ?>
 <option <?= $user['role']===$r?'selected':'' ?>><?= $r ?></option>
 <?php endforeach; ?>
</select>
<div class="form-check"><input type="checkbox" name="is_active" class="form-check-input" id="a1" <?= $user['is_active']?'checked':'' ?>><label class="form-check-label" for="a1">Aktív</label></div>
<div class="form-check"><input type="checkbox" name="is_blocked" class="form-check-input" id="a2" <?= $user['is_blocked']?'checked':'' ?>><label class="form-check-label" for="a2">Blokkolt</label></div>
<label class="mt-2">Negatív pontok</label>
<input type="number" name="negative_points" class="form-control mb-2" value="<?= (int)$user['negative_points'] ?>">
<label>Új jelszó (opcionális)</label>
<input type="text" name="new_password" class="form-control mb-3" placeholder="hagy üresen ha nem változik">
<button class="btn btn-primary">Mentés</button>
</form>
</div></div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
