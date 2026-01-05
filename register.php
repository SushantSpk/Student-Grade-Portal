<?php
require "db.php";

if (isset($_POST["register"])) {

    $student_id = $_POST["student_id"];
    $name = $_POST["name"];
    $password = $_POST["password"];

    $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

    try {

        $sql = "INSERT INTO students (student_id, full_name, password_hash) VALUES (?,?,?)";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([$student_id, $name, $hashedPassword]);

        echo "Student Added Successfully";
        header("Refresh:1; url=login.php");

    } catch (PDOException $e) {
        die("Unable to add student due to database error:" . $e->getMessage());
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <style>
        body{ font-family: Arial, sans-serif; margin: 30px; }
        input{ display:block; margin:8px 0; padding:8px; width: 260px; }
        button{ padding:8px 12px; }
        a{ display:inline-block; margin-top:10px; }
    </style>
</head>
<body>

<h2>Student Register</h2>

<form method="POST">
    <input type="text" name="student_id" placeholder="Student ID" required>
    <input type="text" name="name" placeholder="Full Name" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit" name="register">Register</button>
</form>

<a href="login.php">Go to Login</a>

</body>
</html>
