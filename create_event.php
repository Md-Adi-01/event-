<?php
include "db.php";

$conn->query("INSERT INTO events (title,date,location,description,organizer_id)
VALUES ('".$_POST['title']."','".$_POST['date']."','".$_POST['location']."','".$_POST['description']."','".$_POST['organizer_id']."')");

echo "Event Created";
?>