<?php
session_start();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Build Resume</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Resume Builder</h2>
    <form action="template1.php" method="POST" target="_blank">
        <label>Name:</label><input type="text" name="name" required><br>
        <label>Email:</label><input type="email" name="email" required><br>
        <label>Phone:</label><input type="text" name="phone" required><br>
        <label>Education:</label><textarea name="education" required></textarea><br>
        <label>Skills:</label><textarea name="skills" required></textarea><br>
        <label>Experience:</label><textarea name="experience" required></textarea><br>
        <input type="submit" value="Preview Resume">
    </form>
</body>
</html>
