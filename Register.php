<?php
include 'connection.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $firstname = trim($_POST['firstname']);
    $lastname = trim($_POST['lastname']);
    $Email = trim($_POST['Email']);
    $Phone_no = $_POST['phone_no'];
    $Password = $_POST['Password'];
    $confirm_Password = $_POST['confirm_Password'];

    // Basic validation
    if (!filter_var($Email, FILTER_VALIDATE_EMAIL)) {
        echo "<script>alert('Invalid email format');</script>";
    } elseif ($Password !== $confirm_Password) {
        echo "<script>alert('Passwords do not match!');</script>";
    } if (strlen($Password) < 6 ||
    !preg_match('/[A-Z]/', $Password) ||  // at least one uppercase letter
    !preg_match('/[a-z]/', $Password) ||  // at least one lowercase letter
    !preg_match('/[0-9]/', $Password) ||  // at least one digit
    !preg_match('/[\W_]/', $Password)     // at least one special character
    ) {
        echo "<script>alert('Password must be at least 6 characters long and include at least one uppercase letter, one lowercase letter, one number, and one special character.');</script>";
    } else {
        // Check if email already exists
        $check_sql = "SELECT * FROM user_tbl WHERE emailid = ?";
        $check_stmt = $conn->prepare($check_sql);
        $check_stmt->bind_param("s", $Email);
        $check_stmt->execute();
        $result = $check_stmt->get_result();    

        if ($result->num_rows > 0) {
            echo "<script>alert('Email is already registered!');</script>";
        } else {
            // Hash the password
            $hashed_password = password_hash($Password, PASSWORD_DEFAULT);

            // Insert user into table
            $sql = "INSERT INTO user_tbl (firstname, lastname, emailid,phone_number, password) VALUES (?, ?, ?, ?,?)";
            $stmt = $conn->prepare($sql);

            if ($stmt) {
                $stmt->bind_param("sssss", $firstname, $lastname, $Email,$Phone_no, $hashed_password);
                if ($stmt->execute()) {
                    echo "<script>alert('Registration successful!'); window.location.href='Login.php';</script>";
                } else {
                    echo "<script>alert('Database insert error: " . $stmt->error . "');</script>";
                }
                $stmt->close();
            } else {
                echo "<script>alert('Statement preparation failed!');</script>";
            }
        }

        $check_stmt->close();
    }
}
?>



<html>
    <head>
        <title>Register.php</title>

        <style>
            body,html{
                margin:0;
                padding:0;
                height:100vh;
               align-items: center;
            }
            .background-blur{
                background-image: url('./Images/userloginimg.jpg'); /* same image or another background */
                background-size: cover;
                top:0;
                left:0;
                position: absolute; 
                width: 100%;
                height:100%;
                background-position:center;
                filter:blur(8px);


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


            .form-container{
                position: absolute;              /* Required for absolute positioning */
                top: 50%;                        /* Push from top 50% */
                left: 50%;                  
                background-color:grey;
                border-radius:9px;
                height:auto;
                width:400px;
                padding:20px 20px;
                transform: translate(-50%, -50%); /* Move it back half of its size */
            }
            input[type="text"],
            input[type="password"],
            input[type="email"],
             input[type="tel"]{
                width:100%;
                padding:5px 5px;
                font-size:20px;
            }

            input[type="submit"]{
                padding:10px 10px;
            }

             input[type="submit"]:hover{
                color:white;
                background-color:darkgrey;
                font-size:15px;
            }

        </style>


    </head>
    <body>
        <div class="main-container">

            <div class="background-blur"></div>
            <div class="overlay">Sifa's Boutique</div>

            <div class="form-container">
                <h2>Register</h2>
                <form action="" method="POST">
                    <input type="text" name="firstname" placeholder="firstname"><br><br>
                    <input type="text" name="lastname" placeholder="lastname"><br><br>
                   <input type="email" name="Email" placeholder="Email" required><br><br>
                  <input type="tel" name="phone_no" id="phone_no" placeholder="Phone Number" required pattern="[7-9]{1}[0-9]{9}" title="Please enter a valid 10-digit Indian phone number starting with 7, 8, or 9."><br><br>
                <input type="password" name="Password" placeholder="Password" minlength="6" required><br><br>
                <input type="password" name="confirm_Password" placeholder="Confirm Password" minlength="6" required><br><br>


                    <input type="submit" value="Register">
                </form>
                <p>Not Registered already? <a href="Login.php">login here</a></p>
            </div>
        </div>
    </body>
</html>