<?php
require_once 'db_config.php';
session_start();

// ---- Helper ----
function e($v) {
    return htmlspecialchars($v ?? '', ENT_QUOTES, 'UTF-8');
}

// ---- Get ID ----
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT)
   ?: filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    header('Location: products_list.php');
    exit;
}

$errors  = [];
$success = false;

// ---- Handle POST ----
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // ✅ RAW input (NO clean here)
    $name  = trim($_POST['name'] ?? '');
    $cat   = trim($_POST['category'] ?? '');
    $price = $_POST['price'] ?? '';
    $stock = $_POST['stock'] ?? '';
    $brand = trim($_POST['brand'] ?? '');
    $desc  = trim($_POST['description'] ?? '');
    $img   = trim($_POST['image_url'] ?? '');

    // Validation
    if (empty($name) || strlen($name) < 3)
        $errors['name'] = 'Product name required (min 3 chars).';

    if (empty($cat))
        $errors['category'] = 'Category required.';

    if (!is_numeric($price) || $price <= 0)
        $errors['price'] = 'Invalid price.';

    if (!ctype_digit($stock) || (int)$stock < 0)
        $errors['stock'] = 'Invalid stock.';

    if (empty($desc) || strlen($desc) < 10)
        $errors['description'] = 'Description too short.';

    if (!empty($img) && !filter_var($img, FILTER_VALIDATE_URL))
        $errors['image_url'] = 'Invalid image URL.';

    // ---- Update ----
    if (empty($errors)) {
        try {
            $pdo = getPDO();

            $stmt = $pdo->prepare("
                UPDATE products 
                SET name=?, category=?, price=?, stock=?, brand=?, description=?, image_url=?
                WHERE id=?
            ");

            $stmt->execute([
                $name,
                $cat,
                (float)$price,
                (int)$stock,
                $brand,
                $desc,
                $img ?: 'https://via.placeholder.com/200x150?text=Product',
                $id
            ]);

            // ✅ Prevent resubmission
            header("Location: edit_product.php?id=$id&updated=1");
            exit;

        } catch (PDOException $e) {
            $errors['db'] = $e->getMessage();
        }
    }
}

// ---- Load Product ----
$pdo = getPDO();
$stmt = $pdo->prepare("SELECT * FROM products WHERE id=?");
$stmt->execute([$id]);
$p = $stmt->fetch();

if (!$p) {
    header('Location: products_list.php');
    exit;
}

// Values
$vals = ($_SERVER['REQUEST_METHOD']==='POST' && $errors) ? $_POST : $p;

$categories = ['Electronics','Accessories','Home','Clothing','Books','Sports','Beauty','Toys'];
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Product</title>
<style>
body{font-family:Verdana;background:#131921;color:#ddd}
.card{max-width:700px;margin:2rem auto;background:#232f3e;padding:2rem;border-radius:8px}
input,select,textarea{width:100%;padding:.6rem;margin:.5rem 0;background:#131921;color:#fff;border:1px solid #555}
button{background:#ff9900;padding:.7rem;border:none}
.err{color:#fca5a5}
.success{color:#4caf50}
</style>
</head>

<body>

<div class="card">

<h2>Edit Product: <?= e($p['name']) ?></h2>

<?php if (isset($_GET['updated'])): ?>
<p class="success">✅ Updated successfully!</p>
<?php endif; ?>

<?php foreach($errors as $e): ?>
<p class="err"><?= e($e) ?></p>
<?php endforeach; ?>

<form method="POST">

<input type="hidden" name="id" value="<?= $id ?>">

<input name="name" value="<?= e($vals['name']) ?>" required>
<select name="category" required>
<?php foreach($categories as $c): ?>
<option <?= ($vals['category']===$c)?'selected':'' ?>><?= $c ?></option>
<?php endforeach; ?>
</select>

<input type="number" name="price" value="<?= e($vals['price']) ?>" min="0" step="0.01" required>
<input type="number" name="stock" value="<?= e($vals['stock']) ?>" min="0" required>

<input name="brand" value="<?= e($vals['brand']) ?>">
<textarea name="description" required><?= e($vals['description']) ?></textarea>

<input name="image_url" value="<?= e($vals['image_url']) ?>">

<button type="submit">Save</button>

</form>

</div>

</body>
</html>
