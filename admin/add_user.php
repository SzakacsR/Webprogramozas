<?php
require_once __DIR__ . '/../includes/functions.php';
requireRole(['admin']);
$pageTitle='Új felhasználó';
require_once __DIR__ . '/../includes/User.php';
require_once __DIR__ . '/../includes/Teacher.php';
$err='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $name=trim($_POST['name']??'');
  $email=strtolower(trim($_POST['email']??''));
  $pass=$_POST['password']??'';
  $role=$_POST['role']??'teacher';
  $u=new User();
  $res=$u->register($name,$email,$pass,'',$role);
  if($res['success']){
    // auto activate admin-created accounts
    require_once __DIR__ . '/../includes/Database.php';
    $db=Database::getInstance()->getConnection();
    $db->prepare("UPDATE users SET is_active=1, activation_token=NULL WHERE id=?")->execute([$res['user_id']]);
    if($role==='teacher'){
      $t=new Teacher();
      $t->upsertProfile($res['user_id'], $_POST['subject']??'', (int)($_POST['years']??0), $_POST['bio']??'', (float)($_POST['hourly']??0));
    }
    flash('success','Létrehozva és aktiválva.');
    header('Location: ' . url('/admin/index.php')); exit;
  } else { $err=$res['message']; }
}
require __DIR__ . '/../includes/header.php';
?>
<h3>Új felhasználó / tanár hozzáadása</h3>
<?php if($err): ?><div class="alert alert-danger"><?= e($err) ?></div><?php endif; ?>
<div class="card shadow-sm"><div class="card-body col-md-6">
<form method="post">
<label>Név</label><input name="name" class="form-control mb-2" required>
<label>Email</label><input name="email" type="email" class="form-control mb-2" required>
<label>Jelszó</label><input name="password" class="form-control mb-2" required>
<label>Role</label>
<select name="role" class="form-select mb-3"><option value="teacher">teacher</option><option value="student">student</option><option value="admin">admin</option></select>
<hr><h6>Tanár adatok (opcionális)</h6>
<label>Szakterület</label><input name="subject" class="form-control mb-2">
<label>Évek</label><input name="years" type="number" class="form-control mb-2" value="1">
<label>Óradíj</label><input name="hourly" type="number" step="0.01" class="form-control mb-2">
<label>Bemutatkozás</label><textarea name="bio" class="form-control mb-3"></textarea>
<button class="btn btn-success">Létrehozás</button>
</form>
</div></div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
