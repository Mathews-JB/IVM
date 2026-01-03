<!-- Supplier Information -->
<div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-6">
    <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center">
        <i class="fas fa-truck mr-2 text-indigo-600"></i>
        Supplier Information
    </h3>
    
    <form id="purchaseOrderForm" action="<?php echo URL_ROOT; ?>/purchases/create" method="POST">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <?php if (!empty($data['branches'])): ?>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Branch <span class="text-red-500">*</span>
                </label>
                <select name="branch_id" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    <option value="">-- Select Branch --</option>
                    <?php foreach ($data['branches'] as $branch): ?>
                        <option value="<?php echo $branch->id; ?>" data-company-id="<?php echo $branch->company_id; ?>">
                            <?php echo $branch->name; ?> (<?php echo $branch->company_name ?? 'No Company'; ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <?php endif; ?>
            
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Supplier Name <span class="text-red-500">*</span>
                </label>
                <input type="text" name="supplier_name" required
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500"
                       placeholder="Enter supplier name">
            </div>
            
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Phone</label>
                <input type="text" name="supplier_phone"
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500"
                       placeholder="Supplier phone">
            </div>
            
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Email</label>
                <input type="email" name="supplier_email"
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500"
                       placeholder="Supplier email">
            </div>
        </div>
</div>

<!-- Add Products -->
<div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-6">
    <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center">
        <i class="fas fa-plus-circle mr-2 text-green-600"></i>
        Add Products
    </h3>
    
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="md:col-span-2">
            <label class="block text-sm font-semibold text-gray-700 mb-2">
                Select Product 
                <span class="text-gray-500 text-xs">(<?php echo count($data['products']); ?> products available)</span>
            </label>
            <select id="productSelect" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                <option value="">-- Select a product --</option>
                <?php if (empty($data['products'])): ?>
                    <option value="" disabled>No products found. Please add products first.</option>
                <?php else: ?>
            <?php foreach ($data['products'] as $product): ?>
            <option value="<?php echo $product->id; ?>" 
                    data-name="<?php echo htmlspecialchars($product->name); ?>"
                    data-sku="<?php echo htmlspecialchars($product->sku ?? ''); ?>"
                    data-price="<?php echo $product->price ?? 0; ?>"
                    data-company-id="<?php echo $product->company_id; ?>">
                <?php echo $product->name; ?> (<?php echo $product->sku ?? 'No SKU'; ?>) - K<?php echo number_format($product->price ?? 0, 2); ?>
            </option>
            <?php endforeach; ?>
        <?php endif; ?>
    </select>
</div>
        
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">Quantity</label>
            <input type="number" id="productQuantity" value="1" min="1"
                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
        </div>
        
        <div class="flex items-end">
            <button type="button" onclick="addProductToOrder()" 
                    class="w-full px-6 py-3 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition font-semibold">
                <i class="fas fa-plus mr-2"></i>Add to Order
            </button>
        </div>
    </div>
</div>
<!-- Order Items -->
<div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden mb-6">
    <div class="px-6 py-4 bg-gradient-to-r from-purple-50 to-indigo-50 border-b border-gray-200">
        <h3 class="text-lg font-bold text-gray-900 flex items-center">
            <i class="fas fa-shopping-cart mr-2 text-purple-600"></i>
            Order Items (<span id="itemCount">0</span>)
        </h3>
    </div>
    
    <div id="emptyState" class="p-8 text-center text-gray-500">
        <i class="fas fa-inbox text-4xl mb-2 text-gray-300"></i>
        <p>No items added yet. Select products above to add to order.</p>
    </div>
    
    <div id="orderItemsContainer" class="hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Product</th>
                        <th class="px-6 py-3 text-right text-xs font-semibold text-gray-700 uppercase">Unit Price</th>
                        <th class="px-6 py-3 text-center text-xs font-semibold text-gray-700 uppercase">Quantity</th>
                        <th class="px-6 py-3 text-right text-xs font-semibold text-gray-700 uppercase">Subtotal</th>
                        <th class="px-6 py-3 text-center text-xs font-semibold text-gray-700 uppercase">Action</th>
                    </tr>
                </thead>
                <tbody id="orderItemsTable" class="bg-white divide-y divide-gray-200">
                </tbody>
            </table>
        </div>
        
        <!-- Order Summary -->
        <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
            <div class="flex justify-between items-center">
                <span class="text-lg font-bold text-gray-900">Total Amount:</span>
                <span class="text-2xl font-bold text-indigo-600">K<span id="totalAmount">0.00</span></span>
            </div>
        </div>
    </div>
</div>
<!-- Submit Button -->
<div class="flex justify-end gap-4">
    <a href="<?php echo URL_ROOT; ?>/purchases" 
       class="px-6 py-3 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition font-semibold">
        Cancel
    </a>
    <button type="button" id="submitBtn" onclick="submitOrder(event)" disabled
            class="px-6 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 transition font-semibold disabled:bg-gray-300 disabled:cursor-not-allowed">
        <i class="fas fa-check mr-2"></i>Create Purchase Order
    </button>
</div>

<!-- Hidden inputs for form submission -->
<input type="hidden" name="items_json" id="itemsJson">
<input type="hidden" name="total_amount" id="totalAmountInput">
</form>

<script>
let orderItems = [];

function addProductToOrder() {
    const select = document.getElementById('productSelect');
    const quantity = parseInt(document.getElementById('productQuantity').value);
    
    if (!select.value) {
        alert('Please select a product');
        return;
    }
    
    if (quantity < 1) {
        alert('Quantity must be at least 1');
        return;
    }
    
    const option = select.options[select.selectedIndex];
    const productId = select.value;
    const productName = option.dataset.name;
    const productSku = option.dataset.sku;
    const unitPrice = parseFloat(option.dataset.price);
    
    console.log('Adding product:', {productId, productName, productSku, unitPrice, quantity});
    
    // Check if product already in order
    const existingIndex = orderItems.findIndex(item => item.product_id == productId);
    
    if (existingIndex >= 0) {
        // Update quantity
        orderItems[existingIndex].quantity += quantity;
        orderItems[existingIndex].subtotal = orderItems[existingIndex].quantity * orderItems[existingIndex].unit_price;
        alert('Product quantity updated!');
    } else {
        // Add new item
        orderItems.push({
            product_id: productId,
            name: productName,
            sku: productSku,
            quantity: quantity,
            unit_price: unitPrice,
            subtotal: quantity * unitPrice
        });
        alert('Product added to order!');
    }
    
    console.log('Current order items:', orderItems);
    
    // Reset form
    select.value = '';
    document.getElementById('productQuantity').value = 1;
    
    renderOrderItems();
}

function updateQuantity(index, newQuantity) {
    if (newQuantity < 1) return;
    orderItems[index].quantity = parseInt(newQuantity);
    orderItems[index].subtotal = orderItems[index].quantity * orderItems[index].unit_price;
    renderOrderItems();
}

function updatePrice(index, newPrice) {
    if (newPrice < 0) return;
    orderItems[index].unit_price = parseFloat(newPrice);
    orderItems[index].subtotal = orderItems[index].quantity * orderItems[index].unit_price;
    renderOrderItems();
}

function removeItem(index) {
    orderItems.splice(index, 1);
    renderOrderItems();
}

function renderOrderItems() {
    const tableBody = document.getElementById('orderItemsTable');
    const emptyState = document.getElementById('emptyState');
    const container = document.getElementById('orderItemsContainer');
    const submitBtn = document.getElementById('submitBtn');
    const itemCount = document.getElementById('itemCount');
    
    if (orderItems.length === 0) {
        emptyState.classList.remove('hidden');
        container.classList.add('hidden');
        submitBtn.disabled = true;
        itemCount.textContent = '0';
        return;
    }
    
    emptyState.classList.add('hidden');
    container.classList.remove('hidden');
    submitBtn.disabled = false;
    itemCount.textContent = orderItems.length;
    
    let html = '';
    let total = 0;
    
    orderItems.forEach((item, index) => {
        total += item.subtotal;
        html += `
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-4">
                    <div class="text-sm font-semibold text-gray-900">${item.name}</div>
                    <div class="text-xs text-gray-500">${item.sku || 'No SKU'}</div>
                </td>
                <td class="px-6 py-4 text-right">
                    <input type="number" value="${item.unit_price}" step="0.01" min="0"
                           onchange="updatePrice(${index}, this.value)"
                           class="w-24 px-2 py-1 border border-gray-300 rounded text-right">
                </td>
                <td class="px-6 py-4 text-center">
                    <input type="number" value="${item.quantity}" min="1"
                           onchange="updateQuantity(${index}, this.value)"
                           class="w-20 px-2 py-1 border border-gray-300 rounded text-center">
                </td>
                <td class="px-6 py-4 text-right">
                    <span class="text-sm font-semibold text-gray-900">K${item.subtotal.toFixed(2)}</span>
                </td>
                <td class="px-6 py-4 text-center">
                    <button type="button" onclick="removeItem(${index})" 
                            class="text-red-600 hover:text-red-800">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            </tr>
        `;
    });
    
    tableBody.innerHTML = html;
    document.getElementById('totalAmount').textContent = total.toFixed(2);
}

// Filter products based on selected branch (Super Admin)
const branchSelect = document.querySelector('select[name="branch_id"]');
if (branchSelect) {
    branchSelect.addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        // We need the company ID from the branch. 
        // Since we didn't output it directly in the option value, we need to add it or parse it.
        // Best way: Update the option to include data-company-id.
        // But since we can't easily change the PHP loop from here without context, let's assume we update the view loop as well.
        // Actually, let's use a simpler heuristic: filter by the company name text in brackets? No, unsafe.
        
        // Let's trigger a reload or rely on the data attribute we will add in the PHP part.
        const companyId = selectedOption.dataset.companyId; 
        console.log('Branch changed. Company ID:', companyId);
        filterProductsByCompany(companyId);
    });
}

