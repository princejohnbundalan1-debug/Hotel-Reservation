<?php
// Match the database name shown in your phpMyAdmin sidebar
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "hotel"; 

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect data from checkout.html
    $first_name  = $_POST['first_name'];
    $last_name   = $_POST['last_name'];
    $email       = $_POST['email'];
    $phone       = $_POST['phone'];
    $room_type   = $_POST['room_type'];
    $total_pax   = $_POST['total_pax'];
    $total_price = $_POST['total_price'];

    // SQL using your exact table and columns
    $sql = "INSERT INTO bookings (first_name, last_name, email, phone, room_type, total_pax, total_price) 
            VALUES ('$first_name', '$last_name', '$email', '$phone', '$room_type', '$total_pax', '$total_price')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Booking Successful!'); window.location.href='index.html';</script>";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}
$conn->close();
?>