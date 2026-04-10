<?php
include "db.php";

if(isset($_POST['name'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $role = $_POST['role'];

    $sql = "INSERT INTO users (name,email,password,role)
    VALUES ('$name','$email','$password','$role')";

    if($conn->query($sql)){
        echo "Registered";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>