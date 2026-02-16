<?php
session_start();
include 'Database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $stmt = $conn->prepare("INSERT INTO customers (group_id, name, company_name, phone, email) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("issss", $_POST['group_id'], $_POST['name'], $_POST['company'], $_POST['phone'], $_POST['email']);
    $stmt->execute();
    header("Location: Dashboard.php");
}
$groups = $conn->query("SELECT * FROM customer_groups");
?>
<!DOCTYPE html>
<html>
<head><link rel="stylesheet" href="style.css"></head>
<body>
    <div class="form-container">
        <h2>Add New Customer</h2>
        <form method="POST">
            <input type="text" name="name" placeholder="Full Name" required>
            <input type="text" name="company" placeholder="Company Name">
            <select name="group_id">
                <?php while($g = $groups->fetch_assoc()): ?>
                    <option value="<?php echo $g['id']; ?>"><?php echo $g['name']; ?></option>
                <?php endwhile; ?>
            </select>
            <input type="text" name="phone" placeholder="Phone Number">
            <input type="email" name="email" placeholder="Email Address">
            <button type="submit">Save Customer</button>
        </form>
    </div>
</body>
</html>