<?php
// Include the database configuration file
include 'config.php';

// Check if the id parameter is set in the URL
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // Prepare the delete statement
    $delete_sql = "DELETE FROM votes WHERE id = ?";
    
    if ($stmt = $conn->prepare($delete_sql)) {
        // Bind the id parameter to the prepared statement
        $stmt->bind_param("i", $id);
        
        // Execute the statement
        if ($stmt->execute()) {
            echo "<script>
                alert('Vote Deleted successfully.');
                window.location.href = '../MA/vote.php';
              </script>";
            exit;
            exit;
        } else {
            echo "Error deleting vote: " . $stmt->error;
        }
        
        // Close the statement
        $stmt->close();
    } else {
        echo "Error preparing statement: " . $conn->error;
    }
} else {
    echo "Invalid request.";
}

// Close the database connection
$conn->close();
?>
