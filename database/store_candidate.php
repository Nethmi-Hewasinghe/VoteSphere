<?php

include 'config.php';

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $dob = $_POST['dob'];
    $email = $_POST['email'];
    $contact = $_POST['contact'];
    $description = $_POST['description'];

    // Prepare and bind statement (without image)
    $stmt = $conn->prepare("INSERT INTO candidates (name, dob, email, contact, description) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $name, $dob, $email, $contact, $description);

    // Execute the statement
    if ($stmt->execute()) {
        // If insertion is successful, display popup and redirect
        echo "<script>
            alert('Registration successful!');
            window.location.href = '../candidate.php';
        </script>";
    } else {
        // Show an error message if something goes wrong
        echo "<script>
            alert('Error: " . $stmt->error . "');
            window.location.href = 'candidate.php';
        </script>";
    }

    $stmt->close();
}

$conn->close();
?>
