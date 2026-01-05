<?php
session_start();

if (!isset($_SESSION["logged_in"]) || $_SESSION["logged_in"] !== true) {
    header("Location:login.php");
    exit();
}

if (isset($_GET["logout"])) {
    session_destroy();
    header("Location:login.php");
    exit();
}

$theme = "light";
if (isset($_COOKIE["theme"])) {
    $theme = $_COOKIE["theme"];
}

$bg = "#ffffff";
$color = "#000000";

if ($theme === "dark") {
    $bg = "#111111";
    $color = "#ffffff";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <style>
        body{ font-family: Arial, sans-serif; margin: 30px; background: <?php echo $bg; ?>; color: <?php echo $color; ?>; }
        a{ margin-right: 12px; color: <?php echo $color; ?>; }
        .box{ padding: 12px; border: 1px solid <?php echo $color; ?>; max-width: 520px; }
    </style>
</head>
<body>

<h2>Student Grade Portal</h2>

<div class="box">
    <p>Welcome <?php echo $_SESSION["username"]; ?></p>

    <a href="preference.php">Change Theme</a>
    <a href="dashbord.php?logout=1">Logout</a>
</div>

</body>
</html>
