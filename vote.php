<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vote Management</title>
    <link rel="stylesheet" href="style/candidate.css">
</head>
<body>

    <header>
        <h1>Vote Management</h1>
        <nav id="nav1">
            <a href="admin.php">Home</a>
            <a href="vote.php">Voting</a>
            <a href="read_help.php">Support</a>
            <a href="candidate.php">Candidates</a>
        </nav>
    </header>

    <main>
        <h2>All Votes</h2>
        <div class="candidate-list">
            <table border="1" cellpadding="10" cellspacing="0">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Description</th>
                        <th>Best Male Solo Singer</th>
                        <th>Best Female Solo Singer</th>
                        <th>Best Live Performance</th>
                        <th>Favorite Vocal Performance</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        include 'config.php';

                        // Fetch votes
                        $sql = "SELECT * FROM votes";
                        $result = $conn->query($sql);

                        if ($result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                echo "<tr>";
                                echo "<td>" . htmlspecialchars($row['name']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['email']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['description']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['best_male_solo']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['best_female_solo']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['best_live_performance']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['fav_vocal_performance']) . "</td>";
                                echo "<td>
                                        <a href='edit_vote.php?id=" . $row['id'] . "' class='btn-edit'><button class='edit_button'>Edit</button></a> 
                                        <a href='delete_vote.php?id=" . $row['id'] . "' class='btn-delete' onclick='return confirm(\"Are you sure you want to delete this vote?\");'><button class='delete_button'>Delete</button></a>
                                    </td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='8'>No votes found.</td></tr>";
                        }

                        $conn->close();
                    ?>
                </tbody>
            </table>
        </div>

    </main>
</body>
</html>
