<?php
    session_start();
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
                <h1 class=text-center>Profile Form Page</h1>
                <form action="profile.php" method="post" target="_blank">
                <div class="row">
                    <label class="form-label" form="name">Full Name</label>
                    <input type="text" name="name" id="name" class="form-control"><br>
                    <label class="form-label" form="age">Age</label>
                    <input type="number" name="age" id="age" class="form-control"><br>

                    <label class="form-label" form="course">Course</label>
                    <input type="text" name="course" id="course" class="form-control"><br>

                    <label class="form-label" form="email_adress">Email Adress</label>
                    <input type="email" name="email_adress" id="email_adress" class="form-control"><br>
                    
                    <div class="form-check">
                        <input type="radio" class="form-check-input" name="gender" id="gender"
                        value="Male"><label for="gender" class="form-check-label">Female</label>
                    </div>
                    <div class="form-check">
                        <input type="radio" class="form-check-input" name="gender" id="gender"
                        value="Female"><label for="gender" class="form-check-label">Female</label>

                    </div>
                    <div class="checkbox" id="hobbies" name="hobbies" value="Hobbies">
                        <h5>Select Your Hobbies</h5>
                        <input type="checkbox" name="hobby">Reading<br>
                        <input type="checkbox" name="hobby">Music<br>
                        <input type="checkbox" name="hobby">Cooking <br>
                        <input type="checkbox" name="hobby">Gaming<br>
                        <input type="checkbox" name="hobby">Sports<br>
                    </div>
                    <h5>Short Biography</h5>
                    <input type="textarea" name="bio">

                    <label for="myfile">Select a file:</label>
                    <input type="file" id="myfile" name="myfile">
                </form>

    </div>
    
</body>
</html>