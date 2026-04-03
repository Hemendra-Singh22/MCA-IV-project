<?php
session_start();
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = $_POST['U-Name'];
    $email = $_POST['U-Email'];
    $pass = password_hash($_POST['U-Pass'], PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO u_register (U_Name, email, U_Pass) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $user, $email, $pass);
    
    if ($stmt->execute()) {
        $_SESSION["Username"] = $user;
        $_SESSION["user_id"] = $conn->insert_id; // <-- ADD THIS LINE
        header('Location: index.php');
    } else {
        echo "Error: Email might already be in use.";
    }
}
?>