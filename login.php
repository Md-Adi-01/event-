<?php
include "db.php";

$email = $_POST['email'];
$password = $_POST['password'];

$result = $conn->query("SELECT * FROM users WHERE email='$email'");

if ($result->num_rows > 0) {
  $user = $result->fetch_assoc();

  if (password_verify($password, $user['password'])) {
    echo json_encode($user);
  } else {
    echo "Invalid";
  }
} else {
  echo "Invalid";
}
?>