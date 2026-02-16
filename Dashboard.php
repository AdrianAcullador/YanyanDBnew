<?php
session_start();
include 'Database.php';
if (!isset($_SESSION['user_id'])) { header("Location: index.php"); exit; }

$result = $conn->query("SELECT c.*, g.name as group_name FROM customers c LEFT JOIN customer_groups g ON c.group_id = g.id");
?>
<!DOCTYPE html>
<html>
<head><link rel="stylesheet" href="style.css"></head>
<body>
    <nav><h1>Customer CMS</h1><a href="logout.php" style="color:#cbd5e1; text-decoration:none;">Logout</a></nav>
    <div class="container">
        <a href="create_customer.php" class="btn-add">+ New Customer</a>
        <table>
            <thead><tr><th>ID</th><th>Name</th><th>Group</th><th>Company</th><th>Phone</th><th>Email</th><th>Actions</th></tr></thead>
            <tbody>
                <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td>#<?php echo $row['id']; ?></td>
                    <td><strong><?php echo htmlspecialchars($row['name']); ?></strong></td>
                    <td><span class="badge"><?php echo htmlspecialchars($row['group_name']); ?></span></td>
                    <td><?php echo htmlspecialchars($row['company_name']); ?></td>
                    <td><?php echo htmlspecialchars($row['phone']); ?></td>
                    <td><?php echo htmlspecialchars($row['email']); ?></td>
                    <td>
                        <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn-edit">Edit</a>
                        <a href="delete.php?id=<?php echo $row['id']; ?>" class="btn-delete" onclick="return confirm('Delete?')">Delete</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>