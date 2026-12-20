<?php
// player der list ekhane dekhai
include "db.php"; // connection ani

// password column ani nai, oita dekhabo na
$sql = "SELECT id, name, email, phone, sport, created_at FROM players ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>All Players - TurfGo</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body class="theme-player">
    <main class="content" style="max-width: 900px; margin: 40px auto;">
        <h1>All Players</h1>
        <p>
            <a href="registration.html" class="btn">Add New Player</a>
            <a href="dashboard.html" class="btn btn-outline">Back to Dashboard</a>
        </p>

        <section class="card">
            <?php if (mysqli_num_rows($result) == 0) { ?>
                <p>No players found. Register a player first.</p>
            <?php } else { ?>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Sport</th>
                            <th>Registered At</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = mysqli_fetch_assoc($result)) { // ekta ekta row print kori ?>
                            <tr>
                                <td><?php echo $row["id"]; ?></td>
                                <td><?php echo htmlspecialchars($row["name"]); ?></td>
                                <td><?php echo htmlspecialchars($row["email"]); ?></td>
                                <td><?php echo htmlspecialchars($row["phone"]); ?></td>
                                <td><?php echo htmlspecialchars($row["sport"]); ?></td>
                                <td><?php echo $row["created_at"]; ?></td>
                                <td>
                                    <!-- edit/delete e id pathai, oi row tai khulbe -->
                                    <a href="edit-player.php?id=<?php echo $row["id"]; ?>" class="btn btn-sm">Edit</a>
                                    <a href="delete-player.php?id=<?php echo $row["id"]; ?>" class="btn btn-sm btn-danger">Delete</a>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            <?php } ?>
        </section>
        <footer class="empty-state">&copy; 2026 TurfGo - Player Portal | Player part by JISAN AL BANNA</footer>
    </main>
</body>

</html>
<?php mysqli_close($conn); ?>
