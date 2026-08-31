<?php

require_once "config.php";

$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$major = $_POST['major'];

$stmt = $conn->prepare(
    "INSERT INTO students (name, email, phone, major)
     VALUES (?, ?, ?, ?)"
);

$stmt->bind_param(
    "ssss",
    $name,
    $email,
    $phone,
    $major
);

$stmt->execute();

$stmt->close();
$conn->close();

header("Location: index.php");
exit;

?>
