<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BOOK STORE</title>
</head>
<body>
    <?php 
    session_start();
    include 'db.php';
    if(isset($_POST['submit'])){
        $email = $_POST['email'];
        $password = $_POST['password'];

        $sql = "SELECT * FROM users WHERE email='$email' AND password='$password'";
        $result = mysqli_query($connection,$sql);

        if(mysqli_num_rows($result) == 1){

                $user = mysqli_fetch_assoc($result);
                $_SESSION['user_id'] = $user['user_id']; 
                $_SESSION['email'] = $user['email'];
                $_SESSION['username'] = $user['username'];
                
                header("Location: welcome.php");
                exit();
        }else{
            echo "Invalid email or password";
        }
    }
            
            

        
    ?>    

    <h1>Login</h1>
    <form action="login.php" method="POST">
        <input type="email" name="email" placeholder="Email" required><br><br>
        <input type="password" name="password" placeholder="Password" required><br><br>
        <input type="submit" name="submit" value="Login">
    </form>
    if you don't have an account <a href="register.php">Register here</a>

    
</body>
</html>