<?php

$conn = mysqli_connect("localhost", "root", "", "royal_heritage");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$fullname = $_POST['fullname'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$service = $_POST['service'];
$message = $_POST['message'];

$sql = "INSERT INTO inquiries(fullname,email,phone,service,message)
VALUES('$fullname','$email','$phone','$service','$message')";

if(mysqli_query($conn, $sql)){
    echo "<h2>Data inserted successfully!</h2>";
} else {
    echo "<h2>MySQL Error:</h2>";
    echo mysqli_error($conn);
}

mysqli_close($conn);

?>