function filterProductsByCompany(companyId) {
    const productSelect = document.getElementById('productSelect');
    const options = productSelect.options;
    let visibleCount = 0;
    
    // Reset selection
    productSelect.value = "";
    
    for (let i = 0; i < options.length; i++) {
        const option = options[i];
        if (option.value === "") continue; // Skip placeholder
        
        const productCompanyId = option.dataset.companyId;
        
        // If no companyId (standard user), show all (already pre-filtered by backend).
        // If super admin (companyId exists), filter.
        if (companyId && productCompanyId) {
            if (productCompanyId == companyId) {
                option.style.display = "";
                option.disabled = false;
                visibleCount++;
            } else {
                option.style.display = "none";
                option.disabled = true; // Disable to prevents selection via keyboard
            }
        } else {
            // No specific filter, show all
            option.style.display = "";
            option.disabled = false;
             visibleCount++;
        }
    }
    
    // Update label text if needed
    // document.querySelector('label span.text-gray-500').textContent = `(${visibleCount} products available)`;
}


// Manual Form Submission to ensure itemsJson is populated
function submitOrder(e) {
    e.preventDefault(); // Stop default button action
    
    console.log('Validating order...');
    if (orderItems.length === 0) {
        alert('Please add at least one item to the order');
        return false;
    }
    
    const total = orderItems.reduce((sum, item) => sum + item.subtotal, 0);
    
    // Populate hidden fields
    const itemsJsonInput = document.getElementById('itemsJson');
    const totalInput = document.getElementById('totalAmountInput');
    
    itemsJsonInput.value = JSON.stringify(orderItems);
    totalInput.value = total;
    
    console.log('Items JSON populated:', itemsJsonInput.value);
    
    // Submit the form programmatically
    document.getElementById('purchaseOrderForm').submit();
}

// Attach to submit button (change type to button in HTML or use listener on form logic)
// Logic: The default submit button usually works if the listener is correct.
// We will replace the listener.

const form = document.getElementById('purchaseOrderForm');
// Remove old listener if possible (hard via cloning), or just use the new onclick on button.
// We will update the button HTML to use onclick="submitOrder(event)"
</script>
