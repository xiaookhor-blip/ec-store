<?php
/**
 * Categories Management
 */

require_once __DIR__ . '/../includes/functions.php';
requireAdmin();

$pageTitle = 'Categories';
$pageClass = 'categories';
$error = '';
$success = '';

// Handle add category
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_category'])) {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    
    if (empty($name)) {
        $error = 'Category name cannot be empty';
    } else {
        $conn = getDBConnection();
        
        // Check if category name already exists
        $checkStmt = $conn->prepare("SELECT id FROM categories WHERE name = ?");
        $checkStmt->bind_param("s", $name);
        $checkStmt->execute();
        $existing = $checkStmt->get_result()->fetch_assoc();
        $checkStmt->close();
        
        if ($existing) {
            $error = 'Category name "' . escape($name) . '" already exists. Please choose a different name.';
        } else {
            $stmt = $conn->prepare("INSERT INTO categories (name, description) VALUES (?, ?)");
            $stmt->bind_param("ss", $name, $description);
            
            if ($stmt->execute()) {
                $success = 'Category added successfully';
                $_POST = [];
            } else {
                if ($conn->errno == 1062) {
                    $error = 'Category name "' . escape($name) . '" already exists. Please choose a different name.';
                } else {
                    $error = 'Add failed, please try again';
                }
            }
            
            $stmt->close();
        }
        
        closeDBConnection($conn);
    }
}

// Handle edit category
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_category'])) {
    $category_id = intval($_POST['category_id']);
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    
    if (empty($name)) {
        $error = 'Category name cannot be empty';
    } else {
        $conn = getDBConnection();
        
        // Check if category name already exists (excluding current category)
        $checkStmt = $conn->prepare("SELECT id FROM categories WHERE name = ? AND id != ?");
        $checkStmt->bind_param("si", $name, $category_id);
        $checkStmt->execute();
        $existing = $checkStmt->get_result()->fetch_assoc();
        $checkStmt->close();
        
        if ($existing) {
            $error = 'Category name "' . escape($name) . '" already exists. Please choose a different name.';
        } else {
            $stmt = $conn->prepare("UPDATE categories SET name = ?, description = ? WHERE id = ?");
            $stmt->bind_param("ssi", $name, $description, $category_id);
            
            if ($stmt->execute()) {
                $success = 'Category updated successfully';
            } else {
                if ($conn->errno == 1062) {
                    $error = 'Category name "' . escape($name) . '" already exists. Please choose a different name.';
                } else {
                    $error = 'Update failed, please try again';
                }
            }
            
            $stmt->close();
        }
        
        closeDBConnection($conn);
    }
}

// Handle batch delete
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['batch_delete'])) {
    $selected_ids = $_POST['selected_categories'] ?? [];
    
    if (empty($selected_ids)) {
        $error = 'Please select at least one category to delete';
    } else {
        $conn = getDBConnection();
        $deleted = 0;
        $failed = 0;
        $has_products = 0;
        
        foreach ($selected_ids as $category_id) {
            $category_id = intval($category_id);
            
            // Check if category has products
            $stmt = $conn->prepare("SELECT COUNT(*) as count FROM products WHERE category_id = ?");
            $stmt->bind_param("i", $category_id);
            $stmt->execute();
            $result = $stmt->get_result()->fetch_assoc();
            $stmt->close();
            
            if ($result['count'] > 0) {
                $has_products++;
            } else {
                $stmt = $conn->prepare("DELETE FROM categories WHERE id = ?");
                $stmt->bind_param("i", $category_id);
                
                if ($stmt->execute()) {
                    $deleted++;
                } else {
                    $failed++;
                }
                $stmt->close();
            }
        }
        
        closeDBConnection($conn);
        
        if ($deleted > 0) {
            $success = "Successfully deleted {$deleted} categor" . ($deleted > 1 ? 'ies' : 'y');
        }
        if ($has_products > 0) {
            $error = ($error ? $error . '. ' : '') . "{$has_products} categor" . ($has_products > 1 ? 'ies have' : 'y has') . " products and cannot be deleted";
        }
        if ($failed > 0) {
            $error = ($error ? $error . '. ' : '') . "Failed to delete {$failed} categor" . ($failed > 1 ? 'ies' : 'y');
        }
    }
}

