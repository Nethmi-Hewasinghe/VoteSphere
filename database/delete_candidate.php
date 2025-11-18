<?php
include 'config.php';

// Check if ID is set in URL
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Prepare delete statement
    $stmt = $conn->prepare("DELETE FROM candidates WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        echo "<script>
                alert('Candidate deleted successfully.');
                window.location.href = '../candidate.php';
              </script>";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
} else {
    echo "Invalid request!";
}

$conn->close();
?>
