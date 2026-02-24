<?php
session_start();
if(isset($_POST['login'])) {
    $user = $_POST['user'];
    $pass = $_POST['pass'];

    // Username sy Password azonao ovana eto
    if($user == "TAY" && $pass == "PIPI") {
        $_SESSION['admin_logged_in'] = true;
        header("Location: admin.php");
        exit();
    } else {
        $error = "Diso ny solon'anarana na ny tenimiafina!";
    }
}
?>

<!DOCTYPE html>
<html lang="mg">
<head>
    <meta charset="UTF-8">
    <title>Login Admin | Web Tech Mada</title>
    <style>
        body { background: #050a18; color: white; font-family: sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .login-box { background: rgba(255,255,255,0.05); padding: 40px; border-radius: 20px; border: 1px solid rgba(255,255,255,0.1); width: 350px; text-align: center; }
        h2 { color: #00d2ff; margin-bottom: 25px; }
        input { width: 100%; padding: 12px; margin-bottom: 15px; background: #1e293b; border: 1px solid #334155; color: white; border-radius: 8px; }
        button { width: 100%; padding: 12px; background: #00d2ff; border: none; border-radius: 8px; font-weight: bold; cursor: pointer; }
        .error { color: #ff4444; font-size: 0.8rem; margin-bottom: 15px; }
    </style>
</head>
<body>
    <div class="login-box">
        <h2>Admin Login</h2>
        <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>
        <form method="POST">
            <input type="text" name="user" placeholder="Username" required>
            <input type="password" name="pass" placeholder="Password" required>
            <button type="submit" name="login">Hiditra</button>
        </form>
    </div>
</body>
</html>