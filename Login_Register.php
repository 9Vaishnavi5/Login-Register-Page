<?php

    session_start();      //to start a php session allows to access data across pages
    require_once "config.php";      //importing file to which contains configuration for connecting to database

    if(isset($_POST['register'])) {                  //used to check variable is set or not
        $name = $_POST['name'];              
        $email = $_POST['email'];
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $role = $_POST['role'];

        $checkEmail = $conn -> query("SELECT email FROM users WHERE email = '$email'");   //checks whether email is already stored in db
        if($checkEmail -> num_rows > 0) {
            $_SESSION["register_error"] = "Email is already registered";
            $_SESSION["active_form"] = "register";
        }
        else {
            $conn -> query("INSERT INTO users (name, email, password, role) VALUES ('$name', '$email', '$password', '$role')");
        }

        header("Location: Login.php");   //used to display login form again
        exit();
    }

    if (isset($_POST['login'])){          //check whether login button is clicked
        $email = $_POST['email'];              
        $password = $_POST['password'];

        $result =  $conn -> query("SELECT * FROM users WHERE email = '$email'");
        if($result -> num_rows > 0) {
            $user = $result -> fetch_assoc();
            if(password_verify($password, $user['password'])) {
                $_SESSION["name"] = $user['name'];
                $_SESSION["email"] = $user['email'];                

                if($user['role'] === 'admin') {
                    header("Location: admin_page.php");
                }
                else{
                    header("Location: user_page.php");
                }
                exit();
            }
        }
        $_SESSION['login_error'] = 'Incorrect email or password';
        $_SESSION['active_form'] = 'login';
        header("Location: Login.php");
        exit();
    }
?>