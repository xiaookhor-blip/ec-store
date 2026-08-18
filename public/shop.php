<?php
/**
 * Shop Page - Product Listing
 */

require_once __DIR__ . '/../includes/functions.php';

$pageTitle = 'Shop';
$pageClass = 'shop';

// Get category parameter
$category_id = isset($_GET['category']) ? intval($_GET['category']) : 0;
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$perPage = 12;
$offset = ($page - 1) * $perPage;

$conn = getDBConnection();

// Get all categories
$categories = $conn->query("SELECT * FROM categories ORDER BY name")->fetch_all(MYSQLI_ASSOC);

// Build query conditions
$where = ["p.stock > 0"];
$params = [];
$types = "";

if ($category_id > 0) {
    $where[] = "p.category_id = ?";
    $params[] = $category_id;
    $types .= "i";
}

if (!empty($search)) {
    $where[] = "(p.name LIKE ? OR p.description LIKE ?)";
    $searchParam = "%$search%";
    $params[] = $searchParam;
    $params[] = $searchParam;
    $types .= "ss";
}

$whereClause = implode(" AND ", $where);

// Get total count
$countQuery = "SELECT COUNT(*) as total FROM products p WHERE $whereClause";
$countStmt = $conn->prepare($countQuery);
if (!empty($params)) {
    $countStmt->bind_param($types, ...$params);
}
$countStmt->execute();
$totalProducts = $countStmt->get_result()->fetch_assoc()['total'];
$totalPages = ceil($totalProducts / $perPage);
$countStmt->close();

// Get product list
$query = "SELECT p.*, c.name as category_name 
          FROM products p 
          LEFT JOIN categories c ON p.category_id = c.id 
          WHERE $whereClause
          ORDER BY p.created_at DESC 
          LIMIT ? OFFSET ?";

$stmt = $conn->prepare($query);
$params[] = $perPage;
$params[] = $offset;
$types .= "ii";

if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$products = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();
closeDBConnection($conn);

include __DIR__ . '/../includes/header.php';
?>

<main class="main-content">
    <div class="container">
        <div class="shop-layout">
            <!-- Sidebar Filter -->
            <aside class="shop-sidebar">
                <div class="filter-section">
                    <h3>Categories</h3>
                    <ul class="category-list">
                        <li>
                            <a href="<?php echo BASE_PATH; ?>/public/shop.php" class="<?php echo $category_id == 0 ? 'active' : ''; ?>">
                                All Products
                            </a>
                        </li>
                        <?php foreach ($categories as $category): ?>
                            <li>
                                <a href="<?php echo BASE_PATH; ?>/public/shop.php?category=<?php echo $category['id']; ?>" 
                                   class="<?php echo $category_id == $category['id'] ? 'active' : ''; ?>">
                                    <?php echo escape($category['name']); ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </aside>

            <!-- Main Content Area -->
            <div class="shop-main">
                <!-- Search Bar -->
                <div class="shop-header">
                    <form method="GET" action="" class="search-form">
                        <input type="text" name="search" placeholder="Search products..." 
                               value="<?php echo escape($search); ?>">
                        <?php if ($category_id): ?>
                            <input type="hidden" name="category" value="<?php echo $category_id; ?>">
                        <?php endif; ?>
                        <button type="submit" class="btn btn-primary">Search</button>
                    </form>
                </div>

                <!-- Product List -->
                <div class="products-grid">
                    <?php if (empty($products)): ?>
                        <p class="no-results">No products found</p>
                    <?php else: ?>
                        <?php foreach ($products as $product): ?>
                            <div class="product-card">
                                <a href="<?php echo BASE_PATH; ?>/public/product.php?id=<?php echo $product['id']; ?>">
                                    <div class="product-image">
                                        <?php if ($product['image']): ?>
                                            <img src="<?php echo BASE_PATH; ?>/assets/images/products/<?php echo escape($product['image']); ?>" 
                                                 alt="<?php echo escape($product['name']); ?>"
                                                 class="product-img">
                                        <?php else: ?>
                                            <img src="data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAwIiBoZWlnaHQ9IjIwMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iMjAwIiBoZWlnaHQ9IjIwMCIgZmlsbD0iI2Y4ZjlmYSIvPjx0ZXh0IHg9IjUwJSIgeT0iNTAlIiBmb250LWZhbWlseT0iQXJpYWwiIGZvbnQtc2l6ZT0iMTQiIGZpbGw9IiM2Yzc1N2QiIHRleHQtYW5jaG9yPSJtaWRkbGUiIGR5PSIuM2VtIj7lm77niYfliqDovb3lpLHotKU8L3RleHQ+PC9zdmc+" 
                                                 alt="Product Image" 
                                                 class="product-img">
                                        <?php endif; ?>
                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name"><?php echo escape($product['name']); ?></h3>
                                        <p class="product-category"><?php echo escape($product['category_name']); ?></p>
                                        <p class="product-price"><?php echo formatPrice($product['price']); ?></p>
                                        <?php if ($product['stock'] <= 0): ?>
                                            <span class="stock-badge out-of-stock">Out of Stock</span>
                                        <?php endif; ?>
                                    </div>
                                </a>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <!-- Pagination -->
                <?php if ($totalPages > 1): ?>
                    <div class="pagination">
                        <?php
                        $queryParams = $_GET;
                        unset($queryParams['page']);
                        $baseUrl = '/public/shop.php?' . http_build_query($queryParams) . '&page=';
                        ?>
                        
                        <?php if ($page > 1): ?>
                            <a href="<?php echo $baseUrl . ($page - 1); ?>" class="page-link">Previous</a>
                        <?php endif; ?>
                        
                        <?php for ($i = max(1, $page - 2); $i <= min($totalPages, $page + 2); $i++): ?>
                            <a href="<?php echo $baseUrl . $i; ?>" 
                               class="page-link <?php echo $i == $page ? 'active' : ''; ?>">
                                <?php echo $i; ?>
                            </a>
                        <?php endfor; ?>
                        
                        <?php if ($page < $totalPages): ?>
                            <a href="<?php echo $baseUrl . ($page + 1); ?>" class="page-link">Next</a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>

