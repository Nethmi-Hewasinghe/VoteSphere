<?php
    require 'config.php';


    if (isset($_GET['id'])) {
        $id = $_GET['id'];

    
        $sql = "SELECT * FROM message WHERE id = $id";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
        } else {
            echo "No record found.";
    
        }
    } else {
        echo "Invalid request.";
        
    }

    $conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Form</title>
    <link rel="stylesheet" href="Style/Edit form_help.css">
</head>
<body>
    <fieldset>
        <div class="container">
            <h2>Edit Form</h2>
            <form method="post" action="update_help.php">

                <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

                <div class="form-group">
                    <label for="firstName">Full Name:</label>
                    <div class="name-group">
                        <input type="text" id="firstName" name="firstName" value="<?php echo $row['name']; ?>" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="email">E-mail:</label>
                    <input type="email" id="email" name="email" value="<?php echo $row['email']; ?>" required>
                </div>

                <div class="form-group">
                    <label for="subject">Subject:</label>
                    <input type="text" id="subject" name="subject" value="<?php echo $row['subject']; ?>" required>
                </div>

                <div class="form-group">
                    <label for="message">Message:</label>
                    <textarea name="message" rows="5" required><?php echo $row['message']; ?></textarea>
                </div>

                <button type="submit" class="submit-btn">Update</button>
            </form>
        </div>
    </fieldset>
</body>
</html>
