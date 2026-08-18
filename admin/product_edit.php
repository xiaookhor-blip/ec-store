<?php
/**
 * Edit Product Page
 */

require_once __DIR__ . '/../includes/functions.php';
requireAdmin();

$pageTitle = 'Edit Product';
$pageClass = 'product-edit';
$error = '';
$success = '';

$product_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($product_id <= 0) {
    header('Location: ' . BASE_PATH . '/admin/products.php');
    exit;
}

// Get all categories
$conn = getDBConnection();
$categories = $conn->query("SELECT * FROM categories ORDER BY name")->fetch_all(MYSQLI_ASSOC);

// Get product information
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $product_id);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$product) {
    closeDBConnection($conn);
    header('Location: ' . BASE_PATH . '/admin/products.php');
    exit;
}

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
        $image = $product['image']; // Keep original image
        
        // Handle new image upload
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $uploadResult = uploadProductImage($_FILES['image'], $product_id);
            if ($uploadResult['success']) {
                // Delete old image
                if ($image) {
                    $oldImagePath = __DIR__ . '/../assets/images/products/' . $image;
                    if (file_exists($oldImagePath)) {
                        unlink($oldImagePath);
                    }
                }
                $image = $uploadResult['filename'];
            } else {
                $error = $uploadResult['message'];
            }
        }
        
        if (empty($error)) {
            // Update product
            $stmt = $conn->prepare("
                UPDATE products 
                SET category_id = ?, name = ?, description = ?, price = ?, stock = ?, image = ? 
                WHERE id = ?
            ");
            $stmt->bind_param("issdisi", $category_id, $name, $description, $price, $stock, $image, $product_id);
            
            if ($stmt->execute()) {
                $success = 'Product updated successfully!';
                $stmt->close();
                
                // Re-fetch product information
                $stmt2 = $conn->prepare("SELECT * FROM products WHERE id = ?");
                $stmt2->bind_param("i", $product_id);
                $stmt2->execute();
                $product = $stmt2->get_result()->fetch_assoc();
                $stmt2->close();
            } else {
                $error = 'Update failed, please try again';
                $stmt->close();
            }
        }
    }
}

closeDBConnection($conn);

include __DIR__ . '/../includes/admin_header.php';
?>

<main class="admin-main">
    <div class="container">
        <div class="admin-page-header">
            <h1>Edit Product</h1>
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
                       value="<?php echo escape($product['name']); ?>">
            </div>

            <div class="form-group">
                <label for="category_id">Category *</label>
                <select id="category_id" name="category_id" required>
                    <option value="">Please select a category</option>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?php echo $category['id']; ?>" 
                                <?php echo $product['category_id'] == $category['id'] ? 'selected' : ''; ?>>
                            <?php echo escape($category['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="price">Price *</label>
                <input type="number" id="price" name="price" step="0.01" min="0" required 
                       value="<?php echo $product['price']; ?>">
            </div>

            <div class="form-group">
                <label for="stock">Stock *</label>
                <input type="number" id="stock" name="stock" min="0" required 
                       value="<?php echo $product['stock']; ?>">
            </div>

            <div class="form-group">
                <label for="description">Product Description</label>
                <textarea id="description" name="description" rows="5"><?php echo escape($product['description']); ?></textarea>
            </div>

            <div class="form-group">
                <label>Current Image</label>
                <?php if ($product['image']): ?>
                    <div class="current-image">
                        <img src="<?php echo BASE_PATH; ?>/assets/images/products/<?php echo escape($product['image']); ?>" 
                             alt="Current Image" class="admin-thumbnail-large product-img">
                    </div>
                <?php else: ?>
                    <div class="current-image">
                        <img src="data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAwIiBoZWlnaHQ9IjIwMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iMjAwIiBoZWlnaHQ9IjIwMCIgZmlsbD0iI2Y4ZjlmYSIvPjx0ZXh0IHg9IjUwJSIgeT0iNTAlIiBmb250LWZhbWlseT0iQXJpYWwiIGZvbnQtc2l6ZT0iMTQiIGZpbGw9IiM2Yzc1N2QiIHRleHQtYW5jaG9yPSJtaWRkbGUiIGR5PSIuM2VtIj7lm77niYfliqDovb3lpLHotKU8L3RleHQ+PC9zdmc+" 
                             alt="No Image" 
                             class="admin-thumbnail-large product-img">
                    </div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="image">Change Image</label>
                <input type="file" id="image" name="image" accept="image/*">
                <small>Supports JPG, PNG, GIF formats, maximum 5MB (leave empty to keep current image)</small>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Update Product</button>
                <a href="<?php echo BASE_PATH; ?>/admin/products.php" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</main>

<?php include __DIR__ . '/../includes/admin_footer.php'; ?>
