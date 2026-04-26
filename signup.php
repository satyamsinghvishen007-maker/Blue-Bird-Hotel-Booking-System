<?php
// DATABASE CONNECTION
$conn = mysqli_connect("localhost", "root", "", "bluebirdhotel");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// SIGNUP LOGIC
if (isset($_POST['signup'])) {

    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    // CHECK IF EMAIL ALREADY EXISTS
    $check = mysqli_query($conn, "SELECT * FROM signup WHERE Email='$email'");

    if (mysqli_num_rows($check) > 0) {
        echo "<script>alert('Email already exists!');</script>";
    } else {

        // INSERT DATA
        $sql = "INSERT INTO signup (Username, Email, Password) 
                VALUES ('$username', '$email', '$password')";

        if (mysqli_query($conn, $sql)) {
            echo "<script>alert('Signup Successful!'); window.location.href='login.php';</script>";
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Signup</title>
</head>
<body>

<h2>Signup Form</h2>

<form method="POST">
    <input type="text" name="username" placeholder="Enter Name" required><br><br>
    <input type="email" name="email" placeholder="Enter Email" required><br><br>
    <input type="password" name="password" placeholder="Enter Password" required><br><br>
    
    <button type="submit" name="signup">Signup</button>
</form>

</body>
</html>