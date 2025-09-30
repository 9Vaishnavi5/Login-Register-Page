<?php
    session_start();   //this step is necessary to start active session

    $errors = ['login' => $_SESSION['login_error'] ?? '',                 //if no errors it will fill with empty string
              'register' => $_SESSION['register_error'] ?? ''
            ];

    $activeForm = $_SESSION['active_form'] ?? 'login';

    session_unset();       //to remove all existing sessions
    // unset($_SESSION['login_error'], $_SESSION['register_error'], $_SESSION['active_form']);


    function showError($error) {        //accepst error and return in p tag
        return !empty($error) ? "<p class='error-message'>$error</p>": '';
    }
    function isActiveForm($formName, $activeForm) {                //accepts two parameters
        return $formName === $activeForm ? 'active' : '';
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="Login.css">
    <title>Login Page</title>
</head>

<body>
    <div class="container">
        <div class="form_box <?= isActiveForm('login', $activeForm); ?>" id="login-form">
            <form action="Login_Register.php" method="post">
                <h2>Login</h2>
                <?= showError($errors['login'] ?? ''); ?>
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit" name="login">Login</button>
                <p>Don't have an account? <a href="#" onclick="showForm('register-form')">Register</a></p>
            </form>
        </div>

        <div class="form_box <?= isActiveForm('register', $activeForm); ?>" id="register-form">
            <form action="Login_Register.php" method="post">
                <h2>Register</h2>
                <?= showError($errors['register'] ?? ''); ?>
                <input type="text" name="name" placeholder="Name" required>
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Password" required>
                <select name="role" required>
                    <option value="">--Select Role--</option>
                    <option value="user">User</option>
                    <option value="admin">Admin</option>
                </select>
                <button type="submit" name="register">Register</button>
                <p>Already have an account? <a href="#" onclick="showForm('login-form')">Login</a></p>
            </form>
        </div>
    </div>
    <script src="Login.js"></script>
</body>
</html>