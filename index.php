<?php
require_once "config.php";

$result = $conn->query(
    "SELECT * FROM students ORDER BY student_id DESC"
);
?>

<!DOCTYPE html>
<html>
<head>
    <title>College Registration - RDS CRUD</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f2f2;
            margin: 40px;
        }

        .container {
            max-width: 1000px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
        }

        h1 {
            text-align: center;
        }

        input {
            padding: 10px;
            margin: 5px;
        }

        button {
            padding: 10px 18px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 10px;
        }

        th {
            background: #eee;
        }

        a {
            margin-right: 10px;
        }
    </style>
</head>

<body>

<div class="container">

<h1>College Registration</h1>

<h2>Add Student</h2>

<form action="add.php" method="POST">

    <input type="text"
           name="name"
           placeholder="Name"
           required>

    <input type="email"
           name="email"
           placeholder="Email"
           required>

    <input type="text"
           name="phone"
           placeholder="Phone">

    <input type="text"
           name="major"
           placeholder="Major">

    <button type="submit">
        Add Student
    </button>

</form>

<h2>Registered Students</h2>

<table>

<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Phone</th>
    <th>Major</th>
    <th>Actions</th>
</tr>

<?php while ($row = $result->fetch_assoc()): ?>

<tr>

    <td><?= htmlspecialchars($row['student_id']) ?></td>

    <td><?= htmlspecialchars($row['name']) ?></td>

    <td><?= htmlspecialchars($row['email']) ?></td>

    <td><?= htmlspecialchars($row['phone']) ?></td>

    <td><?= htmlspecialchars($row['major']) ?></td>

    <td>

        <a href="edit.php?id=<?= $row['student_id'] ?>">
            Edit
        </a>

        <a href="delete.php?id=<?= $row['student_id'] ?>"
           onclick="return confirm('Delete this student?');">
            Delete
        </a>

    </td>

</tr>

<?php endwhile; ?>

</table>

</div>

</body>
</html>
