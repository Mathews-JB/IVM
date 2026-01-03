<!-- Header Section -->
<div class="mb-8">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">Inventory Stock Report</h2>
            <p class="text-gray-500 mt-1"><?php echo Session::get('role') == 'super_admin' ? 'Current stock levels across all branches and companies' : 'Current stock levels for your branch'; ?></p>
        </div>
        <div class="flex space-x-3">
            <button onclick="window.print()" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition flex items-center">
                <i class="fas fa-print mr-2"></i>
                Print
            </button>
            <a href="<?php echo URL_ROOT; ?>/reports" class="px-4 py-2 bg-indigo-100 text-indigo-700 rounded-lg hover:bg-indigo-200 transition flex items-center">
                <i class="fas fa-arrow-left mr-2"></i>
                Back to Reports
            </a>
        </div>
    </div>
</div>

<!-- Stats Cards -->
<?php
$totalProducts = count($products);
$totalStock = array_sum(array_map(function($p) { return $p->total_stock; }, $products));
$avgStock = $totalProducts > 0 ? round($totalStock / $totalProducts) : 0;
$uniqueCompanies = count(array_unique(array_map(function($p) { return $p->company_name; }, $products)));
?>

<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
    <!-- Total Products -->
    <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl p-6 text-white shadow-lg hover:shadow-xl transition transform hover:-translate-y-1">
        <div class="flex items-center justify-between mb-4">
            <div class="bg-white bg-opacity-20 rounded-lg p-3">
                <i class="fas fa-box text-2xl"></i>
            </div>
        </div>
        <h3 class="text-3xl font-bold mb-1"><?php echo $totalProducts; ?></h3>
        <p class="text-blue-100 text-sm">Total Products</p>
    </div>

    <!-- Total Stock -->
    <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-xl p-6 text-white shadow-lg hover:shadow-xl transition transform hover:-translate-y-1">
        <div class="flex items-center justify-between mb-4">
            <div class="bg-white bg-opacity-20 rounded-lg p-3">
                <i class="fas fa-boxes text-2xl"></i>
            </div>
        </div>
        <h3 class="text-3xl font-bold mb-1"><?php echo number_format($totalStock); ?></h3>
        <p class="text-green-100 text-sm">Total Stock Units</p>
    </div>

    <!-- Average Stock -->
    <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl p-6 text-white shadow-lg hover:shadow-xl transition transform hover:-translate-y-1">
        <div class="flex items-center justify-between mb-4">
            <div class="bg-white bg-opacity-20 rounded-lg p-3">
                <i class="fas fa-chart-line text-2xl"></i>
            </div>
        </div>
        <h3 class="text-3xl font-bold mb-1"><?php echo $avgStock; ?></h3>
        <p class="text-purple-100 text-sm">Average per Product</p>
    </div>

    <!-- Companies -->
    <div class="bg-gradient-to-br from-orange-500 to-orange-600 rounded-xl p-6 text-white shadow-lg hover:shadow-xl transition transform hover:-translate-y-1">
        <div class="flex items-center justify-between mb-4">
            <div class="bg-white bg-opacity-20 rounded-lg p-3">
                <i class="fas fa-building text-2xl"></i>
            </div>
        </div>
        <h3 class="text-3xl font-bold mb-1"><?php echo $uniqueCompanies; ?></h3>
        <p class="text-orange-100 text-sm">Companies</p>
    </div>
</div>

<!-- Filters -->
<?php if(Session::get('role') == 'super_admin'): ?>
<div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-6">
    <form action="<?php echo URL_ROOT; ?>/reports/stock" method="get" class="flex items-end space-x-4">
        <div class="flex-1">
            <label class="block text-sm font-semibold text-gray-700 mb-2">
                <i class="fas fa-building mr-2 text-indigo-500"></i>Filter by Company
            </label>
            <select name="company" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                <option value="">All Companies</option>
                <?php foreach($companies as $company): ?>
                    <option value="<?php echo $company->id; ?>" <?php echo $selected_company == $company->id ? 'selected' : ''; ?>>
                        <?php echo $company->name; ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <button type="submit" class="px-6 py-2 bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-lg hover:from-indigo-700 hover:to-purple-700 transition shadow-lg font-semibold">
            <i class="fas fa-filter mr-2"></i>Apply Filter
        </button>
    </form>
</div>
<?php endif; ?>

<!-- Report Table -->
<div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
    <?php if(!empty($products)): ?>
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gradient-to-r from-gray-50 to-gray-100">
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Product</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">SKU</th>
                    <th class="px-6 py-4 text-center text-xs font-semibold text-gray-700 uppercase tracking-wider">Category</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Company</th>
                    <th class="px-6 py-4 text-right text-xs font-semibold text-gray-700 uppercase tracking-wider">Total Stock</th>
                    <th class="px-6 py-4 text-right text-xs font-semibold text-gray-700 uppercase tracking-wider">Unit</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                <?php foreach($products as $product): ?>
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 h-10 w-10 bg-gradient-to-br from-blue-500 to-purple-600 rounded-lg flex items-center justify-center shadow-md">
                                <i class="fas fa-box text-white"></i>
                            </div>
                            <div class="ml-3">
                                <div class="text-sm font-semibold text-gray-900"><?php echo $product->name; ?></div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="text-sm font-mono text-gray-700 bg-gray-100 px-2 py-1 rounded">
                            <?php echo $product->sku; ?>
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-center">
                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                            <i class="fas fa-tag mr-1"></i>
                            <?php echo $product->category_name; ?>
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-purple-100 text-purple-800">
                            <i class="fas fa-building mr-1"></i>
                            <?php echo $product->company_name; ?>
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right">
                        <div class="flex items-center justify-end">
                            <span class="text-lg font-bold text-gray-900"><?php echo number_format($product->total_stock); ?></span>
                            <i class="fas fa-boxes text-green-500 ml-2 text-sm"></i>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right">
                        <span class="text-sm text-gray-600 bg-gray-100 px-2 py-1 rounded">
                            <?php echo $product->unit; ?>
                        </span>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot class="bg-gray-50 border-t-2 border-gray-300">
                <tr>
                    <td colspan="4" class="px-6 py-4 text-right text-sm font-bold text-gray-900">
                        Total:
                    </td>
                    <td class="px-6 py-4 text-right">
                        <span class="text-lg font-bold text-indigo-600"><?php echo number_format($totalStock); ?></span>
                    </td>
                    <td class="px-6 py-4 text-right text-sm text-gray-600">
                        units
                    </td>
                </tr>
            </tfoot>
        </table>
    </div>
    <?php else: ?>
    <div class="text-center py-16">
        <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <i class="fas fa-box-open text-5xl text-gray-400"></i>
        </div>
        <h3 class="text-lg font-semibold text-gray-900 mb-2">No Products Found</h3>
        <p class="text-gray-500 mb-6">No products match your current filter criteria</p>
        <a href="<?php echo URL_ROOT; ?>/reports/stock" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-lg hover:from-indigo-700 hover:to-purple-700 transition shadow-lg">
            <i class="fas fa-redo mr-2"></i>
            Reset Filters
        </a>
    </div>
    <?php endif; ?>
</div>
