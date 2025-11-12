<?php
session_start();
include('./loginconfig.php');

if (isset($_SESSION['login_error'])) {
    $msg = $_SESSION['login_error'];
    echo "<script>alert('$msg');</script>";
    unset($_SESSION['login_error']);
}
if (isset($_SESSION['register_error'])) {
    $msg = $_SESSION['register_error'];
    echo "<script>alert('$msg');</script>";
    unset($_SESSION['register_error']);
}
if (isset($_SESSION['register_success'])) {
    $msg = $_SESSION['register_success'];
    echo "<script>alert('$msg');</script>";
    unset($_SESSION['register_success']);
}

if (isset($_POST['register'])) {
    $name = $_POST['username'];
    $email = $_POST['email'];
    $password = password_hash($_POST['pass'], PASSWORD_DEFAULT);
    $role = $_POST['role'];

    $check = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $check->execute([$email]);

    if ($check->rowCount() > 0) {
        $_SESSION['register_error'] = "Email already exists!";
        $_SESSION['active_form'] = "register";
    } else {
        $insert = $conn->prepare("INSERT INTO users(name, email, password, role) VALUES (?, ?, ?, ?)");
        $insert->execute([$name, $email, $password, $role]);

        $_SESSION['register_success'] = "User registered successfully!";
        $_SESSION['active_form'] = "login";
    }

    header("Location: login_register.php");
    exit();
}

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $login = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $login->execute([$email]);
    $user = $login->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['username'] = $user['name'];
        header("Location: index.php");
        exit();
    } else {
        $_SESSION['login_error'] = "Invalid email or password!";
        $_SESSION['active_form'] = "login";
        header("Location: login_register.php");
        exit();
    }
}

$activeform = $_SESSION['active_form'] ?? 'login';

function isactiveform($forname, $activeform)
{
    return $forname === $activeform ? 'active' : '';
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login & Register</title>
    <link rel="stylesheet" href="login_register.css">
</head>
<body>

<main>

<div class="form-box <?= isactiveform('register', $activeform); ?>" id="register-form">
    <h2>Register</h2>
    <form method="POST">
        <input type="text" name="username" placeholder="Full Name" required><br>
        <input type="email" name="email" placeholder="Email" required><br>
        <input type="password" name="pass" placeholder="Password" required><br>

        <select name="role">
            <option value="User">User</option>
        </select><br>

        <p>Already have an account? <a href="#" onclick="showform('login-form')">Login</a></p>
        <button name="register">Sign Up</button>
    </form>
</div>

<div class="form-box <?= isactiveform('login', $activeform); ?>" id="login-form">
    <h2>Login</h2>
    <form method="POST">
        <input type="email" name="email" placeholder="Email" required><br>
        <input type="password" name="password" placeholder="Password" required><br>

        <p>Don't have an account? <a href="#" onclick="showform('register-form')">Register</a></p>
        <button name="login">Sign In</button>
    </form>
</div>

</main>

<script>
function showform(formId) {
    fetch("set_active_form.php?form=" + formId);

    document.querySelectorAll(".form-box").forEach(form => {
        form.classList.remove("active");
    });

    document.getElementById(formId).classList.add("active");
}
</script>

</body>
</html>
