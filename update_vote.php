<?php
// Include the database configuration file
include 'config.php';

// Check if the id parameter is set in the URL
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // Check if the form has been submitted
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // Get the updated data from the form
        $name = $_POST['name'];
        $email = $_POST['email'];
        $description = $_POST['description'];
        $best_male_solo = $_POST['best_male_solo'];
        $best_female_solo = $_POST['best_female_solo'];
        $best_live_performance = $_POST['best_live_performance'];
        $fav_vocal_performance = $_POST['fav_vocal_performance'];

        // Update the vote in the database
        $update_sql = "UPDATE votes SET 
            name = ?, 
            email = ?, 
            description = ?, 
            best_male_solo = ?, 
            best_female_solo = ?, 
            best_live_performance = ?, 
            fav_vocal_performance = ? 
            WHERE id = ?";

        $stmt = $conn->prepare($update_sql);
        $stmt->bind_param("sssssssi", $name, $email, $description, $best_male_solo, $best_female_solo, $best_live_performance, $fav_vocal_performance, $id);

        if ($stmt->execute()) {
            echo "<script>
                alert('Vote updated successfully.');
                window.location.href = '../MA/vote.php';
              </script>";
            exit;
        } else {
            echo "Error updating vote: " . $stmt->error;
        }
    }
} else {
    echo "Invalid request.";
    exit;
}

$conn->close();
?>
