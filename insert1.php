<?php
session_start();
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = $_POST['U-Name'];
    $pass = $_POST['U-Pass'];

    // We correctly ask the database for 'id' and 'U_Pass'
    $stmt = $conn->prepare("SELECT id, U_Pass FROM u_register WHERE U_Name = ?");
    $stmt->bind_param("s", $user);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        // Verify the hashed password
        if (password_verify($pass, $row['U_Pass'])) {
            // Password is correct, set the session variables
            $_SESSION["Username"] = $user;
            
            // We correctly save the 'id' from the database to the session
            $_SESSION["user_id"] = $row['id']; 
            
            $_SESSION['Pass_veri'] = 1; 
            
            // Redirect to home page
            header('Location: index.php'); 
            exit();
        }
    }
    
    // If login fails, redirect back to login page
    $_SESSION['Pass_veri'] = 0; 
    header('Location: Login.php');
    exit();
}
?>