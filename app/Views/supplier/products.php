<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Management | <?= htmlspecialchars($entity['name']) ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { background-color: #050505; color: #c9d1d9; font-family: 'Inter', sans-serif; margin: 0; padding: 0; }
        .header { background-color: #111111; padding: 20px 40px; border-bottom: 1px solid #30363d; display: flex; justify-content: space-between; align-items: center; }
        .header h1 { margin: 0; font-size: 24px; font-weight: 600; }
        .nav-links a { color: #58a6ff; text-decoration: none; margin-left: 20px; font-size: 14px; }
        .nav-links a:hover { text-decoration: underline; }
        .container { max-width: 1200px; margin: 40px auto; padding: 0 20px; }
        .panel { background-color: #111111; border: 1px solid #30363d; border-radius: 8px; padding: 24px; margin-bottom: 20px; }
        .panel-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .panel h2 { margin: 0; font-size: 18px; }
        .btn { background-color: #10b981; color: white; border: none; padding: 8px 16px; border-radius: 6px; cursor: pointer; font-weight: 500; transition: 0.2s; text-decoration: none; }
        .btn:hover { background-color: #059669; }
        table { width: 100%; border-collapse: collapse; font-size: 14px; }
        th, td { text-align: left; padding: 12px; border-bottom: 1px solid #30363d; }
        th { color: #8b949e; font-weight: 500; }
        .badge { display: inline-block; padding: 4px 8px; border-radius: 12px; font-size: 12px; font-weight: 600; }
        .badge-active { background-color: #10b981; color: white; }
        .hidden { display: none !important; }
        .block { display: block !important; }
        .form-row { display: flex; gap: 15px; flex-wrap: wrap; margin-bottom: 15px; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-size: 14px; color: #8b949e; font-weight: 500; }
        .form-group input, .form-group select, .form-group textarea { width: 100%; box-sizing: border-box; padding: 10px; background-color: #050505; border: 1px solid #30363d; color: #c9d1d9; border-radius: 6px; font-family: inherit; }
        .form-group textarea { resize: vertical; min-height: 100px; }
        .half { flex: 1 1 48%; }
        .third { flex: 1 1 30%; }
        .btn-view { background-color: #21262d; border: 1px solid #363f4a; color: #c9d1d9; }
        .btn-view:hover { background-color: #30363d; }
        
        /* Modal Styles */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.7);
            backdrop-filter: blur(5px);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 1000;
        }
        
        .modal {
            background-color: #111111;
            border: 1px solid #30363d;
            border-radius: 8px;
            width: 90%;
            max-width: 800px;
            max-height: 90vh;
            overflow-y: auto;
            padding: 0;
        }
        
        .modal-header {
            padding: 20px 24px;
            border-bottom: 1px solid #30363d;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            background-color: #111111;
            z-index: 10;
        }
        
        .modal-header h2 {
            margin: 0;
            font-size: 18px;
            color: #c9d1d9;
        }
        
        .modal-body {
            padding: 24px;
        }
        
        .modal-close {
            background: none;
            border: none;
            color: #8b949e;
            font-size: 20px;
            cursor: pointer;
            padding: 4px;
            border-radius: 4px;
            transition: all 0.2s;
        }
        
        .modal-close:hover {
            background-color: #30363d;
            color: #c9d1d9;
        }
    </style>
</head>
<body>

    <div class="header">
        <h1>Product Management</h1>
        <div class="nav-links">
            <a href="/current-system/supplier/dashboard">&larr; Back to Dashboard</a>
        </div>
    </div>

    <div class="container">
        <div id="product-list" class="panel block">
            <div class="panel-header">
                <h2>Wholesale Catalog</h2>
                <button class="btn" onclick="openModal()">+ Add New Product</button>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>Product Name</th>
                        <th>Category</th>
                        <th>Stock Level</th>
                        <th>Base Price (₱)</th>
                        <th>Final Price (₱) <br><small style="color: #8b949e;">(12% VAT)</small></th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($products)): ?>
                        <tr>
                            <td colspan="7" style="text-align: center; color: #8b949e; padding: 40px 0;">
                                No products found. Click "+ Add New Product" to start building your catalog.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($products as $product): ?>
                        <tr>
                            <td style="font-weight: 500; color: #fff;">
                                <div style="display: flex; align-items: center; gap: 10px;">
                                    <?php if(!empty($product['image_path'])): ?>
                                        <img src="/current-system/<?= htmlspecialchars($product['image_path']) ?>" style="width: 40px; height: 40px; border-radius: 4px; object-fit: cover;">
                                    <?php else: ?>
                                        <div style="width: 40px; height: 40px; border-radius: 4px; background: #21262d;"></div>
                                    <?php endif; ?>
                                    <?= htmlspecialchars($product['item_name']) ?>
                                </div>
                            </td>
                            <td><?= htmlspecialchars($product['category'] ?? '') ?></td>
                            <td><?= $product['quantity'] ?> units</td>
                            <td>₱<?= number_format($product['base_price'] ?? 0, 2) ?></td>
                            <td>₱<?= number_format($product['tax_inclusive_price'] ?? 0, 2) ?></td>
                            <td><span class="badge badge-active"><?= $product['status'] ?? 'Active' ?></span></td>
                            <td>
                                <button class="btn btn-view" style="padding: 4px 8px; font-size: 12px;" onclick="editProduct(<?= htmlspecialchars($product['id']) ?>)">Edit</button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Product Modal -->
    <div id="productModal" class="modal-overlay">
        <div class="modal">
            <div class="modal-header">
                <h2 id="formTitle">Add New Product</h2>
                <button class="modal-close" onclick="closeModal()">&times;</button>
            </div>
            <div class="modal-body">
                <form id="addProductForm" onsubmit="submitProduct(event)">
                    <input type="hidden" id="productId" name="id">
                    <div class="form-row">
                        <div class="form-group half">
                            <label>Category</label>
                            <select id="category" required>
                                <option value="">Select a category</option>
                                <option>Camera Bodies</option>
                                <option>Lenses</option>
                                <option>Flashes & Lighting</option>
                                <option>Support & Stability</option>
                                <option>Light Modifiers</option>
                                <option>Lens Filters</option>
                                <option>Color Calibration</option>
                                <option>Backdrops</option>
                                <option>Bags & Cases</option>
                                <option>Storage & Power</option>
                            </select>
                        </div>
                        <div class="form-group half">
                            <label>Item Name</label>
                            <input type="text" id="item_name" placeholder="e.g. Sony A7IV Body" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group third">
                            <label>Unit Price (Base ₱)</label>
                            <input type="number" id="base_price" step="0.01" min="0" oninput="calculateVAT()" required>
                        </div>
                        <div class="form-group third">
                            <label>Quantity</label>
                            <input type="number" id="quantity" min="0" required>
                        </div>
                        <div class="form-group third">
                            <label>Final Price (Inclusive of 12% VAT)</label>
                            <input type="text" id="tax_inclusive_price" readonly style="background-color: #21262d; cursor: not-allowed; font-weight: 600; color: #10b981;">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group half">
                            <label>Warranty Coverage</label>
                            <input type="text" id="warranty_coverage" placeholder="e.g. Limited Manufacturer Warranty" required>
                        </div>
                        <div class="form-group third" style="flex: 1 1 20%;">
                            <label>Duration</label>
                            <input type="number" id="warranty_duration" min="0" required>
                        </div>
                        <div class="form-group third" style="flex: 1 1 20%;">
                            <label>Timeframe</label>
                            <select id="warranty_timeframe" required>
                                <option>Days</option>
                                <option>Months</option>
                                <option>Years</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Item Picture (.jpg, .png, .webp)</label>
                        <input type="file" id="image" accept=".jpg,.jpeg,.png,.webp" onchange="previewImage(event)">
                        <img id="imgPreview" style="max-width: 200px; max-height: 200px; margin-top: 15px; display: none; border-radius: 6px; border: 1px solid #30363d;">
                    </div>

                    <div class="form-group">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                            <label style="margin: 0;">Structured Description (Specifications)</label>
                            <button type="button" class="btn btn-view" onclick="addSpecField()" style="padding: 4px 12px; font-size: 12px;">+ Add New Specification</button>
                        </div>
                        <div id="specsContainer">
                            <div class="spec-row" style="display: flex; gap: 10px; margin-bottom: 10px;">
                                <input type="text" class="spec-input" placeholder="e.g. Weight: 500g" required style="flex-grow: 1;">
                                <button type="button" class="btn btn-view" onclick="this.parentElement.remove()" style="padding: 0 12px; color: #f85149; border-color: #f85149;">&times;</button>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn" style="margin-top: 10px;">Add Product to Catalog</button>
                </form>
            </div>
        </div>
    </div>
    </div>

    <script>
        function openModal(isEdit = false) {
            const modal = document.getElementById('productModal');
            modal.style.display = 'flex';
            if (!isEdit) {
                resetForm();
            }
        }

        function closeModal() {
            const modal = document.getElementById('productModal');
            modal.style.display = 'none';
            resetForm();
        }

        function resetForm() {
            document.getElementById('addProductForm').reset();
            document.getElementById('productId').value = '';
            document.getElementById('formTitle').textContent = 'Add New Product';
            document.querySelector('#addProductForm button[type="submit"]').textContent = 'Add Product to Catalog';
            document.getElementById('specsContainer').innerHTML = `
                <div class="spec-row" style="display: flex; gap: 10px; margin-bottom: 10px;">
                    <input type="text" class="spec-input" placeholder="e.g. Sensor: 24.2 MP APS-C CMOS" required style="flex-grow: 1;">
                    <button type="button" class="btn btn-view" onclick="this.parentElement.remove()" style="padding: 0 12px; color: #f85149; border-color: #f85149;">&times;</button>
                </div>
                <div class="spec-row" style="display: flex; gap: 10px; margin-bottom: 10px;">
                    <input type="text" class="spec-input" placeholder="e.g. Processor: DIGIC 7" required style="flex-grow: 1;">
                    <button type="button" class="btn btn-view" onclick="this.parentElement.remove()" style="padding: 0 12px; color: #f85149; border-color: #f85149;">&times;</button>
                </div>
                <div class="spec-row" style="display: flex; gap: 10px; margin-bottom: 10px;">
                    <input type="text" class="spec-input" placeholder="e.g. ISO Range: 100-25600" required style="flex-grow: 1;">
                    <button type="button" class="btn btn-view" onclick="this.parentElement.remove()" style="padding: 0 12px; color: #f85149; border-color: #f85149;">&times;</button>
                </div>
                <div class="spec-row" style="display: flex; gap: 10px; margin-bottom: 10px;">
                    <input type="text" class="spec-input" placeholder="e.g. Video: 4K 60fps" required style="flex-grow: 1;">
                    <button type="button" class="btn btn-view" onclick="this.parentElement.remove()" style="padding: 0 12px; color: #f85149; border-color: #f85149;">&times;</button>
                </div>
                <div class="spec-row" style="display: flex; gap: 10px; margin-bottom: 10px;">
                    <input type="text" class="spec-input" placeholder="e.g. Autofocus: 45-point all cross-type" required style="flex-grow: 1;">
                    <button type="button" class="btn btn-view" onclick="this.parentElement.remove()" style="padding: 0 12px; color: #f85149; border-color: #f85149;">&times;</button>
                </div>
            `;
            document.getElementById('imgPreview').style.display = 'none';
        }

        function calculateVAT() {
            const basePrice = parseFloat(document.getElementById('base_price').value) || 0;
            const finalPrice = basePrice * 1.12;
            document.getElementById('tax_inclusive_price').value = '₱' + finalPrice.toFixed(2);
        }

        function previewImage(event) {
            const file = event.target.files[0];
            const imgPreview = document.getElementById('imgPreview');
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    imgPreview.src = e.target.result;
                    imgPreview.style.display = 'block';
                }
                reader.readAsDataURL(file);
            } else {
                imgPreview.style.display = 'none';
            }
        }

        async function editProduct(productId) {
            try {
                const response = await fetch(`/current-system/api/supplier/product/${productId}`);
                const data = await response.json();
                
                if (data.success) {
                    const product = data.product;
                    
                    // Update form title and submit button text
                    document.getElementById('formTitle').textContent = 'Update Product';
                    document.querySelector('#addProductForm button[type="submit"]').textContent = 'Update Product';
                    
                    // Fill form with product data
                    const productIdEl = document.getElementById('productId');
                    if (productIdEl) productIdEl.value = product.id;
                    
                    const categoryEl = document.getElementById('category');
                    if (categoryEl) categoryEl.value = product.category;
                    
                    const itemNameEl = document.getElementById('item_name');
                    if (itemNameEl) itemNameEl.value = product.item_name;
                    
                    const quantityEl = document.getElementById('quantity');
                    if (quantityEl) quantityEl.value = product.quantity;
                    
                    const basePriceEl = document.getElementById('base_price');
                    if (basePriceEl) basePriceEl.value = product.base_price;
                    
                    const taxPriceEl = document.getElementById('tax_inclusive_price');
                    if (taxPriceEl) taxPriceEl.value = '₱' + parseFloat(product.tax_inclusive_price).toFixed(2);
                    
                    // Parse warranty field
                    const warrantyEl = document.getElementById('warranty_coverage');
                    if (warrantyEl && product.warranty) {
                        // Parse warranty format like "Limited Manufacturer Warranty - 2 Years"
                        const warrantyParts = product.warranty.split(' - ');
                        if (warrantyParts.length >= 2) {
                            const coverage = warrantyParts[0];
                            const durationTimeframe = warrantyParts[1];
                            const durationMatch = durationTimeframe.match(/(\d+)\s*(\w+)/);
                            if (durationMatch) {
                                const duration = durationMatch[1];
                                const timeframe = durationMatch[2];
                                
                                document.getElementById('warranty_coverage').value = coverage;
                                document.getElementById('warranty_duration').value = duration;
                                document.getElementById('warranty_timeframe').value = timeframe;
                            }
                        }
                    }
                    
                    // Handle specs
                    const specsContainer = document.getElementById('specsContainer');
                    specsContainer.innerHTML = '';
                    
                    let specs = [];
                    console.log('Product description:', product.description);
                    console.log('Type of description:', typeof product.description);
                    
                    try {
                        specs = JSON.parse(product.description);
                        console.log('Parsed specs:', specs);
                        console.log('Is array?', Array.isArray(specs));
                        console.log('Array length:', specs.length);
                    } catch (e) {
                        console.log('JSON parse error:', e);
                        console.log('Error details:', e.message);
                        
                        // Try to handle case where description might be a string with comma-separated values
                        if (product.description && typeof product.description === 'string') {
                            // Check if it's a comma-separated string
                            if (product.description.includes(',')) {
                                specs = product.description.split(',').map(s => s.trim());
                                console.log('Split specs:', specs);
                            } else {
                                specs = [product.description];
                            }
                        } else {
                            specs = [];
                        }
                    }
                    
                    // Ensure specs is always an array
                    if (!Array.isArray(specs)) {
                        specs = [];
                    }
                    
                    // If we have specs, load them
                    if (specs.length > 0) {
                        specs.forEach((spec, index) => {
                            console.log(`Adding spec ${index}:`, spec);
                            console.log('Spec type:', typeof spec);
                            
                            const row = document.createElement('div');
                            row.className = 'spec-row';
                            row.style.cssText = 'display: flex; gap: 10px; margin-bottom: 10px;';
                            
                            // Create input element properly to handle special characters
                            const input = document.createElement('input');
                            input.type = 'text';
                            input.className = 'spec-input';
                            // Aggressive multi-layer cleaning for deeply nested encoding
                            const cleanSpec = (() => {
                                let cleaned = spec;
                                
                                // Multiple passes of HTML entity decoding using DOM
                                for (let i = 0; i < 5; i++) {
                                    const div = document.createElement('div');
                                    div.innerHTML = cleaned;
                                    cleaned = div.textContent || div.innerText || cleaned;
                                }
                                
                                // Remove all HTML entity patterns
                                cleaned = cleaned.replace(/&#\d+;/g, '');
                                cleaned = cleaned.replace(/&[a-zA-Z]+;/g, '');
                                
                                // Remove escape characters
                                cleaned = cleaned.replace(/\\/g, '');
                                
                                // Remove nested brackets and quotes aggressively
                                cleaned = cleaned.replace(/^[\[\"]+|[\]\"]+$/gm, ''); // Remove brackets and quotes at start/end
                                cleaned = cleaned.replace(/^"+|"+$/gm, ''); // Remove quotes at start/end
                                
                                return cleaned.trim();
                            })();
                            input.value = cleanSpec;
                            input.placeholder = 'e.g. Aperture: f/1.8';
                            input.required = true;
                            input.style.cssText = 'flex-grow: 1; padding: 10px; background-color: #050505; border: 1px solid #30363d; color: #c9d1d9; border-radius: 6px;';
                            
                            const button = document.createElement('button');
                            button.type = 'button';
                            button.className = 'btn btn-view';
                            button.textContent = '×';
                            button.style.cssText = 'padding: 0 12px; color: #f85149; border-color: #f85149; background-color: #21262d; border-radius: 6px; cursor: pointer;';
                            button.onclick = function() { this.parentElement.remove(); };
                            
                            row.appendChild(input);
                            row.appendChild(button);
                            specsContainer.appendChild(row);
                        });
                    } else {
                        // Add default spec fields for new product
                        addSpecField();
                    }
                    
                    // Show existing image if available
                    const imgPreview = document.getElementById('imgPreview');
                    if (product.image_path) {
                        imgPreview.src = '/current-system/' + product.image_path;
                        imgPreview.style.display = 'block';
                    } else {
                        imgPreview.style.display = 'none';
                    }
                    
                    // Show modal
                    openModal(true);
                    
                } else {
                    alert('Failed to load product data');
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Failed to load product data');
            }
        }

        // toggleForm function removed - replaced with openModal/closeModal

        function addSpecField() {
            const container = document.getElementById('specsContainer');
            const row = document.createElement('div');
            row.className = 'spec-row';
            row.style.cssText = 'display: flex; gap: 10px; margin-bottom: 10px;';
            row.innerHTML = `
                <input type="text" class="spec-input" placeholder="e.g. Aperture: f/1.8" required style="flex-grow: 1; padding: 10px; background-color: #050505; border: 1px solid #30363d; color: #c9d1d9; border-radius: 6px;">
                <button type="button" class="btn btn-view" onclick="this.parentElement.remove()" style="padding: 0 12px; color: #f85149; border-color: #f85149; background-color: #21262d; border-radius: 6px; cursor: pointer;">&times;</button>
            `;
            container.appendChild(row);
        }

        async function submitProduct(e) {
            e.preventDefault();
            const btn = e.target.querySelector('button[type="submit"]');
            const isEdit = document.getElementById('productId').value !== '';
            const originalText = btn.textContent;
            
            btn.textContent = 'Saving...';
            btn.disabled = true;

            const specsInputs = document.querySelectorAll('.spec-input');
            const specs = Array.from(specsInputs).map(i => i.value).filter(v => v.trim() !== '');
            if (specs.length === 0) {
                alert("Please add at least one specification.");
                btn.textContent = originalText;
                btn.disabled = false;
                return;
            }

            const formData = new FormData();
            formData.append('category', document.getElementById('category').value);
            formData.append('item_name', document.getElementById('item_name').value);
            formData.append('quantity', document.getElementById('quantity').value);
            formData.append('base_price', document.getElementById('base_price').value);
            formData.append('tax_inclusive_price', document.getElementById('tax_inclusive_price').value.replace('₱', ''));
            formData.append('warranty', 
                (document.getElementById('warranty_coverage')?.value.trim() || '') + " - " + 
                (document.getElementById('warranty_duration')?.value || '0') + " " + 
                (document.getElementById('warranty_timeframe')?.value || 'Days'));
            // Ensure specs are clean and properly formatted before saving
            const cleanSpecs = specs.map(spec => {
                let cleaned = spec;
                
                // Multiple passes of HTML entity decoding using DOM
                for (let i = 0; i < 5; i++) {
                    const div = document.createElement('div');
                    div.innerHTML = cleaned;
                    cleaned = div.textContent || div.innerText || cleaned;
                }
                
                // Remove all HTML entity patterns
                cleaned = cleaned.replace(/&#\d+;/g, '');
                cleaned = cleaned.replace(/&[a-zA-Z]+;/g, '');
                
                // Remove escape characters
                cleaned = cleaned.replace(/\\/g, '');
                
                // Remove nested brackets and quotes aggressively
                cleaned = cleaned.replace(/^[\[\"]+|[\]\"]+$/gm, ''); // Remove brackets and quotes at start/end
                cleaned = cleaned.replace(/^"+|"+$/gm, ''); // Remove quotes at start/end
                
                return cleaned.trim();
            });
            formData.append('description', JSON.stringify(cleanSpecs));

            // Add product ID for editing
            const productId = document.getElementById('productId').value;
            if (productId) {
                formData.append('id', productId);
            }

            // Only add image if a new one is uploaded
            const imageInput = document.getElementById('image');
            if (imageInput.files.length > 0) {
                formData.append('image', imageInput.files[0]);
            }

            try {
                const url = isEdit ? '/current-system/api/supplier/product/update' : '/current-system/api/supplier/product/add';
                const response = await fetch(url, {
                    method: 'POST',
                    body: formData
                });

                const result = await response.json();

                if (result.success || result.status === 'success') {
                    showSuccessNotification(isEdit ? 'Product updated successfully!' : 'Product added successfully!');
                    closeModal();
                    setTimeout(() => {
                        location.reload();
                    }, 1500);
                } else {
                    alert('Error: ' + (result.message || 'Unknown error'));
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Failed to ' + (isEdit ? 'update' : 'add') + ' product');
            } finally {
                btn.textContent = originalText;
                btn.disabled = false;
            }
        }

        function showSuccessNotification(message) {
            const notification = document.createElement('div');
            notification.style.cssText = `
                position: fixed; top: 20px; right: 20px; z-index: 1000;
                background: #10b981; color: white; padding: 16px 20px;
                border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.3);
                display: flex; align-items: center; gap: 12px;
                animation: slideIn 0.3s ease-out;
            `;
            notification.innerHTML = `
                <div style="background: rgba(255,255,255,0.2); width: 24px; height: 24px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">✓</div>
                <div><strong>Success!</strong><div style="font-size: 14px; opacity: 0.9;">${message}</div></div>
            `;
            
            document.body.appendChild(notification);
            
            setTimeout(() => {
                notification.remove();
            }, 3000);
        }

        // Add CSS animation
        const style = document.createElement('style');
        style.textContent = `
            @keyframes slideIn {
                from { transform: translateX(100%); opacity: 0; }
                to { transform: translateX(0); opacity: 1; }
            }
        `;
        document.head.appendChild(style);
    </script>
</body>
</html>
