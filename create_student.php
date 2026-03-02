<?php
include "db.php";

$message = "";

if (isset($_POST['save'])) {
    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $ID_number = $_POST['ID_number'];
    $Course = $_POST['Course'];
}
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8"><title>Create Student Record</title>
</head>
<body>

<div class="Container">
<h2>Create Student Record</h2>
<p style="color:red;"><?php echo $message; ?></p>

<form method="post">
    <div>
    <label>ID Number</label><br>
    <input type="text" name= "ID_number" placeholder="Please enter your ID Number"><br><br>
    </div>

    <div>
    <label>Name</label><br>
    <input type="text" name="full_name" placeholder="Please enter your Full Name"><br><br>
    </div>

    <div>
    <label>Email*</label><br>
    <input type="text" name="email" placeholder="Please enter your Email Address"><br><br>
    </div>

    <div>
    <label>Course</label><br>
    <input type="text" name="Course" placeholder="Please enter your Course"><br><br>
    </div>

    <button type="submit" name="save" class="submit_btn">Save</button>
</form>
</div>
</body>
</html>