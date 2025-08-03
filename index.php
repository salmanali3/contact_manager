<?php include('db.php'); ?>
<html>
<head>
    <title>Simple Contact Manager</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<h2>📇 Contact Manager</h2>

<form method="post" action="save_contact.php">
    <input type="text" name="name" placeholder="Full Name" required>
    <input type="text" name="phone" placeholder="Phone Number" required>
    <input type="email" name="email" placeholder="Email Address" required>
    <button type="submit">Save Contact</button>
</form>

<hr>

<h3>📒 Saved Contacts</h3>
<table>
<tr><th>Name</th><th>Phone</th><th>Email</th><th>Action</th></tr>
<?php
$res = $conn->query("SELECT * FROM contacts");
while ($row = $res->fetch_assoc()) {
    echo "<tr>
    <td>{$row['name']}</td>
    <td>{$row['phone']}</td>
    <td>{$row['email']}</td>
    <td><a href='delete_contact.php?id={$row['id']}'>Delete</a></td>
    </tr>";
}
?>
</table>
</body>
</html>
