<?php
require "db.php";

if (isset($_POST["login"])) {

    $student_id = $_POST["student_id"];
    $password = $_POST["password"];

    try {

        $sql = "SELECT * FROM students WHERE student_id = ?";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$student_id]);

        $student = $stmt->fetch();

        if ($student) {

            $hashedPassword = $student["password_hash"];
            $isPasswordValid = password_verify($password, $hashedPassword);

            if ($isPasswordValid) {
                session_start();
                $_SESSION["logged_in"] = true;
                $_SESSION["username"] = $student["full_name"];

                header("Location:dashbord.php");
            } else {
                echo "Invalid Password! Please try again";
            }

        } else {
            echo "Invalid Student Id";
        }

    } catch (PDOException $e) {
        die("Database Error: " . $e->getMessage());
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <style>
        body{ font-family: Arial, sans-serif; margin: 30px; }
        input{ display:block; margin:8px 0; padding:8px; width: 260px; }
        button{ padding:8px 12px; }
        a{ display:inline-block; margin-top:10px; }
    </style>
</head>
<body>

<h2>Student Login</h2>

<form method="POST">
    <input type="text" name="student_id" placeholder="Student ID" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit" name="login">Login</button>
</form>

<a href="register.php">Create new account</a>

</body>
</html>
