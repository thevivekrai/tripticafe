<?php
include 'db_config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect and sanitize input
    $date = $_POST['date'];
    $time = $_POST['time'];
    $guests = $_POST['guests'];
    $occasion = $_POST['occasion'];
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $notes = mysqli_real_escape_string($conn, $_POST['notes']);

    $sql = "INSERT INTO reservations (res_date, res_time, guests, occasion, full_name, email, phone, notes) 
            VALUES ('$date', '$time', '$guests', '$occasion', '$name', '$email', '$phone', '$notes')";

    if ($conn->query($sql) === TRUE) {
        echo json_encode(["status" => "success", "message" => "Reservation confirmed!"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Error: " . $conn->error]);
    }
}
$conn->close();
?>