<?php require_once __DIR__.'/../inc/auth.php';
require_once __DIR__.'/../inc/db.php';
$err = '';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    if(login($email, $password)){
        // redirect based on role
        $role = $_SESSION['user']['role'];
        if($role === 'admin') header('Location: /construction/admin/dashboard.php');
        elseif($role === 'builder') header('Location: /construction/builder/dashboard.php');
        elseif($role === 'contractor') header('Location: /construction/contractor/dashboard.php');
        else header('Location: /construction');
        exit;
    } else {
        $err = 'Invalid credentials';
    }
}
?>

<!doctype html>
<html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Login - AK Builders</title>
<link rel="stylesheet" href="/construction/assets/css/style.css"></head><body>
<div class="auth-wrap">
  <form method="post" class="auth-form">
    <h2>Login</h2>
    <?php if($err): ?><div class="alert error"><?php echo esc($err); ?></div><?php endif; ?>
    <label>Email</label><input type="email" name="email" required>
    <label>Password</label><input type="password" name="password" required>
    <button class="btn" type="submit">Login</button>
  </form>
</div>
</body></html>
