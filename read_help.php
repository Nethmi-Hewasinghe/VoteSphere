<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Read Messages</title>
    <link rel="stylesheet" href="Style/read_help.css">
    <script src="JS/read_help.js" defer></script>
</head>
<body>
    <header>
        <h1>View Messages</h1>
    </header>
    <main>
        <div class="table-container">
            <table id="messageTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Full Name</th>
                        <th>Email</th>
                        <th>Subject</th>
                        <th>Message</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="tableBody">
                    <?php
                        require 'config.php';
                        
                        
                        $sql = "SELECT * FROM message";
                        $result = $conn->query($sql);

                        if ($result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                echo "<tr data-id='" . $row['id'] . "'>";
                                echo "<td>" . $row['id'] . "</td>";
                                echo "<td>" . $row['name'] . "</td>";
                                echo "<td>" . $row['email'] . "</td>";
                                echo "<td>" . $row['subject'] . "</td>";
                                echo "<td>" . $row['message'] . "</td>";
                                echo "<td>
                                        <button class='edit-button' style='background-color: green; color: white; border: none; padding: 10px 20px; cursor: pointer;'> 
                                            <a href='Edit form_help.php?id=" . $row['id'] . "' class='edit-btn' style='color: white;background-color: green; text-decoration: none;'>Edit</a>
                                        </button>
                                        <button style='border:none; padding:10px 15px' class='delete-btn' data-id='" . $row['id'] . "'>Delete</button>
                                    </td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='6'>No messages found.</td></tr>";
                        }

                        $conn->close();
                    ?>
                </tbody>
            </table>
        </div>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Delete button click event listener
            document.querySelectorAll('.delete-btn').forEach(button => {
                button.addEventListener('click', function () {
                    const messageId = this.getAttribute('data-id');

                    if (confirm('Are you sure you want to delete this message?')) {
                        // Send an AJAX request to delete the message
                        fetch(`delete_help.php?id=${messageId}`, { method: 'GET' })
                            .then(response => response.text())
                            .then(data => {
                                if (data === 'success') {
                                    // Remove the row from the table without reloading the page
                                    document.querySelector(`tr[data-id='${messageId}']`).remove();
                                } else {
                                    alert('Error deleting message.');
                                }
                            })
                            .catch(error => console.error('Error:', error));
                    }
                });
            });
        });
    </script>
</body>
</html>
