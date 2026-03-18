<?php include "db.php"; ?>

<h2>Active Students</h2>

<form method="GET" action="search.php">
    <input type="text" name="keyword" placeholder="Search...">
    <button type="submit">Search</button>
</form>

<br>

<table border="1">
<tr>
    <th>Name</th>
    <th>Email</th>
    <th>Actions</th>
</tr>

<?php
$result = $conn->query("SELECT * FROM registrations WHERE status='active'");

while($row = $result->fetch_assoc()){
?>
<tr>
    <td><?php echo $row['name']; ?></td>
    <td><?php echo $row['email']; ?></td>
    <td>
        <a href="edit.php?id=<?php echo $row['id']; ?>">Edit</a> |
        <a href="delete.php?id=<?php echo $row['id']; ?>">Delete</a>
    </td>
</tr>
<?php } ?>

</table>

<br>
<a href="recyclebin.php">Recycle Bin</a>