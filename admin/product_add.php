<?php
/**
 * Add Product Page
 */

require_once __DIR__ . '/../includes/functions.php';
requireAdmin();

$pageTitle = 'Add Product';
$pageClass = 'product-add';
$error = '';
$success = '';

// Get all categories
$conn = getDBConnection();
$categories = $conn->query("SELECT * FROM categories ORDER BY name")->fetch_all(MYSQLI_ASSOC);
closeDBConnection($conn);

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $category_id = intval($_POST['category_id'] ?? 0);
    $price = floatval($_POST['price'] ?? 0);
    $stock = intval($_POST['stock'] ?? 0);
    $description = trim($_POST['description'] ?? '');
    
    // Validate input
    if (empty($name)) {
        $error = 'Product name cannot be empty';
    } elseif ($category_id <= 0) {
        $error = 'Please select a category';
    } elseif ($price <= 0) {
        $error = 'Price must be greater than 0';
    } elseif ($stock < 0) {
        $error = 'Stock cannot be negative';
    } else {
        $conn = getDBConnection();
        
        // Handle image upload
        $image = null;
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $uploadResult = uploadProductImage($_FILES['image']);
            if ($uploadResult['success']) {
                $image = $uploadResult['filename'];
            } else {
                $error = $uploadResult['message'];
            }
        }
        
        if (empty($error)) {
            // Insert product
            $stmt = $conn->prepare("
                INSERT INTO products (category_id, name, description, price, stock, image) 
                VALUES (?, ?, ?, ?, ?, ?)
            ");
            $stmt->bind_param("issdis", $category_id, $name, $description, $price, $stock, $image);
            
            if ($stmt->execute()) {
                $success = 'Product added successfully!';
                // Clear form
                $_POST = [];
                $_FILES = [];
            } else {
                $error = 'Add failed, please try again';
            }
            
            $stmt->close();
        }
        
        closeDBConnection($conn);
    }
}

include __DIR__ . '/../includes/admin_header.php';
?>

<main class="admin-main">
    <div class="container">
        <div class="admin-page-header">
            <h1>Add Product</h1>
            <a href="<?php echo BASE_PATH; ?>/admin/products.php" class="btn btn-secondary">Back to Products</a>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo escape($error); ?></div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo escape($success); ?></div>
        <?php endif; ?>

        <form method="POST" action="" enctype="multipart/form-data" class="admin-form">
            <div class="form-group">
                <label for="name">Product Name *</label>
                <input type="text" id="name" name="name" required 
                       value="<?php echo escape($_POST['name'] ?? ''); ?>">
            </div>

            <div class="form-group">
                <label for="category_id">Category *</label>
                <select id="category_id" name="category_id" required>
                    <option value="">Please select a category</option>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?php echo $category['id']; ?>" 
                                <?php echo (isset($_POST['category_id']) && $_POST['category_id'] == $category['id']) ? 'selected' : ''; ?>>
                            <?php echo escape($category['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="price">Price *</label>
                <input type="number" id="price" name="price" step="0.01" min="0" required 
                       value="<?php echo escape($_POST['price'] ?? ''); ?>">
            </div>

            <div class="form-group">
                <label for="stock">Stock *</label>
                <input type="number" id="stock" name="stock" min="0" required 
                       value="<?php echo escape($_POST['stock'] ?? 0); ?>">
            </div>

            <div class="form-group">
                <label for="description">Product Description</label>
                <textarea id="description" name="description" rows="5"><?php echo escape($_POST['description'] ?? ''); ?></textarea>
            </div>

            <div class="form-group">
                <label for="image">Product Image</label>
                <input type="file" id="image" name="image" accept="image/*">
                <small>Supports JPG, PNG, GIF formats, maximum 5MB</small>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Add Product</button>
                <a href="<?php echo BASE_PATH; ?>/admin/products.php" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</main>

<?php include __DIR__ . '/../includes/admin_footer.php'; ?>
