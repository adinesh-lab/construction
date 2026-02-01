<?php
require_once __DIR__.'/db.php';
session_start();

function login($email, $password){
    global $pdo;
    $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
    $stmt->execute([$email]);
    $u = $stmt->fetch();
    if($u && password_verify($password, $u['password'])){
        // store minimal session
        $_SESSION['user'] = ['id'=>$u['id'],'name'=>$u['name'],'role'=>$u['role'],'email'=>$u['email']];
        return true;
    }
    return false;
}

function require_login(){
    if(empty($_SESSION['user'])){
        header('Location: /construction/auth/login.php');
        exit;
    }
}

function require_role($role){
    require_login();
    if($_SESSION['user']['role'] !== $role){
        http_response_code(403);
        echo 'Forbidden';
        exit;
    }
}

function current_user(){ return $_SESSION['user'] ?? null; }

?>
