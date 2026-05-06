<?php
require_once 'db_config.php';

$pdo = getPDO();

// Delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $pdo->prepare("DELETE FROM products WHERE id=?")->execute([$id]);
}

// Fetch
$products = $pdo->query("SELECT * FROM products ORDER BY id DESC")->fetchAll();
?>

<h2>Products</h2>

<a href="add_product.php">Add New</a>

<table border="1" cellpadding="10">
<tr>
<th>ID</th><th>Name</th><th>Price</th><th>Stock</th><th>Action</th>
</tr>

<?php foreach ($products as $p): ?>
<tr>
<td><?= $p['id'] ?></td>
<td><?= e($p['name']) ?></td>
<td>₹<?= $p['price'] ?></td>
<td><?= $p['stock'] ?></td>
<td>
<a href="edit_product.php?id=<?= $p['id'] ?>">Edit</a> |
<a href="?delete=<?= $p['id'] ?>" onclick="return confirm('Delete?')">Delete</a>
</td>
</tr>
<?php endforeach; ?>

</table>