// Handle batch edit
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['batch_edit'])) {
    $selected_ids = $_POST['selected_categories'] ?? [];
    $batch_name = trim($_POST['batch_name'] ?? '');
    $batch_description = trim($_POST['batch_description'] ?? '');
    
    if (empty($selected_ids)) {
        $error = 'Please select at least one category to edit';
    } elseif (empty($batch_name) && empty($batch_description)) {
        $error = 'Please provide at least a name or description to update';
    } else {
        $conn = getDBConnection();
        $updated = 0;
        $failed = 0;
        $duplicate_errors = 0;
        
        // If updating name, check for conflicts
        if (!empty($batch_name)) {
            // Check if name already exists outside of selected categories
            $placeholders = implode(',', array_fill(0, count($selected_ids), '?'));
            $types = str_repeat('i', count($selected_ids)) . 's';
            $params = array_merge(array_map('intval', $selected_ids), [$batch_name]);
            
            $checkStmt = $conn->prepare("SELECT id FROM categories WHERE name = ? AND id NOT IN ($placeholders)");
            $checkStmt->bind_param($types, ...$params);
            $checkStmt->execute();
            $nameExists = $checkStmt->get_result()->fetch_assoc();
            $checkStmt->close();
            
            if ($nameExists) {
                $error = 'Category name "' . escape($batch_name) . '" already exists. Please choose a different name.';
                closeDBConnection($conn);
            } else {
                // Proceed with batch update
                foreach ($selected_ids as $category_id) {
                    $category_id = intval($category_id);
                    
                    // If name is provided, update name; if description is provided, update description
                    if (!empty($batch_name) && !empty($batch_description)) {
                        $stmt = $conn->prepare("UPDATE categories SET name = ?, description = ? WHERE id = ?");
                        $stmt->bind_param("ssi", $batch_name, $batch_description, $category_id);
                    } elseif (!empty($batch_name)) {
                        $stmt = $conn->prepare("UPDATE categories SET name = ? WHERE id = ?");
                        $stmt->bind_param("si", $batch_name, $category_id);
                    } elseif (!empty($batch_description)) {
                        $stmt = $conn->prepare("UPDATE categories SET description = ? WHERE id = ?");
                        $stmt->bind_param("si", $batch_description, $category_id);
                    } else {
                        continue; // Skip if both are empty
                    }
                    
                    if ($stmt->execute()) {
                        $updated++;
                    } else {
                        if ($conn->errno == 1062) {
                            $duplicate_errors++;
                        } else {
                            $failed++;
                        }
                    }
                    $stmt->close();
                }
                
                closeDBConnection($conn);
                
                if ($updated > 0) {
                    $success = "Successfully updated {$updated} categor" . ($updated > 1 ? 'ies' : 'y');
                }
                if ($duplicate_errors > 0) {
                    $error = ($error ? $error . '. ' : '') . "{$duplicate_errors} categor" . ($duplicate_errors > 1 ? 'ies' : 'y') . " could not be updated due to duplicate name";
                }
                if ($failed > 0) {
                    $error = ($error ? $error . '. ' : '') . "Failed to update {$failed} categor" . ($failed > 1 ? 'ies' : 'y');
                }
            }
        } else {
            // Only updating description, no name conflict check needed
            foreach ($selected_ids as $category_id) {
                $category_id = intval($category_id);
                
                $stmt = $conn->prepare("UPDATE categories SET description = ? WHERE id = ?");
                $stmt->bind_param("si", $batch_description, $category_id);
                
                if ($stmt->execute()) {
                    $updated++;
                } else {
                    $failed++;
                }
                $stmt->close();
            }
            
            closeDBConnection($conn);
            
            if ($updated > 0) {
                $success = "Successfully updated {$updated} categor" . ($updated > 1 ? 'ies' : 'y');
            }
            if ($failed > 0) {
                $error = ($error ? $error . '. ' : '') . "Failed to update {$failed} categor" . ($failed > 1 ? 'ies' : 'y');
            }
        }
    }
}

// Handle delete category (single)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_category'])) {
    $category_id = intval($_POST['category_id']);
    
    $conn = getDBConnection();
    
    // Check if category has products
    $stmt = $conn->prepare("SELECT COUNT(*) as count FROM products WHERE category_id = ?");
    $stmt->bind_param("i", $category_id);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    
    if ($result['count'] > 0) {
        $error = 'This category has products and cannot be deleted';
    } else {
        $stmt = $conn->prepare("DELETE FROM categories WHERE id = ?");
        $stmt->bind_param("i", $category_id);
        
        if ($stmt->execute()) {
            $success = 'Category deleted successfully';
        } else {
            $error = 'Delete failed';
        }
        $stmt->close();
    }
    
    closeDBConnection($conn);
}

