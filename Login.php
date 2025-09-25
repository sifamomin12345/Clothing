<?php
include 'connection.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $Email = $_POST['Email'];
    $Password = $_POST['Password'];
    
    if(empty($Email) || empty($Password)){
    echo "<script>alert('Please fill all fields');</script>";
    exit();
    }

$sql = "SELECT userid, firstname, password, phone_number, emailid FROM user_tbl WHERE emailid = ?";

    $stmt = $conn->prepare($sql);
   
 

    if ($stmt) {
        $stmt->bind_param("s", $Email); // "s" = string
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows == 1) {
               $stmt->bind_result($userid, $firstname, $hashed_password, $phone_number, $emailid); // ✅ Correct position
            $stmt->fetch();

            if (password_verify($Password, $hashed_password)) {
               $_SESSION['userid'] = $userid;
$_SESSION['username'] = $firstname;
$_SESSION['phone'] = $phone_number;
$_SESSION['email'] = $emailid;

                header("Location: index.php");
                exit();
            } else {
                echo "<script>alert('Invalid email or password.');</script>";
            }
        } else {
            echo "<script>alert('Invalid email or password.');</script>";
        }

        $stmt->close();
    } else {
        echo "<script>alert('Failed to prepare SQL statement.');</script>";
    }

    $conn->close();
}
?>

 
<html>
<head>
    <title>UserLogin</title>
<style>
    body, html {
    margin: 0;
    padding: 0;
    height: 100%;
    }

    .main-container {
    position: relative;
    overflow: hidden;
    height: 100vh;
    }

    .background-blur {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-image: url('./Images/userloginimg.jpg'); /* same image or another background */
        background-size: cover;
        background-position: center;
        filter: blur(8px);
        z-index: 0;
    }

    .overlay {
    position: absolute;
    top: 30px;
    left: 50%;
    transform: translateX(-50%);
    z-index: 2;
    font-size: 36px;
    font-weight: bold;
    color: white;
    text-shadow: 2px 2px 4px rgba(0,0,0,0.7);
    }


     
    .form-container {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    z-index: 2;
    background-color: lightblue; /* semi-transparent blue */
    padding: 20px;
    width: 80%;
    max-width: 350px;
    border-radius: 10px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
    }

        input[type="text"],
         input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 8px;
            margin-bottom: 10px;
        }

        input[type="submit"] {
            padding: 9px 16px;
        }
        
        input[type="submit"]:hover {
            padding: 9px 16px;
            background-color:darkblue;
            color:white;
        }
    </style>
</head>
<body>
    <div class="main-container">

        <div class="background-blur"></div>
        <div class="overlay">Sifa's Boutique</div>

            <div class="form-container">
                <h2>Login</h2>
                <form action="" method="POST">
                    <input type="email" name="Email" placeholder="Email"required><br>
                    <input type="password" name="Password" placeholder="Password"required><br>
                    <input type="submit" value="Login">
                </form>
                <p>Not Registered yet? <a href="Register.php">Register here</a></p>
            </div>
    </div>
    
</body>
</html>