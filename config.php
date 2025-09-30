<?php
    $host = "localhost";  //stores database server address 
    $user = "root";     //stores username access to mysql 'root' by default
    $password = "";          //not required
    $database = "users_db";     //name of databse to be access

    $conn = new mysqli($host, $user, $password, $database);    //to store database connection object, automatically connect to database

    //checking for any connection errors
    if($conn -> connect_error) {
        die("Connection failed: ".$conn -> connect_error);
    }
?>