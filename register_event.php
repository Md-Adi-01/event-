<?php
include "db.php";

$conn->query("INSERT INTO registrations (user_id,event_id)
VALUES ('".$_POST['user_id']."','".$_POST['event_id']."')");

echo "Registered";
?>