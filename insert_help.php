<?php

    require 'config.php'; //Link the config file

    $fname = $_POST['name'];
    $femail = $_POST['email'];
    $fsubject = $_POST['subject'];
    $fmessage = $_POST['message'];

    $sql = "INSERT INTO message VALUES ('', '$fname', '$femail', '$fsubject', '$fmessage')";  //message = insert the table name

    if($conn -> query($sql))
    {
        echo "<script>
        alert('Details submitted successfully.');
        window.location.href='Help.php'; // Fixed the typo here
    </script>";
    }
    else {
        echo "<script>alert('Error.')</script>".$conn -> error;
    }

    $conn -> close();

?>