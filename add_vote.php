<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Vote</title>
    <link rel="stylesheet" href="style/add_vote.css">

</head>
<body>
    <header>
        <h1>Add Vote</h1>
    </header>

    <main>
        
        <form action="database/store_vote.php" method="POST" enctype="multipart/form-data">
            <label for="name">Name:</label>
            <input type="text" name="name" required>
            
            <label for="email">Email:</label>
            <input type="email" name="email" required>

            
            <label for="description">Description (Optional):</label>
            <textarea name="description" rows="4"></textarea>
            
            <!-- Dropdown 1: Best Male Solo Singer -->
            <label for="best_male_solo">Best Male Solo Singer:</label>
            <select name="best_male_solo" id="best_male_solo" required>
                <option value="">Select a Male Solo Singer</option>
                <option value="singer1">Singer 1</option>
                <option value="singer2">Singer 2</option>
                <option value="singer3">Singer 3</option>
                <option value="singer4">Singer 4</option>
            </select>

            <!-- Dropdown 2: Best Female Solo Singer -->
            <label for="best_female_solo">Best Female Solo Singer:</label>
            <select name="best_female_solo" id="best_female_solo" required>
                <option value="">Select a Female Solo Singer</option>
                <option value="singer1">Singer 1</option>
                <option value="singer2">Singer 2</option>
                <option value="singer3">Singer 3</option>
                <option value="singer4">Singer 4</option>
            </select>

            <!-- Dropdown 3: Best Live Performance -->
            <label for="best_live_performance">Best Live Performance:</label>
            <select name="best_live_performance" id="best_live_performance" required>
                <option value="">Select a Live Performance</option>
                <option value="performance1">Performance 1</option>
                <option value="performance2">Performance 2</option>
                <option value="performance3">Performance 3</option>
                <option value="performance4">Performance 4</option>
            </select>

            <!-- Dropdown 4: Favorite Vocal Performance of the Year -->
            <label for="fav_vocal_performance">Favorite Vocal Performance of the Year:</label>
            <select name="fav_vocal_performance" id="fav_vocal_performance" required>
                <option value="">Select a Vocal Performance</option>
                <option value="vocal1">Vocal Performance 1</option>
                <option value="vocal2">Vocal Performance 2</option>
                <option value="vocal3">Vocal Performance 3</option>
                <option value="vocal4">Vocal Performance 4</option>
            </select>
            <button type="submit">Add Vote</button>
        </form>
</body>
</html>
