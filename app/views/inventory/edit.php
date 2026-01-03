<div class="max-w-3xl mx-auto">
    <div class="bg-white rounded-xl shadow-md p-8">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Edit Product</h2>
        
        <form action="<?php echo URL_ROOT; ?>/inventory/edit/<?php echo $data['id']; ?>" method="post">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Company (Read-only) -->
                <div class="md:col-span-2">
                    <label class="block text-gray-700 text-sm font-semibold mb-2">Company</label>
                    <input type="text" value="<?php echo $data['product']->company_name; ?>" class="w-full px-4 py-3 border border-gray-300 rounded-lg bg-gray-100" readonly>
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

                <input type="hidden" name="category_id" value="<?php echo $data['category_id']; ?>">
            </div>

            <div class="flex items-center justify-end space-x-4 mt-8">
                <a href="<?php echo URL_ROOT; ?>/inventory" class="px-6 py-3 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition">
                    Cancel
                </a>
                <button type="submit" class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white px-6 py-3 rounded-lg hover:from-indigo-700 hover:to-purple-700 transition transform hover:scale-105">
                    <i class="fas fa-save mr-2"></i>Update Product
                </button>
            </div>
        </form>
    </div>
</div>
