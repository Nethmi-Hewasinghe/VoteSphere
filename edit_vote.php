<?php
// Include the database configuration file
include 'config.php';

// Check if the id parameter is set in the URL
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // Fetch the vote data for the specific id
    $sql = "SELECT * FROM votes WHERE id = $id";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
    } else {
        echo "Vote not found.";
        exit;
    }
} else {
    echo "Invalid request.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Vote</title>
    <link rel="stylesheet" href="style/edit_vote.css">
</head>
<body>

<header>
    <h1>Edit Vote</h1>
    
</header>

<main>
    <form action="update_vote.php?id=<?php echo $id; ?>" method="POST" enctype="multipart/form-data">
        <label for="name">Name:</label>
        <input type="text" name="name" value="<?php echo htmlspecialchars($row['name']); ?>" required>

        <label for="email">Email:</label>
        <input type="email" name="email" value="<?php echo htmlspecialchars($row['email']); ?>" required>

        <label for="description">Description (Optional):</label>
        <textarea name="description" rows="4"><?php echo htmlspecialchars($row['description']); ?></textarea>

        <!-- Dropdown 1: Best Male Solo Singer -->
        <label for="best_male_solo">Best Male Solo Singer:</label>
        <select name="best_male_solo" id="best_male_solo" required>
            <option value="">Select a Male Solo Singer</option>
            <option value="singer1" <?php echo ($row['best_male_solo'] == 'singer1') ? 'selected' : ''; ?>>Singer 1</option>
            <option value="singer2" <?php echo ($row['best_male_solo'] == 'singer2') ? 'selected' : ''; ?>>Singer 2</option>
            <option value="singer3" <?php echo ($row['best_male_solo'] == 'singer3') ? 'selected' : ''; ?>>Singer 3</option>
            <option value="singer4" <?php echo ($row['best_male_solo'] == 'singer4') ? 'selected' : ''; ?>>Singer 4</option>
        </select>

        <!-- Dropdown 2: Best Female Solo Singer -->
        <label for="best_female_solo">Best Female Solo Singer:</label>
        <select name="best_female_solo" id="best_female_solo" required>
            <option value="">Select a Female Solo Singer</option>
            <option value="singer1" <?php echo ($row['best_female_solo'] == 'singer1') ? 'selected' : ''; ?>>Singer 1</option>
            <option value="singer2" <?php echo ($row['best_female_solo'] == 'singer2') ? 'selected' : ''; ?>>Singer 2</option>
            <option value="singer3" <?php echo ($row['best_female_solo'] == 'singer3') ? 'selected' : ''; ?>>Singer 3</option>
            <option value="singer4" <?php echo ($row['best_female_solo'] == 'singer4') ? 'selected' : ''; ?>>Singer 4</option>
        </select>

        <!-- Dropdown 3: Best Live Performance -->
        <label for="best_live_performance">Best Live Performance:</label>
        <select name="best_live_performance" id="best_live_performance" required>
            <option value="">Select a Live Performance</option>
            <option value="performance1" <?php echo ($row['best_live_performance'] == 'performance1') ? 'selected' : ''; ?>>Performance 1</option>
            <option value="performance2" <?php echo ($row['best_live_performance'] == 'performance2') ? 'selected' : ''; ?>>Performance 2</option>
            <option value="performance3" <?php echo ($row['best_live_performance'] == 'performance3') ? 'selected' : ''; ?>>Performance 3</option>
            <option value="performance4" <?php echo ($row['best_live_performance'] == 'performance4') ? 'selected' : ''; ?>>Performance 4</option>
        </select>

        <!-- Dropdown 4: Favorite Vocal Performance of the Year -->
        <label for="fav_vocal_performance">Favorite Vocal Performance of the Year:</label>
        <select name="fav_vocal_performance" id="fav_vocal_performance" required>
            <option value="">Select a Vocal Performance</option>
            <option value="vocal1" <?php echo ($row['fav_vocal_performance'] == 'vocal1') ? 'selected' : ''; ?>>Vocal Performance 1</option>
            <option value="vocal2" <?php echo ($row['fav_vocal_performance'] == 'vocal2') ? 'selected' : ''; ?>>Vocal Performance 2</option>
            <option value="vocal3" <?php echo ($row['fav_vocal_performance'] == 'vocal3') ? 'selected' : ''; ?>>Vocal Performance 3</option>
            <option value="vocal4" <?php echo ($row['fav_vocal_performance'] == 'vocal4') ? 'selected' : ''; ?>>Vocal Performance 4</option>
        </select>

        <button type="submit">Update Vote</button>
    </form>
</main>

</body>
</html>

<?php
$conn->close();
?>
