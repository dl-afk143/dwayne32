<?php
session_start();


    $name = $_POST["name"];
    $age = $_POST["age"];
    $course = $_POST["course"];
    $email = $_POST["email_address"];
    $gender = $_POST["gender"];
    $hobbies = $_POST["hobbies"];
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>
<body>
    <div class="container">
        <div class="row my-4">
            <div class="col mx-2 shadow p-3">
                
                <h2>Welcome <?= $name ?> </h2>
                <h5>Your Age: <?=  $age ?></h5>
                <h5>Your Course: <?= $course ?></h5>
                <h5>Your Email Adress: <?= $email ?></h5>
                <h5>Your Gender: <?= $gender ?></h5>
                <h5>Your Hobbies: <?= $hobbies ?></h5>
    </div>
</body>
</html> 