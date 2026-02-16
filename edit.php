<?php
session_start();
include 'Database.php';
if (!isset($_SESSION['user_id'])) { header("Location: index.php"); exit; }

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $stmt = $conn->prepare("UPDATE customers SET name=?, group_id=?, company_name=?, phone=?, email=? WHERE id=?");
    $stmt->bind_param("sisssi", $_POST['name'], $_POST['group_id'], $_POST['company'], $_POST['phone'], $_POST['email'], $_POST['id']);
    $stmt->execute();
    header("Location: Dashboard.php");
}

$id = $_GET['id'];
$data = $conn->query("SELECT * FROM customers WHERE id = $id")->fetch_assoc();
$groups = $conn->query("SELECT * FROM customer_groups");
?>
<!DOCTYPE html>
<html>
<head><link rel="stylesheet" href="style.css"></head>
<body>
    <div class="form-container">
        <h2>Edit Customer</h2>
        <form method="POST">
            <input type="hidden" name="id" value="<?php echo $data['id']; ?>">
            <label>Full Name</label><input type="text" name="name" value="<?php echo $data['name']; ?>" required>
            <label>Company</label><input type="text" name="company" value="<?php echo $data['company_name']; ?>">
            <label>Group</label>
            <select name="group_id">
                <?php while($g = $groups->fetch_assoc()): ?>
                    <option value="<?php echo $g['id']; ?>" <?php if($g['id']==$data['group_id']) echo 'selected'; ?>><?php echo $g['name']; ?></option>
                <?php endwhile; ?>
            </select>
            <label>Phone</label><input type="text" name="phone" value="<?php echo $data['phone']; ?>">
            <label>Email</label><input type="email" name="email" value="<?php echo $data['email']; ?>">
            <button type="submit">Update Information</button>
        </form>
    </div>
</body>
</html>