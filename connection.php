<?php
$servername="localhost";
$username="root";
$password="";
$database="sifa_clothing";


 $conn=new mysqli($servername,$username,$password,$database,3306);

    if($conn->connect_error){
        die("Connection failed:" . $con->connect_error);
    }

    //echo "connection successful";
?>