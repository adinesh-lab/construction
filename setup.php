<?php
require_once __DIR__.'/inc/db.php';
session_start();

$msg = '';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm'] ?? '';
    
    if(!$name || !$email || !$password || !$confirm){
        $msg = 'All fields required.';
    } elseif($password !== $confirm){
        $msg = 'Passwords do not match.';
    } else {
        try {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare('INSERT INTO users (name,email,password,role) VALUES (?,?,?,?)');
            $stmt->execute([$name, $email, $hash, 'admin']);
            $msg = 'Admin user created! You can now <a href="/construction/auth/login.php">login</a>.';
        } catch(Exception $e){
            $msg = 'Error: ' . $e->getMessage();
        }
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Setup Admin - AK Builders</title>
  <link rel="stylesheet" href="/construction/assets/css/style.css">
</head>
<body>
<div class="auth-wrap">
  <form method="post" class="auth-form" style="width:400px">
    <h2>Setup Admin User</h2>
    <?php if($msg): ?><div class="alert" style="<?php echo strpos($msg,'Error')===0 ? 'background:#ffe7e5;color:#900' : 'background:#eaffef;color:#064'; ?>"><?php echo $msg; ?></div><?php endif; ?>
    <label>Admin Name</label>
    <input type="text" name="name" required>
    <label>Email</label>
    <input type="email" name="email" required>
    <label>Password</label>
    <input type="password" name="password" required>
    <label>Confirm Password</label>
    <input type="password" name="confirm" required>
    <button class="btn" type="submit" style="width:100%">Create Admin</button>
  </form>
</div>
</body>
</html>
