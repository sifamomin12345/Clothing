<?php
include 'connection.php'; // Database connection
session_start();
include 'header.php'; // Header content (e.g., navigation)

if ($_SERVER['REQUEST_METHOD'] == 'POST' || isset($_POST['submit'])) {
    // Retrieve and sanitize form inputs
    $firstname = trim($_POST['firstname']);
    $lastname = trim($_POST['lastname']);
    $email = trim($_POST['email']);
    $phone_no = trim($_POST['phone_no']);
    $message = trim($_POST['message']);

    // Prepare the SQL statement without the 'id' field if it's auto-incremented
    $sql = "INSERT INTO contact_us(first_name, last_name, email, phone_number, Message) VALUES (?, ?, ?, ?, ?)";
  
    $stmt = $conn->prepare($sql);

    if ($stmt) {
        // Bind parameters: 's' denotes string type
    $stmt->bind_param('sssss', $firstname, $lastname, $email, $phone_no, $message);


        // Execute the statement
        if ($stmt->execute()) {
            echo "<script>alert('Message sent successfully!');</script>";
        } else {
            echo "<script>alert('Database insert error: " . $stmt->error . "');</script>";
        }

        // Close the statement
        $stmt->close();
    } else {
        echo "<script>alert('Failed to prepare SQL statement.');</script>";
    }

    // Close the database connection
    $conn->close();
}
?>

<html>
<head>
    <style>
        .Image-container{
            padding:4px;
            width: 100%;
            height:820px;
            overflow:hidden;
           position: relative;

        }
        .Image-container img{
            width: 100%;
            height: 100%;
            object-fit:contain;
            
        }

       .overlay-text{
            color:white;
            font-size:80px;
            font-weight:bold;
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
        }
        .main-container{
            display:flex;
            padding:15px 50px;
            
        }

        .form-container{
            background-color:purple;
            padding:35px 35px;
            margin:15px;
            width:49%;
        }

        input[type='text'],
        input[type='email'],
        input[type='tel']{
            border-radius:8px;
            padding:15px 10px;
            font-size:20px;
            width:100%;

        }
        input[type='submit']{
            border-radius:9px;
            padding:20px 20px;
            font-size:20px;
            align:right;
            margin:10px;
            background-color:lightgreen;
        }   
        input[type='submit']:hover{
            background-color: darkgrey;
            color: white;
            cursor: pointer;
        }  
        h2{
            text-align:left;
        } 
        .form-container p,
        .Enquiry-container p{
            font-size:24px;
        }
        .Enquiry-container{
           
            padding:35px 35px;
            margin:15px;
            width:45%;
        }

    </style>
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

    <div class="Image-container">
        <img src="./Images/contactusImg.jpg">
        <div class="overlay-text">Contact Us</div>
    </div>
    
    <div class="main-container">
    <div class="form-container">
        <h2>Reach Out to Us!</h2><br>
        <p>Got a question about order?Are you interested in partnering with us?<br> Have some suggestions or just want to say hi?<br><b>Contact US</b></p>
        <form action="" method="POST"> 
         <input type="text" name="firstname" id="firstname" placeholder="First name" required><br><br>
        <input type="text" name="lastname" id="lastname" placeholder="Last name" required><br><br>
       <input type="email" name="email" id="email" placeholder="Your Email Address" required pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$" title="Please enter a valid email address."><br><br>
        <input type="tel" name="phone_no" id="phone_no" placeholder="Phone Number" required pattern="[7-9]{1}[0-9]{9}" title="Please enter a valid 10-digit Indian phone number starting with 7, 8, or 9."><br><br>
         <input type="text" name="message" id="message" placeholder="Message" required><br><br>
        <input type="submit" value="submit">
        </form>
    </div>

    <div class="Enquiry-container">
        <h2><i class="fas fa-headset"></i> Customer Care - Sifa Clothing</h2><br>

    <h3><i class="fas fa-envelope"></i> Email Support</h3>
        <p>sifaclothing@gmail.com</p>

  <h3><i class="fas fa-phone"></i> Phone Support</h3>
  <p>+91-1234567890</p> <!-- Add actual phone number here -->

  <h3><i class="fas fa-store"></i> Store Locations</h3>
  <p><b>Location 1</b> : 123 Fashion St, Mumbai, India</p> <!-- Example location -->
  <p><b>Location 2</b> : 3-Pak Block, Main Boulevard, nakota mohalla,Mumbai, India</p> <!-- Example location -->

 <h3><i class="fas fa-link"></i> Customer Service Links</h3>
<ul>
  <li><a href="#">Return & Refund Policy</a></li>
  <li><a href="#">Shipping Policy</a></li>
  <li><a href="#">Cancellation Policy</a></li>
  <li><a href="#">Privacy Policy</a></li>
  <li><a href="#">Terms of Service</a></li>
  <li><a href="#">Track Order</a></li>
  <li><a href="#">FAQs</a></li>
</ul>
    </div>

    </div>
<?php include 'footer.php'; ?>
</body>
</html>