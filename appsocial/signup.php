<?php
$showAlert = false;
$showError = false;
if($_SERVER["REQUEST_METHOD"] == "POST"){
    include 'partials/_dbconnect.php'; 
    $username = mysqli_real_escape_string($conn, $_POST["username"]);
    $password = $_POST["password"];
    $cpassword = $_POST["cpassword"];
    $exists = false;
    if(($password == $cpassword) && !$exists){
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO users (username, password, dt, profile_pic) 
        VALUES ('$username', '$hash', current_timestamp(), 'uploads/default.png')";
        $result = mysqli_query($conn, $sql);
        if ($result){
            $showAlert = true;
        }
    } else {
        $showError = "Passwords do not match";
    }
}
?>