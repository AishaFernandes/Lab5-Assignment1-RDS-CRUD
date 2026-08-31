<?php

require_once "config.php";

$id = intval($_GET['id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id = intval($_POST['student_id']);
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $major = $_POST['major'];

    $stmt = $conn->prepare(
        "UPDATE students
         SET name=?, email=?, phone=?, major=?
         WHERE student_id=?"
    );

    $stmt->bind_param(
        "ssssi",
        $name,
        $email,
        $phone,
        $major,
        $id
    );

    $stmt->execute();

    header("Location: index.php");
    exit;
}

$stmt = $conn->prepare(
    "SELECT * FROM students WHERE student_id=?"
);

$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$student = $result->fetch_assoc();

?>

<!DOCTYPE html>
<html>

<head>
<title>Edit Student</title>

<style>
body {
    font-family: Arial;
    margin: 40px;
}

input {
    display: block;
    padding: 10px;
    margin: 10px 0;
    width: 300px;
}

button {
    padding: 10px 20px;
}
</style>

</head>

<body>

<h1>Edit Student</h1>

<form method="POST">

<input type="hidden"
       name="student_id"
       value="<?= htmlspecialchars($student['student_id']) ?>">

<input type="text"
       name="name"
       value="<?= htmlspecialchars($student['name']) ?>"
       required>

<input type="email"
       name="email"
       value="<?= htmlspecialchars($student['email']) ?>"
       required>

<input type="text"
       name="phone"
       value="<?= htmlspecialchars($student['phone']) ?>">

<input type="text"
       name="major"
       value="<?= htmlspecialchars($student['major']) ?>">

<button type="submit">
    Update Student
</button>

</form>

<br>

<a href="index.php">Back</a>

</body>

</html>
