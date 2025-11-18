<?php
    require 'config.php';
    
    $id=$_POST['id'];
    $name = $_POST['firstName'];
    $email = $_POST['email'];
    $subject = $_POST['subject'];
    $message = $_POST['message'];

    if(empty($name) || empty($email) || empty($subject) || empty($message))
    {
        echo "All required";
    }
    else {
        $sql = "UPDATE message SET name = '$name', email = '$email', subject = '$subject', message = '$message' WHERE id = '$id'";

        if($conn -> query($sql))
        {
            echo "<script>alert('Updated Successfully.)</script>";
            header("Location:read_help.php");

        }
        else {
            echo "Not updated.";
        }
    }

?>