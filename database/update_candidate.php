<?php
include 'config.php';

// Check if ID is set in URL
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Fetch candidate data based on ID
    $stmt = $conn->prepare("SELECT * FROM candidates WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $candidate = $result->fetch_assoc();
    $stmt->close();

    if (!$candidate) {
        echo "Candidate not found!";
        exit;
    }
} else {
    echo "Invalid request!";
    exit;
}

// Update candidate data if form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $dob = $_POST['dob'];
    $email = $_POST['email'];
    $contact = $_POST['contact'];
    $description = $_POST['description'];

    // Prepare update query
    $stmt = $conn->prepare("UPDATE candidates SET name = ?, dob = ?, email = ?, contact = ?, description = ? WHERE id = ?");
    $stmt->bind_param("sssssi", $name, $dob, $email, $contact, $description, $id);

    if ($stmt->execute()) {
        echo "<script>
                alert('Candidate updated successfully.');
                window.location.href = '../candidate.php';
              </script>";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}

$conn->close();
?>