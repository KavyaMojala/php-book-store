<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BOOK STORE</title>
</head>
<body>
    <?php
    include 'db.php';
    if(isset($_POST['register'])){
    $username = $_POST['username'];
    $email = $_POST['email'];
    if(!preg_match("/^[a-zA-Z0-9._%+_]+@gmail\.com$/", $email)){
        echo "<script>alert('Please enter a valid Gmail address!');</script>";
    }
    $password = $_POST['password'];

    // Check if email already exists    
    $check = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($connection, $check);

    if(mysqli_num_rows($result) > 0){
        echo "<script>alert('Email already exists!');</script>";
    } else {

        $query = "INSERT INTO users (username, email, password )
                  VALUES ('$username', '$email', '$password')";

        mysqli_query($connection, $query);

        echo "<script>alert('Registered Successfully');</script>";
    }
}
    ?>
    <h1>Register</h1>
    <form action="register.php" method="POST">
        <input type="text" name="username" placeholder="username" required><br><br>
        <input type="email" name="email" placeholder="Email" required><br><br>
        <input type="password" name="password" placeholder="Password" required><br><br>
        <input type="submit" name="register" value="Register">
    </form>
    if you have an account <a href="login.php">Login here</a>


    
</body>
</html>