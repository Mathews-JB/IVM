<!-- Header Section -->
<div class="mb-8">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">Products</h2>
            <p class="text-gray-500 mt-1">Manage your product inventory</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="<?php echo URL_ROOT; ?>/inventory/archive" class="bg-gray-600 text-white px-6 py-3 rounded-lg hover:bg-gray-700 transition transform hover:scale-105 shadow-lg flex items-center">
                <i class="fas fa-archive mr-2"></i>
                Archive
            </a>

            <div class="relative group">
                <button id="exportMenuBtn" onclick="toggleExportMenu()" class="bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700 transition transform hover:scale-105 shadow-lg flex items-center focus:outline-none">
                    <i class="fas fa-download mr-2"></i>
                    Export
                    <i class="fas fa-chevron-down ml-2"></i>
                </button>
                <div id="exportDropdown" class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-xl z-50 hidden border border-gray-100">
                    <a href="<?php echo URL_ROOT; ?>/inventory/exportProductsCsv" target="_blank" class="block px-4 py-3 text-gray-700 hover:bg-gray-50 hover:text-green-600 rounded-t-lg transition">
                        <i class="fas fa-file-excel mr-2 text-green-600"></i> Export to Excel
                    </a>
                    <button onclick="ExportUtils.exportPdf('productsTable', 'products_list.pdf', { orientation: 'landscape' }); toggleExportMenu();" class="w-full text-left block px-4 py-3 text-gray-700 hover:bg-gray-50 hover:text-red-600 rounded-b-lg transition">
                        <i class="fas fa-file-pdf mr-2 text-red-600"></i> Export to PDF
                    </button>
                </div>
            </div>

            <a href="<?php echo URL_ROOT; ?>/inventory/add" class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white px-6 py-3 rounded-lg hover:from-indigo-700 hover:to-purple-700 transition transform hover:scale-105 shadow-lg flex items-center">
                <i class="fas fa-plus mr-2"></i>
                Add New Product
            </a>
        </div>
    </div>
</div>

<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
    <!-- Total Products -->
    <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl p-4 text-white shadow-lg hover:shadow-xl transition transform hover:-translate-y-1">
        <div class="flex items-center justify-between mb-3">
            <div class="bg-white bg-opacity-20 rounded-lg p-2">
                <i class="fas fa-box text-xl"></i>
            </div>
        </div>
        <h3 class="text-2xl font-bold mb-1"><?php echo count($data['products']); ?></h3>
        <p class="text-blue-100 text-xs">Total Products</p>
    </div>
    
    <!-- Categories -->
    <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl p-4 text-white shadow-lg hover:shadow-xl transition transform hover:-translate-y-1">
        <div class="flex items-center justify-between mb-3">
            <div class="bg-white bg-opacity-20 rounded-lg p-2">
                <i class="fas fa-tags text-xl"></i>
            </div>
        </div>
        <h3 class="text-2xl font-bold mb-1"><?php echo count(array_unique(array_column($data['products'], 'category_name'))); ?></h3>
        <p class="text-purple-100 text-xs">Categories</p>
    </div>
    
    <!-- Companies -->
    <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-xl p-4 text-white shadow-lg hover:shadow-xl transition transform hover:-translate-y-1">
        <div class="flex items-center justify-between mb-3">
            <div class="bg-white bg-opacity-20 rounded-lg p-2">
                <i class="fas fa-building text-xl"></i>
            </div>
        </div>
        <h3 class="text-2xl font-bold mb-1"><?php echo count($data['companies']); ?></h3>
        <p class="text-green-100 text-xs">Companies</p>
    </div>
    
    <!-- Product Types -->
    <div class="bg-gradient-to-br from-yellow-500 to-orange-500 rounded-xl p-4 text-white shadow-lg hover:shadow-xl transition transform hover:-translate-y-1">
        <div class="flex items-center justify-between mb-3">
            <div class="bg-white bg-opacity-20 rounded-lg p-2">
                <i class="fas fa-layer-group text-xl"></i>
            </div>
        </div>
        <h3 class="text-2xl font-bold mb-1"><?php echo count(array_unique(array_column($data['products'], 'type'))); ?></h3>
        <p class="text-yellow-100 text-xs">Product Types</p>
    </div>
</div>

<!-- Filters and Search -->
<div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-6">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div class="flex-1">
            <div class="relative">
                <input type="text" id="searchProducts" placeholder="Search products by name or SKU..." 
                       class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                <i class="fas fa-search absolute left-3 top-4 text-gray-400"></i>
            </div>
        </div>
        <div class="flex items-center gap-3">
            <?php if (Session::get('role') == 'super_admin'): ?>
            <form method="GET" class="flex items-center">
                <select name="company" class="px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500" onchange="this.form.submit()">
                    <option value="">All Companies</option>
                    <?php foreach ($data['companies'] as $company): ?>
                    <option value="<?php echo $company->id; ?>" <?php echo $data['selected_company'] == $company->id ? 'selected' : ''; ?>>
                        <?php echo $company->name; ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </form>
            <?php endif; ?>
            <button class="px-4 py-3 border border-gray-300 rounded-lg hover:bg-gray-50 transition">
                <i class="fas fa-filter text-gray-600"></i>
            </button>
        </div>
    </div>
</div>

