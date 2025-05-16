<?php
    include 'connection.php';
    header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
    header("Pragma: no-cache");
    header("Expires: 0");

    session_start();
    if($_SERVER["REQUEST_METHOD"] == "POST"){

        $username = $_POST['username'];
        $password = $_POST['pass'];

        $sql = "SELECT Id, password FROM Admin_tbl WHERE username=?";
        $stmt = $conn->prepare($sql);


        if ($stmt) {
            $stmt->bind_param("s", $username);
            $stmt->execute();
            $stmt->store_result();
    
            // Check if user exists
            if ($stmt->num_rows == 1) {
                $stmt->bind_result($ID, $db_password);
                $stmt->fetch();
    
                // Verify password
             if ($password == $db_password) {
                    $_SESSION['ID'] = $ID;

                    echo "<script>alert('Login successful!');</script>";
                    // Redirect to dashboard or homepage
                    header("Location: admin_dashboard.php");
                    exit;
                } else {
                    echo "<script>alert('Invalid password.');</script>";
                   
                }
            } else {
                echo "<script>alert('No account found with that email.');</script>";
               
            }
    
            $stmt->close();
        } else {
            echo "<script>alert('Failed to prepare the SQL statement.');</script>";
            
        }
    }

    $conn->close();
    ?>

    <html>
    <head>
        <title>Admin_LoginForm</title>
        


        <style>

            body {
            background-image: url('./Images/3.jpg');
            background-size: cover;       /* cover whole area */
            background-repeat: no-repeat; /* prevent tiling */
            background-position: center;  /* center the image */
            justify-content: right; /* horizontal centering */
            align-items: right;     /* vertical centering */
            display: flex;
            }


            input[type='email'],
            input[type='password'],
            input[type='text']{
                padding:10px;
                margin-top: 20px;
                width:30%;
                font-size: 20px;
            }

        .form-container {
            background-color:white;  
            margin-top: 210px;
            margin-right: 40px;
            width: 600px;
            height:300;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            text-align: center;

        }

            h1{
                color:blue;
                font-size: 50px;
                text-align: center;
                padding-top: 50px;
               
            }

            input[type='submit']{
                background-color: lightgreen;
                width:20%;
                height:10%;
                font-size: 25px;
            }

            label {
                font-weight: bold;
                font-size: 25px;
                text-align: left;
            }
            
        </style>

       
    </head>
    <body> 
            
           
               
                <div class="form-container">
                    <form method="POST">
                        <label for="username">Username</label><br>
                        <input type="text" name="username" id="username" required><br><br>

                        <label for="pass">Password</label><br>
                        <input type="password" name="pass" id="pass" required><br><br>

                        <input type="submit" value="Login">

                       
                    </form>
                </div>
          
    </body>
    </html>