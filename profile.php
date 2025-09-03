<?php
$username = $_POST['name'];
$email = $_POST['email'];
$password = $_POST['password'];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="asset/style/profile.css">
</head>

<body>
    <div class="profile-info">
        <h1>Profile</h1>
        <div class="info">

            <p>Name: <?php echo $username; ?></p>
            <p>Email: <?php echo $email; ?></p>
            <p>Password: <?php echo $password; ?></p>
        </div>
    </div>
</body>

</html>