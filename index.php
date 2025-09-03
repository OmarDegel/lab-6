<?php
session_start();

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>lab 7</title>
</head>
<link rel="stylesheet" href="asset/style/style.css">

<body>
    <div class="form">
        <h2>Profile</h2>
        <form action="./profile.php" method="post">
            <div class="form-group">
                <label for="name">Name</label>
                <input type="text" name="name" required>
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" name="email" required>
            </div>
            <div class="form-group">

                <label for="password">Password</label>
                <input type="password" name="password" required>
            </div>
            <button type="submit">Submit</button>
        </form>
    </div>
</body>

</html>