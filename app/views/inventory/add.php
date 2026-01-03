<div class="max-w-3xl mx-auto">
    <div class="bg-white rounded-xl shadow-md p-8">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Add New Product</h2>
        
        <form action="<?php echo URL_ROOT; ?>/inventory/add" method="post">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Company -->
                <div class="md:col-span-2">
                    <label class="block text-gray-700 text-sm font-semibold mb-2">
                        Company <span class="text-red-500">*</span>
                    </label>
                    <select name="company_id" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-600 <?php echo (!empty($data['company_err'])) ? 'border-red-500' : ''; ?>">
                        <option value="">Select Company</option>
                        <?php foreach ($data['companies'] as $company): ?>
                        <option value="<?php echo $company->id; ?>" <?php echo $data['company_id'] == $company->id ? 'selected' : ''; ?>>
                            <?php echo $company->name; ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                    <span class="text-red-500 text-sm"><?php echo $data['company_err']; ?></span>
                </div>

                <!-- Product Name -->
                <div class="md:col-span-2">
                    <label class="block text-gray-700 text-sm font-semibold mb-2">
                        Product Name <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="name" value="<?php echo $data['name']; ?>" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-600 <?php echo (!empty($data['name_err'])) ? 'border-red-500' : ''; ?>" placeholder="Enter product name">
                    <span class="text-red-500 text-sm"><?php echo $data['name_err']; ?></span>
                </div>

                <!-- SKU -->
                <div>
                    <label class="block text-gray-700 text-sm font-semibold mb-2">SKU</label>
                    <input type="text" name="sku" value="<?php echo $data['sku']; ?>" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-600" placeholder="Product SKU">
                </div>

                <!-- Type -->
                <div>
                    <label class="block text-gray-700 text-sm font-semibold mb-2">Type</label>
                    <select name="type" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-600">
                        <option value="stock" <?php echo $data['type'] == 'stock' ? 'selected' : ''; ?>>Stock Item</option>
                        <option value="service" <?php echo $data['type'] == 'service' ? 'selected' : ''; ?>>Service</option>
                        <option value="asset" <?php echo $data['type'] == 'asset' ? 'selected' : ''; ?>>Asset</option>
                    </select>
                </div>

                <!-- Unit -->
                <div>
                    <label class="block text-gray-700 text-sm font-semibold mb-2">Unit</label>
                    <input type="text" name="unit" value="<?php echo $data['unit']; ?>" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-600" placeholder="e.g., pcs, kg, hours">
                </div>

                <!-- Price -->
                <div>
                    <label class="block text-gray-700 text-sm font-semibold mb-2">
                        Unit Price (K) <span class="text-red-500">*</span>
                    </label>
                    <input type="number" name="price" value="<?php echo $data['price'] ?? '0.00'; ?>" step="0.01" min="0" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-600" placeholder="0.00" required>
                </div>

                <!-- Opening Stock (Initial Balance) -->
                <div>
                    <label class="block text-gray-700 text-sm font-semibold mb-2">
                        Opening Stock <span class="text-gray-400 text-xs font-normal">(Initial Quantity)</span>
                    </label>
                    <input type="number" name="opening_stock" value="<?php echo $data['opening_stock'] ?? '0'; ?>" min="0" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-600" placeholder="0">
                </div>

                <!-- Reorder Level -->
                <div>
                    <label class="block text-gray-700 text-sm font-semibold mb-2">Reorder Level</label>
                    <input type="number" name="reorder_level" value="<?php echo $data['reorder_level']; ?>" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-600" placeholder="Minimum stock level">
                </div>

                <!-- Description -->
                <div class="md:col-span-2">
                    <label class="block text-gray-700 text-sm font-semibold mb-2">Description</label>
                    <textarea name="description" rows="4" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-600" placeholder="Product description"><?php echo $data['description']; ?></textarea>
                </div>
            </div>

            <div class="flex items-center justify-end space-x-4 mt-8">
                <a href="<?php echo URL_ROOT; ?>/inventory" class="px-6 py-3 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition">
                    Cancel
                </a>
                <button type="submit" class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white px-6 py-3 rounded-lg hover:from-indigo-700 hover:to-purple-700 transition transform hover:scale-105">
                    <i class="fas fa-save mr-2"></i>Save Product
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const nameInput = document.querySelector('input[name="name"]');
    const companySelect = document.querySelector('select[name="company_id"]');
    const skuInput = document.querySelector('input[name="sku"]');
    
    // Track if user has manually edited the SKU
    let skuManuallyEdited = false;
    // Timeout for debounce
    let debounceTimer;

    // Check initial state
    if(skuInput.value.trim() !== '') {
        skuManuallyEdited = true;
    }

    skuInput.addEventListener('input', function() {
        if(this.value.trim() !== '') {
            skuManuallyEdited = true;
        } else {
            skuManuallyEdited = false;
        }
    });

    async function generateSKU() {
        if (skuManuallyEdited) return;

        const name = nameInput.value.trim();
        const companyId = companySelect.value;
        const companyName = companySelect.options[companySelect.selectedIndex].text.trim();

        if (!name || !companyId) {
            skuInput.value = '';
            return;
        }

        // 1. Determine Company Prefix
        let companyPrefix = '';
        const companyLower = companyName.toLowerCase();
        
        if (companyLower.includes('milotech')) {
            companyPrefix = 'MILO';
        } else if (companyLower.includes('maxxim')) {
            companyPrefix = 'MAX';
        } else if (companyLower.includes('mukurich')) {
            companyPrefix = 'MUK';
        } else {
            // Default to first 3 letters uppercase
            companyPrefix = companyName.substring(0, 3).toUpperCase();
        }

        // 2. Determine Product Prefix (First 3 letters)
        const productPrefix = name
            .toUpperCase()
            .replace(/[^A-Z0-9]/g, '') // Remove special chars
            .substring(0, 3);
            
        if (productPrefix.length < 1) return;

        // 3. Construct Base Prefix
        const skuPrefix = `${companyPrefix}-${productPrefix}`;

        // 4. Fetch Next Sequence from Backend
        try {
            const response = await fetch(`<?php echo URL_ROOT; ?>/inventory/ajaxGetNextSku?prefix=${encodeURIComponent(skuPrefix)}`);
            const data = await response.json();
            
            if (data.sequence) {
                skuInput.value = `${skuPrefix}-${data.sequence}`;
            }
        } catch (error) {
            console.error('Error fetching SKU sequence:', error);
            // Fallback if network fails
            skuInput.value = `${skuPrefix}-001`;
        }
    }

    function debouncedGenerate() {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(generateSKU, 500); // Wait 500ms after typing stops
    }

    nameInput.addEventListener('input', debouncedGenerate);
    companySelect.addEventListener('change', generateSKU); // No debounce needed for select
});
</script>
