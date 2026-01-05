<?php
session_start();

if (!isset($_SESSION["logged_in"]) || $_SESSION["logged_in"] !== true) {
    header("Location:login.php");
    exit();
}

if (isset($_POST["save"])) {

    $value = $_POST["theme"];
    setcookie("theme", $value, time() + 86400 * 30);

    header("Location:dashbord.php");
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
    <title>Preference</title>
    <style>
        body{ font-family: Arial, sans-serif; margin: 30px; background: <?php echo $bg; ?>; color: <?php echo $color; ?>; }
        select{ padding:8px; margin:8px 0; }
        button{ padding:8px 12px; }
        a{ color: <?php echo $color; ?>; }
    </style>
</head>
<body>

<h2>Choose Theme</h2>

<form method="POST">
    <select name="theme" required>
        <option value="light" <?php if ($theme === "light") echo "selected"; ?>>Light</option>
        <option value="dark" <?php if ($theme === "dark") echo "selected"; ?>>Dark</option>
    </select>

    <button type="submit" name="save">Save</button>
</form>

<a href="dashbord.php">Back to Dashboard</a>

</body>
</html>
