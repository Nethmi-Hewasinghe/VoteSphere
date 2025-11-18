<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Candidate</title>
    <link rel="stylesheet" href="style/add_candidate.css">

</head>
<body>
    <header>
        <h1>Add New Candidate</h1>
    </header>

    <main>
        
        <form action="database/store_candidate.php" method="POST" enctype="multipart/form-data">
            <label for="name">Name:</label>
            <input type="text" name="name" required>
            
            <label for="dob">Date of Birth:</label>
            <input type="date" name="dob" required>
            
            <label for="email">Email:</label>
            <input type="email" name="email" required>
            
            <label for="contact">Contact Number:</label>
            <input type="text" name="contact" required>
            
            <label for="description">Description (Optional):</label>
            <textarea name="description" rows="4"></textarea>
            
            <button type="submit">Add Candidate</button>
        </form>
</body>
</html>
