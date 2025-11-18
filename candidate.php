<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Candidate Management</title>
    <link rel="stylesheet" href="style/candidate.css">
</head>
<body>

    <header>
        <h1>Candidate Management</h1>
        <nav id="nav1">
            <a href="admin.php">Home</a>
            <a href="vote.php">Voting</a>
            <a href="read_help.php">Support</a>
            <a href="candidate.php">Candidates</a>
        </nav>
    </header>

    <main>
        
        <button onclick="window.location.href='add_candidate.php'">Add Candidate</button>
        
        
        <h2>All Candidates</h2>
        <div class="candidate-list">
            <table border="1" cellpadding="10" cellspacing="0">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Date of Birth</th>
                        <th>Email</th>
                        <th>Contact</th>
                        <th>Description</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        include 'database/config.php';

                        // Fetch candidates
                        $sql = "SELECT * FROM candidates";
                        $result = $conn->query($sql);

                        if ($result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                echo "<tr>";
                                echo "<td>" . $row['name'] . "</td>";
                                echo "<td>" . $row['dob'] . "</td>";
                                echo "<td>" . $row['email'] . "</td>";
                                echo "<td>" . $row['contact'] . "</td>";
                                echo "<td>" . $row['description'] . "</td>";
                                echo "<td>
                                        <a href='edit_candidate.php?id=" . $row['id'] . "' class='btn-edit'><button class='edit_button'>Edit</button></a> 
                                        <a href='database/delete_candidate.php?id=" . $row['id'] . "' class='btn-delete' onclick='return confirm(\"Are you sure you want to delete this candidate?\");'><button class='delete_button'>Delete</button></a>
                                    </td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='6'>No candidates found.</td></tr>";
                        }

                        $conn->close();
                    ?>
                </tbody>
            </table>
        </div>

    </main>
</body>
</html>
