<?php
// ============================================================
// Exercise 9 – Add Product (Create)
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

$errors  = [];
$success = false;
$msg     = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name  = clean($_POST['name'] ?? '');
    $cat   = clean($_POST['category'] ?? '');
    $price = $_POST['price'] ?? '';
    $stock = $_POST['stock'] ?? '';
    $brand = clean($_POST['brand'] ?? '');
    $desc  = clean($_POST['description'] ?? '');
    $img   = clean($_POST['image_url'] ?? '');

    // ---- Validation ----
    if (empty($name))
        $errors['name'] = 'Product name is required.';
    elseif (strlen($name) < 3)
        $errors['name'] = 'Name must be at least 3 characters.';

    if (empty($cat))
        $errors['category'] = 'Category is required.';

    if (!is_numeric($price) || $price <= 0)
        $errors['price'] = 'Enter a valid positive price.';

    if (!ctype_digit($stock) || (int)$stock < 0)
        $errors['stock'] = 'Stock must be a non-negative integer.';

    if (empty($desc))
        $errors['description'] = 'Description is required.';
    elseif (strlen($desc) < 10)
        $errors['description'] = 'Description must be at least 10 characters.';

    if (!empty($img) && !filter_var($img, FILTER_VALIDATE_URL))
        $errors['image_url'] = 'Enter a valid URL or leave blank.';

    // ---- Insert into DB ----
    if (empty($errors)) {
        try {
            $pdo  = getPDO();
            $stmt = $pdo->prepare(
                "INSERT INTO products (name, category, price, stock, brand, description, image_url)
                 VALUES (:name, :category, :price, :stock, :brand, :description, :image_url)"
            );
            $stmt->execute([
                ':name'        => $name,
                ':category'    => $cat,
                ':price'       => (float)$price,
                ':stock'       => (int)$stock,
                ':brand'       => $brand,
                ':description' => $desc,
                ':image_url'   => $img ?: 'https://via.placeholder.com/200x150?text=Product',
            ]);

            $insertId = $pdo->lastInsertId();
            $success  = true;
            $msg = "Product #{$insertId} '{$name}' added successfully!";
        } catch (PDOException $e) {
            $errors['db'] = 'Database error: ' . $e->getMessage();
        }
    }
}

$categories = ['Electronics','Accessories','Home','Clothing','Books','Sports','Beauty','Toys'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Add Product | Exercise 9</title>

<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0;}
body{font-family:Verdana,sans-serif;background:#131921;color:#ddd;min-height:100vh;display:flex;flex-direction:column;}
header{background:#232f3e;padding:1rem 2rem;display:flex;gap:2rem;flex-wrap:wrap;}
header h1{color:#ff9900;}
nav a{color:#ff9900;text-decoration:none;margin-left:1rem;font-size:.85rem;}
main{flex:1;max-width:700px;margin:2rem auto;padding:0 1rem;}
.card{background:#232f3e;border-radius:8px;padding:2rem;}
h2{color:#ff9900;margin-bottom:1.5rem;}

.success-box{background:#1b5e20;padding:1rem;border-radius:6px;margin-bottom:1rem;}
.success-box p{color:#a5d6a7;}

.err-summary{background:#7f1d1d;padding:1rem;border-radius:6px;margin-bottom:1rem;}
.err-summary li{color:#fca5a5;}

.form-row{display:grid;grid-template-columns:1fr 1fr;gap:1rem;}
.form-group{margin-bottom:1rem;}
label{color:#ff9900;font-size:.82rem;}
input,select,textarea{
    width:100%;padding:.6rem;background:#131921;border:1px solid #555;
    border-radius:5px;color:#eee;
}
.field-error{color:#fca5a5;font-size:.76rem;}

button{
    background:#ff9900;color:#131921;border:none;padding:.7rem;
    border-radius:5px;font-weight:bold;width:100%;cursor:pointer;
}
button:hover{background:#e68a00;}

footer{text-align:center;padding:.8rem;background:#232f3e;color:#666;}
</style>
</head>

<body>

<header>
    <h1>🛒 ShopZone – Product Manager</h1>
    <nav>
        <a href="products_list.php">All Products</a>
        <a href="add_product.php">➕ Add Product</a>
        <a href="setup_db.php">Setup DB</a>
    </nav>
</header>

<main>
<div class="card">
    <h2>➕ Add New Product</h2>

    <?php if ($success): ?>
        <div class="success-box">
            <p>✅ <?= $msg ?></p>
        </div>
    <?php endif; ?>

    <?php if (!empty($errors)): ?>
        <div class="err-summary">
            <ul>
                <?php foreach($errors as $e): ?>
                    <li><?= $e ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST">
        <div class="form-group">
            <label>Product Name *</label>
            <input type="text" name="name" value="<?= e($_POST['name'] ?? '') ?>" placeholder="Wireless Headphones">
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>Category *</label>
                <select name="category">
                    <option value="">-- Select --</option>
                    <?php foreach($categories as $c): ?>
                        <option value="<?= $c ?>" <?= (($_POST['category'] ?? '')==$c)?'selected':'' ?>><?= $c ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Brand</label>
                <input type="text" name="brand" value="<?= e($_POST['brand'] ?? '') ?>" placeholder="Sony">
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>Price (₹) *</label>
                <input type="number" name="price" value="<?= e($_POST['price'] ?? '') ?>" placeholder="999" min="0" step="0.01">
            </div>

            <div class="form-group">
                <label>Stock *</label>
                <input type="number" name="stock" value="<?= e($_POST['stock'] ?? '') ?>" placeholder="50" min="0">
            </div>
        </div>

        <div class="form-group">
            <label>Description *</label>
            <textarea name="description" rows="4" placeholder="Product details..."><?= e($_POST['description'] ?? '') ?></textarea>
        </div>

        <div class="form-group">
            <label>Image URL</label>
            <input type="url" name="image_url" value="<?= e($_POST['image_url'] ?? '') ?>" placeholder="https://example.com/image.jpg">
        </div>

        <button type="submit">Add Product 📦</button>
    </form>
</div>
</main>

<footer>
    <p>Exercise 9 – PHP + MySQL CRUD</p>
</footer>

</body>
</html>