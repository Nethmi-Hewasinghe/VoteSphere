<?php
include 'database/config.php';

// Check if ID is set in the URL
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Prepare the query to fetch candidate data by ID
    $stmt = $conn->prepare("SELECT * FROM candidates WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $candidate = $result->fetch_assoc();
    $stmt->close();

    // Check if candidate data exists
    if (!$candidate) {
        echo "Candidate not found!";
        exit;
    }
} else {
    echo "Invalid request!";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Candidate</title>
    <link rel="stylesheet" href="style/add_candidate.css">
</head>
<body>
    <h2>Edit Candidate</h2>
    <form method="POST" action="database/update_candidate.php?id=<?php echo $id; ?>" enctype="multipart/form-data">
        <label for="name">Name:</label>
        <input type="text" name="name" value="<?php echo htmlspecialchars($candidate['name']); ?>" required><br>

        <label for="dob">Date of Birth:</label>
        <input type="date" name="dob" value="<?php echo $candidate['dob']; ?>" required><br>

        <label for="email">Email:</label>
        <input type="email" name="email" value="<?php echo htmlspecialchars($candidate['email']); ?>" required><br>

        <label for="contact">Contact:</label>
        <input type="text" name="contact" value="<?php echo htmlspecialchars($candidate['contact']); ?>" required><br>

        <label for="description">Description:</label>
        <textarea name="description"><?php echo htmlspecialchars($candidate['description']); ?></textarea><br>

        <button type="submit">Update Candidate</button>
    </form>
</body>
</html>
