<?php
    require 'config.php'; 

    if (isset($_GET['id'])) {
        $id = $_GET['id'];

        
        $sql = "DELETE FROM message WHERE id=$id";

        if ($conn->query($sql) === TRUE) {
            echo 'success'; 
        } else {
            echo 'error'; 
        
        }
    } else {
        echo 'invalid';
        
    }

    $conn->close();
?>