// Get all categories
$conn = getDBConnection();
$categories = $conn->query("
    SELECT c.*, COUNT(p.id) as product_count 
    FROM categories c 
    LEFT JOIN products p ON c.id = p.category_id 
    GROUP BY c.id 
    ORDER BY c.name
")->fetch_all(MYSQLI_ASSOC);
closeDBConnection($conn);

include __DIR__ . '/../includes/admin_header.php';
?>

<main class="admin-main">
    <div class="container">
        <h1>Categories</h1>

        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo escape($error); ?></div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo escape($success); ?></div>
        <?php endif; ?>

        <!-- Add Category Form -->
        <div class="admin-section">
            <h2>Add Category</h2>
            <form method="POST" action="" class="admin-form-inline">
                <div class="form-group">
                    <input type="text" name="name" placeholder="Category Name" required 
                           value="<?php echo escape($_POST['name'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <input type="text" name="description" placeholder="Category Description" 
                           value="<?php echo escape($_POST['description'] ?? ''); ?>">
                </div>
                <button type="submit" name="add_category" class="btn btn-primary">Add</button>
            </form>
        </div>

        <!-- Category List -->
        <div class="admin-section">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                <h2 style="margin: 0;">Category List</h2>
                <div id="batchActions" style="display: none;">
                    <button type="button" onclick="showBatchEditModal()" class="btn btn-secondary">Batch Edit</button>
                    <button type="button" onclick="confirmBatchDelete()" class="btn btn-danger">Batch Delete</button>
                    <button type="button" onclick="clearSelection()" class="btn btn-sm">Clear Selection</button>
                </div>
            </div>
            
            <?php if (empty($categories)): ?>
                <p>No categories available</p>
            <?php else: ?>
                <form method="POST" action="" id="categoryForm">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th style="width: 40px;">
                                    <input type="checkbox" id="selectAll" onchange="toggleSelectAll()">
                                </th>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Description</th>
                                <th>Product Count</th>
                                <th>Created Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($categories as $category): ?>
                                <tr>
                                    <td>
                                        <input type="checkbox" name="selected_categories[]" 
                                               value="<?php echo $category['id']; ?>" 
                                               class="category-checkbox"
                                               onchange="updateBatchActions()">
                                    </td>
                                    <td><?php echo $category['id']; ?></td>
                                    <td>
                                        <form method="POST" action="" class="inline-form">
                                            <input type="hidden" name="category_id" value="<?php echo $category['id']; ?>">
                                            <input type="text" name="name" value="<?php echo escape($category['name']); ?>" 
                                                   class="inline-input" required>
                                    </td>
                                    <td>
                                            <input type="text" name="description" 
                                                   value="<?php echo escape($category['description'] ?? ''); ?>" 
                                                   class="inline-input">
                                    </td>
                                    <td><?php echo $category['product_count']; ?></td>
                                    <td><?php echo date('Y-m-d', strtotime($category['created_at'])); ?></td>
                                    <td>
                                            <button type="submit" name="edit_category" class="btn btn-sm btn-secondary">Save</button>
                                        </form>
                                        <form method="POST" action="" style="display: inline;" 
                                              onsubmit="return confirm('Are you sure you want to delete this category?');">
                                            <input type="hidden" name="category_id" value="<?php echo $category['id']; ?>">
                                            <button type="submit" name="delete_category" class="btn btn-sm btn-danger">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    
                    <!-- Hidden inputs for batch operations -->
                    <input type="hidden" name="batch_name" id="batch_name">
                    <input type="hidden" name="batch_description" id="batch_description">
                </form>
            <?php endif; ?>
        </div>
    </div>
</main>

<!-- Batch Edit Modal -->
<div id="batchEditModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; align-items: center; justify-content: center;">
    <div style="background: white; padding: 2rem; border-radius: 8px; max-width: 500px; width: 90%;">
        <h2 style="margin-top: 0;">Batch Edit Categories</h2>
        <p style="color: #666; margin-bottom: 1.5rem;">Update selected categories. Leave fields empty to keep current values.</p>
        <form method="POST" action="" id="batchEditForm">
            <div class="form-group" style="margin-bottom: 1rem;">
                <label for="modal_batch_name">Category Name (optional):</label>
                <input type="text" id="modal_batch_name" name="batch_name" 
                       placeholder="Leave empty to keep current names" 
                       class="form-control">
            </div>
            <div class="form-group" style="margin-bottom: 1.5rem;">
                <label for="modal_batch_description">Category Description (optional):</label>
                <input type="text" id="modal_batch_description" name="batch_description" 
                       placeholder="Leave empty to keep current descriptions" 
                       class="form-control">
            </div>
            <div style="display: flex; gap: 1rem; justify-content: flex-end;">
                <button type="button" onclick="closeBatchEditModal()" class="btn btn-secondary">Cancel</button>
                <button type="submit" name="batch_edit" class="btn btn-primary">Update Selected</button>
            </div>
            <!-- Copy selected checkboxes to modal form -->
            <div id="batchEditCheckboxes"></div>
        </form>
    </div>
</div>

<style>
.category-checkbox {
    cursor: pointer;
}

.inline-form {
    display: inline;
}

.inline-input {
    padding: 0.25rem 0.5rem;
    border: 1px solid #ddd;
    border-radius: 4px;
    font-size: 0.875rem;
    min-width: 150px;
}

.form-control {
    width: 100%;
    padding: 0.5rem;
    border: 1px solid #ddd;
    border-radius: 4px;
    font-size: 1rem;
}
</style>

<script>
function toggleSelectAll() {
    const selectAll = document.getElementById('selectAll');
    const checkboxes = document.querySelectorAll('.category-checkbox');
    checkboxes.forEach(cb => cb.checked = selectAll.checked);
    updateBatchActions();
}

function updateBatchActions() {
    const checked = document.querySelectorAll('.category-checkbox:checked');
    const batchActions = document.getElementById('batchActions');
    
    if (checked.length > 0) {
        batchActions.style.display = 'block';
    } else {
        batchActions.style.display = 'none';
    }
    
    // Update select all checkbox
    const allCheckboxes = document.querySelectorAll('.category-checkbox');
    const selectAll = document.getElementById('selectAll');
    selectAll.checked = checked.length === allCheckboxes.length && allCheckboxes.length > 0;
}

function clearSelection() {
    document.querySelectorAll('.category-checkbox').forEach(cb => cb.checked = false);
    document.getElementById('selectAll').checked = false;
    updateBatchActions();
}

function showBatchEditModal() {
    const checked = document.querySelectorAll('.category-checkbox:checked');
    if (checked.length === 0) {
        alert('Please select at least one category');
        return;
    }
    
    // Copy selected checkboxes to modal form
    const modalCheckboxes = document.getElementById('batchEditCheckboxes');
    modalCheckboxes.innerHTML = '';
    checked.forEach(cb => {
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'selected_categories[]';
        input.value = cb.value;
        modalCheckboxes.appendChild(input);
    });
    
    document.getElementById('batchEditModal').style.display = 'flex';
}

function closeBatchEditModal() {
    document.getElementById('batchEditModal').style.display = 'none';
    document.getElementById('modal_batch_name').value = '';
    document.getElementById('modal_batch_description').value = '';
}

function confirmBatchDelete() {
    const checked = document.querySelectorAll('.category-checkbox:checked');
    if (checked.length === 0) {
        alert('Please select at least one category');
        return;
    }
    
    if (confirm('Are you sure you want to delete ' + checked.length + ' selected categor' + (checked.length > 1 ? 'ies' : 'y') + '? Categories with products cannot be deleted.')) {
        // Create hidden form for batch delete
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '';
        
        checked.forEach(cb => {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'selected_categories[]';
            input.value = cb.value;
            form.appendChild(input);
        });
        
        const submitInput = document.createElement('input');
        submitInput.type = 'hidden';
        submitInput.name = 'batch_delete';
        submitInput.value = '1';
        form.appendChild(submitInput);
        
        document.body.appendChild(form);
        form.submit();
    }
}

// Close modal when clicking outside
document.getElementById('batchEditModal')?.addEventListener('click', function(e) {
    if (e.target === this) {
        closeBatchEditModal();
    }
});
</script>

<?php include __DIR__ . '/../includes/admin_footer.php'; ?>