<!-- Products Grid/Table -->
<div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
    <?php if (count($data['products']) > 0): ?>
    <div class="overflow-x-auto">
        <table id="productsTable" class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gradient-to-r from-gray-50 to-gray-100">
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Product</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">SKU</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Company</th>
                    <th class="px-6 py-4 text-center text-xs font-semibold text-gray-700 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Type</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Unit</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Reorder Level</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Price (K)</th>
                    <th class="px-6 py-4 text-center text-xs font-semibold text-gray-700 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200" id="productsTableBody">
                <?php foreach ($data['products'] as $product): ?>
                <tr class="hover:bg-gray-50 transition product-row" data-name="<?php echo strtolower($product->name); ?>" data-sku="<?php echo strtolower($product->sku ?? ''); ?>">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 h-12 w-12 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-lg flex items-center justify-center shadow-md">
                                <i class="fas fa-box text-white text-lg"></i>
                            </div>
                            <div class="ml-4">
                                <div class="text-sm font-semibold text-gray-900"><?php echo $product->name; ?></div>
                                <div class="text-xs text-gray-500"><?php echo $product->sku ?? 'No SKU'; ?></div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="text-sm font-mono text-gray-700 bg-gray-100 px-2 py-1 rounded"><?php echo $product->sku ?? 'N/A'; ?></span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                            <?php echo $product->company_name; ?>
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-center">
                        <?php if (isset($product->is_active) && $product->is_active == 1): ?>
                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-bold rounded-full bg-green-100 text-green-800 border border-green-200">
                            <i class="fas fa-check-circle mr-1"></i>
                            Active
                        </span>
                        <?php else: ?>
                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-bold rounded-full bg-red-100 text-red-800 border border-red-200">
                            <i class="fas fa-times-circle mr-1"></i>
                            Inactive
                        </span>
                        <?php endif; ?>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-purple-100 text-purple-800 capitalize">
                            <?php echo $product->type; ?>
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 font-medium">
                        <?php echo $product->unit; ?>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-orange-100 text-orange-800">
                            <?php echo $product->reorder_level; ?>
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="text-sm font-semibold text-green-700">K<?php echo number_format($product->price ?? 0, 2); ?></span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-center">
                        <div class="flex items-center justify-center space-x-3">
                            <?php if (isset($product->is_active) && $product->is_active == 1): ?>
                                <!-- Active product actions -->
                                <a href="<?php echo URL_ROOT; ?>/inventory/viewProduct/<?php echo $product->id; ?>" 
                                   class="text-blue-600 hover:text-blue-900 hover:bg-blue-50 p-2 rounded-lg transition" title="View Details">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="<?php echo URL_ROOT; ?>/inventory/edit/<?php echo $product->id; ?>" 
                                   class="text-indigo-600 hover:text-indigo-900 hover:bg-indigo-50 p-2 rounded-lg transition" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form method="POST" action="<?php echo URL_ROOT; ?>/inventory/delete/<?php echo $product->id; ?>" 
                                      class="inline" onsubmit="return confirm('Deactivate this product? It will be hidden from lists but historical data will be preserved.');">
                                    <button type="submit" class="text-orange-600 hover:text-orange-900 hover:bg-orange-50 p-2 rounded-lg transition" title="Deactivate">
                                        <i class="fas fa-ban"></i>
                                    </button>
                                </form>
                            <?php else: ?>
                                <!-- Inactive product actions -->
                                <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-600">
                                    <i class="fas fa-ban mr-1"></i>
                                    Deactivated
                                </span>
                                <form method="POST" action="<?php echo URL_ROOT; ?>/inventory/reactivate/<?php echo $product->id; ?>" 
                                      class="inline" onsubmit="return confirm('Reactivate this product? It will appear in active lists again.');">
                                    <button type="submit" class="text-green-600 hover:text-green-900 hover:bg-green-50 p-2 rounded-lg transition" title="Reactivate">
                                        <i class="fas fa-check-circle"></i>
                                    </button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php else: ?>
    <div class="text-center py-16">
        <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <i class="fas fa-box-open text-5xl text-gray-400"></i>
        </div>
        <h3 class="text-lg font-semibold text-gray-900 mb-2">No Products Found</h3>
        <p class="text-gray-500 mb-6">Get started by adding your first product to the inventory</p>
        <a href="<?php echo URL_ROOT; ?>/inventory/add" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-lg hover:from-indigo-700 hover:to-purple-700 transition shadow-lg">
            <i class="fas fa-plus mr-2"></i>
            Add Your First Product
        </a>
    </div>
    <?php endif; ?>
</div>

<script src="<?php echo URL_ROOT; ?>/js/export-utils.js"></script>
<script>
function toggleExportMenu() {
    const dropdown = document.getElementById('exportDropdown');
    dropdown.classList.toggle('hidden');
}

window.addEventListener('click', function(e) {
    const btn = document.getElementById('exportMenuBtn');
    const dropdown = document.getElementById('exportDropdown');
    if (!btn.contains(e.target) && !dropdown.contains(e.target)) {
        dropdown.classList.add('hidden');
    }
});
</script>
<script>
document.getElementById('searchProducts').addEventListener('input', function(e) {
    const searchTerm = e.target.value.toLowerCase();
    const rows = document.querySelectorAll('.product-row');
    
    rows.forEach(row => {
        const name = row.getAttribute('data-name');
        const sku = row.getAttribute('data-sku');
        
        if (name.includes(searchTerm) || sku.includes(searchTerm)) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
});
</script>
