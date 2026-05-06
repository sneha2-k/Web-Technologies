<?php
// ============================================================
// Exercise 9 – Edit Product (Update)
// ============================================================

require_once 'db_config.php';
session_start();

// ---- Helper functions ----
function clean($v) {
    return htmlspecialchars(strip_tags(trim($v)));
}

function e($v) {
    return htmlspecialchars($v ?? '', ENT_QUOTES, 'UTF-8');
}

// ---- Get Product ID ----
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT)
   ?: filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    header('Location: products_list.php');
    exit;
}

$errors  = [];
$success = false;

// ---- Handle Form Submit ----
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name  = clean($_POST['name'] ?? '');
    $cat   = clean($_POST['category'] ?? '');
    $price = $_POST['price'] ?? '';
    $stock = $_POST['stock'] ?? '';
    $brand = clean($_POST['brand'] ?? '');
    $desc  = clean($_POST['description'] ?? '');
    $img   = clean($_POST['image_url'] ?? '');

    // Validation
    if (empty($name) || strlen($name) < 3)
        $errors['name'] = 'Product name required (min 3 chars).';

    if (empty($cat))
        $errors['category'] = 'Category is required.';

    if (!is_numeric($price) || $price <= 0)
        $errors['price'] = 'Enter valid price > 0.';

    if (!ctype_digit($stock) || (int)$stock < 0)
        $errors['stock'] = 'Stock must be 0 or more.';

    if (empty($desc) || strlen($desc) < 10)
        $errors['description'] = 'Description required (min 10 chars).';

    if (!empty($img) && !filter_var($img, FILTER_VALIDATE_URL))
        $errors['image_url'] = 'Enter a valid URL.';

    // ---- Update DB ----
    if (empty($errors)) {
        try {
            $pdo = getPDO();

            $stmt = $pdo->prepare("
                UPDATE products 
                SET name = :n,
                    category = :c,
                    price = :p,
                    stock = :s,
                    brand = :b,
                    description = :d,
                    image_url = :i
                WHERE id = :id
            ");

            $stmt->execute([
                ':n'  => $name,
                ':c'  => $cat,
                ':p'  => (float)$price,
                ':s'  => (int)$stock,
                ':b'  => $brand,
                ':d'  => $desc,
                ':i'  => $img ?: 'https://via.placeholder.com/200x150?text=Product',
                ':id' => $id
            ]);

            $success = true;

        } catch (PDOException $e) {
            $errors['db'] = 'Database error: ' . $e->getMessage();
        }
    }
}

// ---- Load Product Data ----
try {
    $pdo = getPDO();

    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = :id");
    $stmt->execute([':id' => $id]);

    $p = $stmt->fetch();

    if (!$p) {
        header('Location: products_list.php');
        exit;
    }

} catch (PDOException $e) {
    die($e->getMessage());
}

// ---- Keep form values after error ----
$vals = ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($errors)) ? $_POST : $p;

$categories = ['Electronics','Accessories','Home','Clothing','Books','Sports','Beauty','Toys'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Product #<?= $id ?></title>

<style>
*{box-sizing:border-box;margin:0;padding:0;}
body{font-family:Verdana;background:#131921;color:#ddd;display:flex;flex-direction:column;min-height:100vh;}
header{background:#232f3e;padding:1rem 2rem;display:flex;gap:2rem;}
header h1{color:#ff9900;}
nav a{color:#ff9900;text-decoration:none;margin-left:1rem;}
main{flex:1;max-width:700px;margin:2rem auto;padding:0 1rem;}
.card{background:#232f3e;padding:2rem;border-radius:8px;}
h2{color:#ff9900;margin-bottom:1rem;}
.form-group{margin-bottom:1rem;}
label{display:block;color:#ff9900;font-size:.8rem;margin-bottom:.3rem;}
input,select,textarea{width:100%;padding:.6rem;background:#131921;border:1px solid #555;color:#eee;border-radius:5px;}
.field-error{color:#fca5a5;font-size:.75rem;}
.success-box{background:#1b5e20;padding:1rem;border-radius:6px;margin-bottom:1rem;color:#a5d6a7;}
.err-summary{background:#7f1d1d;padding:1rem;border-radius:6px;margin-bottom:1rem;}
.btn-row{display:flex;gap:1rem;}
button{background:#ff9900;color:#131921;padding:.7rem;border:none;border-radius:5px;font-weight:bold;cursor:pointer;}
a.btn{background:#374151;color:#ddd;padding:.7rem;border-radius:5px;text-decoration:none;text-align:center;}
</style>
</head>

<body>

<header>
<h1>🛒 Edit Product</h1>
<nav>
<a href="products_list.php">All Products</a>
<a href="add_product.php">Add New</a>
</nav>
</header>

<main>
<div class="card">

<h2>Edit Product #<?= $id ?>: <?= e($p['name']) ?></h2>

<?php if ($success): ?>
<div class="success-box">✅ Product updated successfully!</div>
<?php endif; ?>

<?php if (!empty($errors)): ?>
<div class="err-summary">
<ul>
<?php foreach($errors as $e): ?>
<li><?= e($e) ?></li>
<?php endforeach; ?>
</ul>
</div>
<?php endif; ?>

<form method="POST">

<input type="hidden" name="id" value="<?= $id ?>">

<div class="form-group">
<label>Name</label>
<input type="text" name="name" value="<?= e($vals['name']) ?>">
</div>

<div class="form-group">
<label>Category</label>
<select name="category">
<?php foreach($categories as $c): ?>
<option value="<?= $c ?>" <?= ($vals['category']===$c)?'selected':'' ?>>
<?= $c ?>
</option>
<?php endforeach; ?>
</select>
</div>

<div class="form-group">
<label>Price</label>
<input type="number" name="price" value="<?= e($vals['price']) ?>">
</div>

<div class="form-group">
<label>Stock</label>
<input type="number" name="stock" value="<?= e($vals['stock']) ?>">
</div>

<div class="form-group">
<label>Brand</label>
<input type="text" name="brand" value="<?= e($vals['brand']) ?>">
</div>

<div class="form-group">
<label>Description</label>
<textarea name="description"><?= e($vals['description']) ?></textarea>
</div>

<div class="form-group">
<label>Image URL</label>
<input type="text" name="image_url" value="<?= e($vals['image_url']) ?>">
</div>

<div class="btn-row">
<button type="submit">💾 Save</button>
<a href="products_list.php" class="btn">Cancel</a>
</div>

</form>

</div>
</main>

</body>
</html>