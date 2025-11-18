<?php

include 'config.php';

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $description = $_POST['description'];
    $best_male_solo = $_POST['best_male_solo'];
    $best_female_solo = $_POST['best_female_solo'];
    $best_live_performance = $_POST['best_live_performance'];
    $fav_vocal_performance = $_POST['fav_vocal_performance'];

    // Prepare and bind statement to store the vote
    $stmt = $conn->prepare("INSERT INTO votes (name, email, description, best_male_solo, best_female_solo, best_live_performance, fav_vocal_performance) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssss", $name, $email, $description, $best_male_solo, $best_female_solo, $best_live_performance, $fav_vocal_performance);

    // Execute the statement
    if ($stmt->execute()) {
        // If insertion is successful, display popup and redirect
        echo "<script>
            alert('Vote successfully recorded!');
            window.location.href = '../gg.php';
        </script>";
    } else {
        // Show an error message if something goes wrong
        echo "<script>
            alert('Error: " . $stmt->error . "');
            window.location.href = '../gg.php';
        </script>";
    }

    $stmt->close();
}

$conn->close();
?>
