<?php
include "db.php";

$keyword = $_GET['keyword'];

$result = $conn->query("SELECT * FROM registrations 
WHERE name LIKE '%$keyword%' 
OR email LIKE '%$keyword%' 
OR course LIKE '%$keyword%'");
?>

<h2>Search Results</h2>

<table border="1">
<tr>
    <th>Name</th>
    <th>Email</th>
</tr>

<?php while($row = $result->fetch_assoc()){ ?>
<tr>
    <td><?php echo $row['name']; ?></td>
    <td><?php echo $row['email']; ?></td>
</tr>
<?php } ?>

</table>

<br>
<a href="view.php">Back</a>