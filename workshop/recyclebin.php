<?php include "db.php"; ?>

<h2>Recycle Bin</h2>

<table border="1">
<tr>
    <th>Name</th>
    <th>Email</th>
    <th>Actions</th>
</tr>

<?php
$result = $conn->query("SELECT * FROM registrations WHERE status='deleted'");

while($row = $result->fetch_assoc()){
?>
<tr>
    <td><?php echo $row['name']; ?></td>
    <td><?php echo $row['email']; ?></td>
    <td>
        <a href="restore.php?id=<?php echo $row['id']; ?>">Restore</a> |
        <a href="permanent_delete.php?id=<?php echo $row['id']; ?>">Delete Permanently</a>
    </td>
</tr>
<?php } ?>

</table>