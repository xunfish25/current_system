<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Equipment & Inventory | <?= htmlspecialchars($entity['name']) ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { background-color: #050505; color: #f0f0f0; font-family: 'Inter', sans-serif; margin: 0; padding: 0; }
        .header { background: rgba(22, 22, 26, 0.85); backdrop-filter: blur(12px); border-bottom: 1px solid rgba(255, 255, 255, 0.1); padding: 20px 40px; display: flex; justify-content: space-between; align-items: center; }
        .header h1 { margin: 0; font-size: 20px; font-weight: 600; }
        .header a { color: #10b981; text-decoration: none; font-size: 14px; }
        .header a:hover { text-decoration: underline; }
        
        .container { max-width: 1400px; margin: 40px auto; padding: 0 20px; }
        
        .section-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; }
        .section-header h2 { margin: 0; font-size: 20px; color: #ffffff; }

        .glass-panel { 
            background: rgba(22, 27, 34, 0.6); 
            backdrop-filter: blur(10px); 
            border: 1px solid rgba(255, 255, 255, 0.1); 
            border-radius: 12px; 
            padding: 20px; 
            margin-bottom: 30px; 
        }

        .btn { background-color: #10b981; color: white; border: none; padding: 8px 16px; border-radius: 6px; cursor: pointer; font-weight: 600; font-size: 13px; transition: background 0.2s;}
        .btn:hover { background-color: #059669; }
        .btn-outline { background: transparent; border: 1px solid #10b981; color: #10b981; }
        .btn-outline:hover { background: #10b981; color: white; }

        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid rgba(255, 255, 255, 0.1); }
        th { background: rgba(255, 255, 255, 0.05); font-weight: 600; color: #ffffff; }
        td { color: #c9d1d9; }

        .status-badge {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 500;
        }
        .status-new { background: #065f46; color: #34d399; }
        .status-excellent { background: #1e3a8a; color: #60a5fa; }
        .status-good { background: #451a03; color: #fbbf24; }
        .status-fair { background: #7f1d1d; color: #f87171; }
        .status-poor { background: #7f1d1d; color: #f87171; }

        .stock-low { color: #f87171; font-weight: 600; }
        .stock-normal { color: #34d399; }
        .stock-high { color: #60a5fa; }

        .sync-indicator {
            display: inline-block;
            width: 8px;
            height: 8px;
            border-radius: 50%;
            margin-right: 5px;
        }
        .synced { background: #34d399; }
        .pending { background: #fbbf24; }
        .error { background: #f87171; }

        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
        }
        .modal-content {
            background: #161b22;
            margin: 2% auto;
            padding: 0;
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            width: 95%;
            max-width: 800px;
            max-height: 96vh;
            overflow-y: auto;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.3);
        }
        .modal-header {
            padding: 20px 24px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #1a1f2e;
            border-radius: 12px 12px 0 0;
        }
        .modal-header h2 {
            margin: 0;
            color: #ffffff;
            font-size: 20px;
            font-weight: 600;
        }
        .close-btn {
            background: none;
            border: none;
            color: #8b949e;
            font-size: 24px;
            cursor: pointer;
            padding: 0;
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 4px;
            transition: all 0.2s ease;
        }
        .close-btn:hover {
            color: #ffffff;
            background: rgba(255, 255, 255, 0.1);
        }
        .modal-body {
            padding: 24px;
            max-height: calc(96vh - 140px);
            overflow-y: auto;
        }
        .modal-footer {
            padding: 16px 24px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            background: #1a1f2e;
            border-radius: 0 0 12px 12px;
        }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 6px; color: #f0f0f0; font-size: 14px; font-weight: 500; }
        .form-group input, .form-group select, .form-group textarea { 
            width: 100%; 
            padding: 12px; 
            background: #0d1117; 
            border: 1px solid #30363d; 
            color: #c9d1d9; 
            border-radius: 6px; 
            font-size: 14px; 
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
            box-sizing: border-box;
        }
        .form-group input:focus, .form-group select:focus, .form-group textarea:focus {
            outline: none;
            border-color: #58a6ff;
            box-shadow: 0 0 0 3px rgba(88, 166, 255, 0.1);
        }
        .form-group input[readonly] {
            background: #21262d;
            color: #8b949e;
            cursor: not-allowed;
        }
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 20px;
        }
        .form-row .form-group {
            margin-bottom: 0;
        }
        @media (max-width: 768px) {
            .form-row {
                grid-template-columns: 1fr;
                gap: 0;
            }
            .form-row .form-group {
                margin-bottom: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <h1><?= htmlspecialchars($entity['name']) ?> | Equipment & Inventory</h1>
        <div class="nav-links">
            <a href="/current-system/studio/dashboard">← Back to Dashboard</a>
        </div>
    </div>

    <div class="container">
        <!-- Equipment Inventory -->
        <div class="section-header">
            <h2>Equipment Inventory</h2>
            <div>
                <button class="btn" onclick="openModal('addItemModal')">+ Add Item</button>
                <button class="btn btn-outline" onclick="syncInventory()">Sync with Marketplace</button>
            </div>
        </div>
        <div class="glass-panel">
            <table>
                <thead>
                    <tr>
                        <th>Category</th>
                        <th>Item Name</th>
                        <th>Serial Number</th>
                        <th>Quantity</th>
                        <th>Condition</th>
                        <th>Purchase Date</th>
                        <th>Warranty Expiry</th>
                        <th>Supplier</th>
                        <th>Sync Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($inventory)): ?>
                        <tr><td colspan="9" style="text-align: center; color: #8b949e;">No equipment found in inventory.</td></tr>
                    <?php endif; ?>
                    <?php foreach($inventory as $item): ?>
                    <tr>
                        <td><?= htmlspecialchars($item['category']) ?></td>
                        <td><?= htmlspecialchars($item['name']) ?></td>
                        <td><?= htmlspecialchars($item['serial_number'] ?: '-') ?></td>
                        <td>
                            <?php 
                            $stockClass = 'stock-normal';
                            if ($item['stock_level'] <= 2) $stockClass = 'stock-low';
                            elseif ($item['stock_level'] >= 10) $stockClass = 'stock-high';
                            ?>
                            <span class="<?= $stockClass ?>"><?= $item['stock_level'] ?></span>
                        </td>
                        <td>
                            <span class="status-badge status-<?= strtolower(str_replace(' ', '-', $item['item_condition'] ?: 'New')) ?>">
                                <?= htmlspecialchars($item['item_condition'] ?: 'New') ?>
                            </span>
                        </td>
                        <td><?= $item['purchase_date'] ? date('M j, Y', strtotime($item['purchase_date'])) : '-' ?></td>
                        <td>
                            <?php 
                            if ($item['warranty_expiry']) {
                                $warrantyDate = new DateTime($item['warranty_expiry']);
                                $today = new DateTime();
                                $diff = $today->diff($warrantyDate);
                                
                                if ($warrantyDate < $today) {
                                    echo '<span style="color: #f87171;">Expired</span>';
                                } elseif ($diff->days <= 30) {
                                    echo '<span style="color: #fbbf24;">' . date('M j, Y', strtotime($item['warranty_expiry'])) . '</span>';
                                } else {
                                    echo '<span style="color: #34d399;">' . date('M j, Y', strtotime($item['warranty_expiry'])) . '</span>';
                                }
                            } else {
                                echo '-';
                            }
                            ?>
                        </td>
                        <td><?= htmlspecialchars($item['supplier'] ?: '-') ?></td>
                        <td>
                            <?php if ($item['source'] === 'Marketplace Purchase'): ?>
                                <span class="sync-indicator <?= $item['marketplace_sync'] ?>"></span>
                                <span style="font-size: 11px; color: <?= $item['marketplace_sync'] === 'synced' ? '#34d399' : '#fbbf24' ?>;">
                                    <?= $item['marketplace_sync'] === 'synced' ? 'Delivered' : 'Incoming' ?>
                                </span>
                            <?php else: ?>
                                <span style="color: #8b949e; font-size: 11px;">Manual</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <button class="btn btn-outline" style="padding: 4px 8px; font-size: 11px;" onclick="editItem(<?= $item['id'] ?>)">Edit</button>
                            <button class="btn btn-outline" style="padding: 4px 8px; font-size: 11px; background: #dc2626; border-color: #dc2626; color: white;" onclick="deleteItem(<?= $item['id'] ?>)">Delete</button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Inventory Summary -->
        <div class="section-header">
            <h2>Inventory Summary</h2>
        </div>
        <div class="glass-panel">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px;">
                <div style="text-align: center; padding: 20px; background: rgba(16, 185, 129, 0.1); border-radius: 8px;">
                    <div style="font-size: 24px; font-weight: 700; color: #34d399;"><?= count($inventory) ?></div>
                    <div style="color: #8b949e; font-size: 12px; text-transform: uppercase;">Total Items</div>
                </div>
                <div style="text-align: center; padding: 20px; background: rgba(96, 165, 250, 0.1); border-radius: 8px;">
                    <div style="font-size: 24px; font-weight: 700; color: #60a5fa;">
                        <?= count(array_filter($inventory, fn($i) => $i['item_condition'] === 'New')) ?>
                    </div>
                    <div style="color: #8b949e; font-size: 12px; text-transform: uppercase;">New Items</div>
                </div>
                <div style="text-align: center; padding: 20px; background: rgba(251, 191, 36, 0.1); border-radius: 8px;">
                    <div style="font-size: 24px; font-weight: 700; color: #fbbf24;">
                        <?= count(array_filter($inventory, fn($i) => $i['stock_level'] <= 2)) ?>
                    </div>
                    <div style="color: #8b949e; font-size: 12px; text-transform: uppercase;">Low Stock Items</div>
                </div>
                <div style="text-align: center; padding: 20px; background: rgba(248, 113, 113, 0.1); border-radius: 8px;">
                    <div style="font-size: 24px; font-weight: 700; color: #f87171;">
                        <?= count(array_filter($inventory, fn($i) => $i['source'] !== 'Manual Entry')) ?>
                    </div>
                    <div style="color: #8b949e; font-size: 12px; text-transform: uppercase;">Marketplace Items</div>
                </div>
                <div style="text-align: center; padding: 20px; background: rgba(168, 85, 247, 0.1); border-radius: 8px;">
                    <div style="font-size: 24px; font-weight: 700; color: #a855f7;">
                        ₱<?= number_format(array_sum(array_column($inventory, 'purchase_price_vat_inc')), 2) ?>
                    </div>
                    <div style="color: #8b949e; font-size: 12px; text-transform: uppercase;">Total Value</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Item Modal -->
    <div id="addItemModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Add Equipment Item</h2>
                <button class="close-btn" onclick="closeModal('addItemModal')">&times;</button>
            </div>
            <form id="addItemForm">
                <div class="modal-body">
                    <!-- Basic Information Row -->
                    <div class="form-row">
                        <div class="form-group">
                            <label for="item_category">Category *</label>
                            <select id="item_category" name="category" required>
                                <option value="">Select Category</option>
                                <option value="Camera Bodies">Camera Bodies</option>
                                <option value="Lenses">Lenses</option>
                                <option value="Flashes & Lighting">Flashes & Lighting</option>
                                <option value="Support & Stability">Support & Stability</option>
                                <option value="Light Modifiers">Light Modifiers</option>
                                <option value="Lens Filters">Lens Filters</option>
                                <option value="Color Calibration">Color Calibration</option>
                                <option value="Backdrops">Backdrops</option>
                                <option value="Bags & Cases">Bags & Cases</option>
                                <option value="Storage & Power">Storage & Power</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="item_name">Item Name *</label>
                            <input type="text" id="item_name" name="name" required placeholder="e.g., Canon EOS R5">
                        </div>
                    </div>

                    <!-- Identification Row -->
                    <div class="form-row">
                        <div class="form-group">
                            <label for="item_serial">Serial Number</label>
                            <input type="text" id="item_serial" name="serial_number" placeholder="Optional - e.g., 1234567890">
                        </div>
                        <div class="form-group">
                            <label for="item_quantity">Quantity *</label>
                            <input type="number" id="item_quantity" name="stock_level" min="1" required value="1">
                        </div>
                    </div>

                    <!-- Condition Row -->
                    <div class="form-row">
                        <div class="form-group">
                            <label for="item_condition">Condition *</label>
                            <select id="item_condition" name="item_condition" required>
                                <option value="">Select Condition</option>
                                <option value="New">New</option>
                                <option value="Excellent">Excellent</option>
                                <option value="Good">Good</option>
                                <option value="Fair">Fair</option>
                                <option value="Poor">Poor</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="item_purchase_date">Purchase Date</label>
                            <input type="date" id="item_purchase_date" name="purchase_date">
                        </div>
                    </div>

                    <!-- Warranty Row -->
                    <div class="form-row">
                        <div class="form-group">
                            <label for="item_warranty_duration">Warranty Duration</label>
                            <select id="item_warranty_duration" name="warranty_duration" onchange="calculateWarrantyExpiry()">
                                <option value="">No Warranty</option>
                                <option value="90">3 Months</option>
                                <option value="180">6 Months</option>
                                <option value="365">1 Year</option>
                                <option value="730">2 Years</option>
                                <option value="1095">3 Years</option>
                                <option value="custom">Custom</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="item_warranty_expiry">Warranty Expiration</label>
                            <input type="date" id="item_warranty_expiry" name="warranty_expiry" readonly placeholder="Auto-calculated from purchase date">
                        </div>
                    </div>

                    <!-- Purchase Information Row -->
                    <div class="form-row">
                        <div class="form-group">
                            <label for="item_supplier">Supplier</label>
                            <input type="text" id="item_supplier" name="supplier" placeholder="e.g., PhotoPro Supplies">
                        </div>
                        <div class="form-group">
                            <label for="item_purchase_price">Purchase Price (VAT Inc)</label>
                            <input type="number" id="item_purchase_price" name="purchase_price_vat_inc" step="0.01" min="0" placeholder="₱0.00">
                        </div>
                    </div>

                    <!-- Notes -->
                    <div class="form-group">
                        <label for="item_notes">Notes</label>
                        <textarea id="item_notes" name="notes" rows="3" placeholder="Additional notes about this item..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline" onclick="closeModal('addItemModal')">Cancel</button>
                    <button type="submit" class="btn">Add Item</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Item Modal -->
    <div id="editItemModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Edit Equipment Item</h2>
                <button class="close-btn" onclick="closeModal('editItemModal')">&times;</button>
            </div>
            <form id="editItemForm">
                <input type="hidden" id="edit_item_id" name="item_id">
                <div class="modal-body">
                    <!-- Basic Information Row -->
                    <div class="form-row">
                        <div class="form-group">
                            <label for="edit_item_category">Category *</label>
                            <select id="edit_item_category" name="category" required>
                                <option value="">Select Category</option>
                                <option value="Camera Bodies">Camera Bodies</option>
                                <option value="Lenses">Lenses</option>
                                <option value="Flashes & Lighting">Flashes & Lighting</option>
                                <option value="Support & Stability">Support & Stability</option>
                                <option value="Light Modifiers">Light Modifiers</option>
                                <option value="Lens Filters">Lens Filters</option>
                                <option value="Color Calibration">Color Calibration</option>
                                <option value="Backdrops">Backdrops</option>
                                <option value="Bags & Cases">Bags & Cases</option>
                                <option value="Storage & Power">Storage & Power</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="edit_item_name">Item Name *</label>
                            <input type="text" id="edit_item_name" name="name" required placeholder="e.g., Canon EOS R5">
                        </div>
                    </div>

                    <!-- Identification Row -->
                    <div class="form-row">
                        <div class="form-group">
                            <label for="edit_item_serial">Serial Number</label>
                            <input type="text" id="edit_item_serial" name="serial_number" placeholder="Optional - e.g., 1234567890">
                        </div>
                        <div class="form-group">
                            <label for="edit_item_quantity">Quantity *</label>
                            <input type="number" id="edit_item_quantity" name="stock_level" min="1" required value="1">
                        </div>
                    </div>

                    <!-- Condition Row -->
                    <div class="form-row">
                        <div class="form-group">
                            <label for="edit_item_condition">Condition *</label>
                            <select id="edit_item_condition" name="item_condition" required>
                                <option value="">Select Condition</option>
                                <option value="New">New</option>
                                <option value="Excellent">Excellent</option>
                                <option value="Good">Good</option>
                                <option value="Fair">Fair</option>
                                <option value="Poor">Poor</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="edit_item_purchase_date">Purchase Date</label>
                            <input type="date" id="edit_item_purchase_date" name="purchase_date">
                        </div>
                    </div>

                    <!-- Warranty Row -->
                    <div class="form-row">
                        <div class="form-group">
                            <label for="edit_item_warranty_duration">Warranty Duration</label>
                            <select id="edit_item_warranty_duration" name="warranty_duration" onchange="calculateEditWarrantyExpiry()">
                                <option value="">No Warranty</option>
                                <option value="90">3 Months</option>
                                <option value="180">6 Months</option>
                                <option value="365">1 Year</option>
                                <option value="730">2 Years</option>
                                <option value="1095">3 Years</option>
                                <option value="custom">Custom</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="edit_item_warranty_expiry">Warranty Expiration</label>
                            <input type="date" id="edit_item_warranty_expiry" name="warranty_expiry" readonly placeholder="Auto-calculated from purchase date">
                        </div>
                    </div>

                    <!-- Purchase Information Row -->
                    <div class="form-row">
                        <div class="form-group">
                            <label for="edit_item_supplier">Supplier</label>
                            <input type="text" id="edit_item_supplier" name="supplier" placeholder="e.g., PhotoPro Supplies">
                        </div>
                        <div class="form-group">
                            <label for="edit_item_purchase_price">Purchase Price (VAT Inc)</label>
                            <input type="number" id="edit_item_purchase_price" name="purchase_price_vat_inc" step="0.01" min="0" placeholder="₱0.00">
                        </div>
                    </div>

                    <!-- Notes -->
                    <div class="form-group">
                        <label for="edit_item_notes">Notes</label>
                        <textarea id="edit_item_notes" name="notes" rows="3" placeholder="Additional notes about this item..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline" onclick="closeModal('editItemModal')">Cancel</button>
                    <button type="submit" class="btn">Update Item</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openModal(modalId) {
            document.getElementById(modalId).style.display = 'block';
        }

        function closeModal(modalId) {
            document.getElementById(modalId).style.display = 'none';
            
            // Reset the appropriate form based on modal type
            let formId;
            if (modalId === 'addItemModal') {
                formId = 'addItemForm';
            } else if (modalId === 'editItemModal') {
                formId = 'editItemForm';
            } else {
                formId = modalId + 'Form'; // fallback
            }
            
            const form = document.getElementById(formId);
            if (form) {
                form.reset();
            }
        }

        function editItem(itemId) {
            // Load item data and populate edit form
            fetch(`/current-system/api/studio/inventory/get/${itemId}`)
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'success') {
                        const item = data.item;
                        
                        // Populate form fields
                        document.getElementById('edit_item_id').value = item.id;
                        document.getElementById('edit_item_category').value = item.category;
                        document.getElementById('edit_item_name').value = item.name;
                        document.getElementById('edit_item_serial').value = item.serial_number || '';
                        document.getElementById('edit_item_quantity').value = item.stock_level;
                        document.getElementById('edit_item_condition').value = item.item_condition || 'New';
                        document.getElementById('edit_item_purchase_date').value = item.purchase_date || '';
                        document.getElementById('edit_item_warranty_duration').value = item.warranty_duration || '';
                        document.getElementById('edit_item_warranty_expiry').value = item.warranty_expiry || '';
                        document.getElementById('edit_item_supplier').value = item.supplier || '';
                        document.getElementById('edit_item_purchase_price').value = item.purchase_price_vat_inc || '';
                        document.getElementById('edit_item_notes').value = item.notes || '';
                        
                        // Open edit modal
                        openModal('editItemModal');
                    } else {
                        alert('Error loading item data: ' + (data.message || 'Unknown error'));
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error loading item data. Please try again.');
                });
        }

        function deleteItem(itemId) {
            if (confirm('Are you sure you want to delete this item? This action cannot be undone.')) {
                fetch(`/current-system/api/studio/inventory/delete/${itemId}`, {
                    method: 'DELETE'
                })
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'success') {
                        alert('Item deleted successfully!');
                        window.location.reload();
                    } else {
                        alert('Error deleting item: ' + (data.message || 'Unknown error'));
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error deleting item. Please try again.');
                });
            }
        }

        function syncInventory() {
            alert('Syncing with marketplace... This feature will be available soon!');
        }

        // Calculate warranty expiry based on purchase date and duration
        function calculateWarrantyExpiry() {
            const purchaseDate = document.getElementById('item_purchase_date').value;
            const duration = document.getElementById('item_warranty_duration').value;
            const expiryField = document.getElementById('item_warranty_expiry');
            
            if (purchaseDate && duration && duration !== 'custom') {
                const purchase = new Date(purchaseDate);
                const expiry = new Date(purchase);
                expiry.setDate(expiry.getDate() + parseInt(duration));
                
                // Format as YYYY-MM-DD for date input
                const formattedExpiry = expiry.toISOString().split('T')[0];
                expiryField.value = formattedExpiry;
            } else if (duration === 'custom') {
                expiryField.removeAttribute('readonly');
                expiryField.placeholder = 'Enter custom warranty expiry date';
            } else {
                expiryField.value = '';
                expiryField.setAttribute('readonly', true);
                expiryField.placeholder = 'Auto-calculated from purchase date';
            }
        }

        // Calculate warranty expiry for edit form
        function calculateEditWarrantyExpiry() {
            const purchaseDate = document.getElementById('edit_item_purchase_date').value;
            const duration = document.getElementById('edit_item_warranty_duration').value;
            const expiryField = document.getElementById('edit_item_warranty_expiry');
            
            if (purchaseDate && duration && duration !== 'custom') {
                const purchase = new Date(purchaseDate);
                const expiry = new Date(purchase);
                expiry.setDate(expiry.getDate() + parseInt(duration));
                
                // Format as YYYY-MM-DD for date input
                const formattedExpiry = expiry.toISOString().split('T')[0];
                expiryField.value = formattedExpiry;
            } else if (duration === 'custom') {
                expiryField.removeAttribute('readonly');
                expiryField.placeholder = 'Enter custom warranty expiry date';
            } else {
                expiryField.value = '';
                expiryField.setAttribute('readonly', true);
                expiryField.placeholder = 'Auto-calculated from purchase date';
            }
        }

        // Update warranty expiry when purchase date changes
        document.getElementById('item_purchase_date').addEventListener('change', calculateWarrantyExpiry);
        document.getElementById('edit_item_purchase_date').addEventListener('change', calculateEditWarrantyExpiry);

        // Handle form submission
        document.getElementById('addItemForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const data = Object.fromEntries(formData.entries());
            
            try {
                const response = await fetch('/current-system/api/studio/inventory/add', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: new URLSearchParams(data)
                });
                
                const result = await response.json();
                if (result.status === 'success') {
                    alert('Item added successfully!');
                    closeModal('addItemModal');
                    window.location.reload();
                } else {
                    alert('Error adding item: ' + (result.message || 'Unknown error'));
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Error adding item. Please try again.');
            }
        });

        // Handle edit form submission
        document.getElementById('editItemForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const data = Object.fromEntries(formData.entries());
            const itemId = data.item_id;
            
            console.log('Edit form data:', data);
            console.log('Item ID:', itemId);
            console.log('Update URL:', `/current-system/api/studio/inventory/update/${itemId}`);
            
            try {
                const response = await fetch(`/current-system/api/studio/inventory/update/${itemId}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: new URLSearchParams(data)
                });
                
                console.log('Response status:', response.status);
                console.log('Response ok:', response.ok);
                
                const result = await response.json();
                console.log('Response result:', result);
                
                if (result.status === 'success') {
                    alert('Item updated successfully!');
                    closeModal('editItemModal');
                    window.location.reload();
                } else {
                    console.error('Update error:', result);
                    alert('Error updating item: ' + (result.message || 'Unknown error'));
                }
            } catch (error) {
                console.error('Fetch error:', error);
                alert('Error updating item. Please try again.');
            }
        });

        // Close modal when clicking outside
        window.onclick = function(event) {
            if (event.target.classList.contains('modal')) {
                event.target.style.display = 'none';
            }
        }
    </script>
</body>
</html>
