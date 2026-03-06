<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Profile Form</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>

<div class="container">
<div class="row my-4">
<div class="col-md-8 mx-auto shadow p-4">

<h1 class="text-center">Profile Form Page</h1>

<form action="profile.php" method="POST" enctype="multipart/form-data">

<div class="mb-3">
<label for="name" class="form-label">Full Name</label>
<input type="text" name="name" id="name" class="form-control">
</div>

<div class="mb-3">
<label for="age" class="form-label">Age</label>
<input type="number" name="age" id="age" class="form-control">
</div>

<div class="mb-3">
<label for="course" class="form-label">Course</label>
<input type="text" name="course" id="course" class="form-control">
</div>

<div class="mb-3">
<label for="email_address" class="form-label">Email Address</label>
<input type="email" name="email_address" id="email_add  ress" class="form-control">
</div>

<h5>Gender</h5>

<div class="form-check">
<input type="radio" class="form-check-input" name="gender" id="male" value="Male">
<label for="male" class="form-check-label">Male</label>
</div>

<div class="form-check">
<input type="radio" class="form-check-input" name="gender" id="female" value="Female">
<label for="female" class="form-check-label">Female</label>
</div>

<h5>Select Your Hobbies</h5>

<div class="form-check">
<input type="checkbox" class="form-check-input" name="hobbies" id="hobbies" value="Reading">
<label for="reading" class="form-check-label">Reading</label>
</div>

<div class="form-check">
<input type="checkbox" class="form-check-input" name="hobbies" id="hobbies" value="Music">
<label for="music" class="form-check-label">Music</label>
</div>

<div class="form-check">
<input type="checkbox" class="form-check-input" name="hobbies" id="hobbies" value="Cooking">
<label for="cooking" class="form-check-label">Cooking</label>
</div>

<div class="form-check">
<input type="checkbox" class="form-check-input" name="hobbies" id="hobbies" value="Gaming">
<label for="gaming" class="form-check-label">Gaming</label>
</div>

<div class="form-check">
<input type="checkbox" class="form-check-input" name="hobbies" id="hobbies" value="Sports">
<label for="sports" class="form-check-label">Sports</label>
</div>

</form>

<div class="mt-3">
<label class="form-label">Short Biography</label>
<textarea name="bio" class="form-control"></textarea>
</div>

<div class="mt-3">
<form method="POST" enctype="multipart/form-data">
<input type="file" name="fileToUpload">
<button type="submit">Upload</button>
</form>

<div class="mt-4">
<input type="submit" name="submit" value="Submit Form" class="btn btn-primary w-100">
</div>

</form>

</div>
</div>
</div>

</body>
</html>