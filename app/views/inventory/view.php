<!-- Product Details Header -->
<div class="mb-8">
    <div class="flex items-center justify-between">
        <div>
            <div class="flex items-center gap-3 mb-2">
                <a href="<?php echo URL_ROOT; ?>/inventory" class="text-gray-500 hover:text-gray-700">
                    <i class="fas fa-arrow-left"></i>
                </a>
                <h2 class="text-2xl font-bold text-gray-900"><?php echo $data['product']->name; ?></h2>
            </div>
            <p class="text-gray-500">Product Details and Inventory Information</p>
        </div>
        <div class="flex gap-3">
            <a href="<?php echo URL_ROOT; ?>/inventory/edit/<?php echo $data['product']->id; ?>" 
               class="bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700 transition flex items-center">
                <i class="fas fa-edit mr-2"></i>
                Edit Product
            </a>
        </div>
    </div>
</div>

<!-- Product Information Grid -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
    <!-- Main Product Info -->
    <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <h3 class="text-lg font-bold text-gray-900 mb-6 flex items-center">
            <i class="fas fa-info-circle text-indigo-600 mr-2"></i>
            Product Information
        </h3>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Product Name</label>
                <p class="mt-1 text-base font-medium text-gray-900"><?php echo $data['product']->name; ?></p>
            </div>
            
            <div>
                <label class="text-xs font-semibold text-gray-500 uppercase tracking-wide">SKU</label>
                <p class="mt-1 text-base font-mono font-medium text-gray-900 bg-gray-100 px-2 py-0.5 rounded inline-block">
                    <?php echo $data['product']->sku ?? 'N/A'; ?>
                </p>
            </div>
            
            <div>
                <label class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Company</label>
                <p class="mt-1">
                    <span class="px-2 py-0.5 inline-flex text-xs font-semibold rounded-full bg-blue-100 text-blue-800">
                        <?php echo $data['product']->company_name; ?>
                    </span>
                </p>
            </div>
            
            <div>
                <label class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Category</label>
                <p class="mt-1">
                    <?php if ($data['product']->category_name): ?>
                    <span class="px-2 py-0.5 inline-flex text-xs font-semibold rounded-full bg-purple-100 text-purple-800">
                        <?php echo $data['product']->category_name; ?>
                    </span>
                    <?php else: ?>
                    <span class="px-2 py-0.5 inline-flex text-xs font-semibold rounded-full bg-gray-100 text-gray-500">
                        Uncategorized
                    </span>
                    <?php endif; ?>
                </p>
            </div>
            
            <div>
                <label class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Type</label>
                <p class="mt-1">
                    <span class="px-2 py-0.5 inline-flex text-xs font-semibold rounded-full bg-green-100 text-green-800 capitalize">
                        <?php echo $data['product']->type; ?>
                    </span>
                </p>
            </div>
            
            <div>
                <label class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Unit</label>
                <p class="mt-1 text-base font-medium text-gray-900"><?php echo $data['product']->unit; ?></p>
            </div>
            
            <div class="md:col-span-2">
                <label class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Description</label>
                <p class="mt-1 text-sm text-gray-700 leading-relaxed">
                    <?php echo $data['product']->description ?: 'No description available'; ?>
                </p>
            </div>
        </div>
    </div>
    
    <!-- Quick Stats -->
    <div class="space-y-4">
        <!-- Reorder Level -->
        <div class="bg-gradient-to-br from-red-500 to-red-600 rounded-xl shadow-lg p-4 text-white">
            <div class="flex items-center justify-between mb-2">
                <div class="bg-white bg-opacity-20 rounded-lg p-2">
                    <i class="fas fa-exclamation-triangle text-xl"></i>
                </div>
                <span class="text-xs font-semibold bg-white bg-opacity-20 px-2 py-1 rounded-full">Min Stock</span>
            </div>
            <p class="text-2xl font-bold mb-1"><?php echo $data['product']->reorder_level; ?></p>
            <p class="text-red-100 text-xs">Reorder Threshold</p>
        </div>
        
        <!-- Total Stock -->
        <div class="bg-gradient-to-br from-indigo-500 to-indigo-600 rounded-xl shadow-lg p-4 text-white">
            <div class="flex items-center justify-between mb-2">
                <div class="bg-white bg-opacity-20 rounded-lg p-2">
                    <i class="fas fa-boxes text-xl"></i>
                </div>
                <span class="text-xs font-semibold bg-white bg-opacity-20 px-2 py-1 rounded-full">Total</span>
            </div>
            <p class="text-2xl font-bold mb-1">
                <?php 
                $total_stock = 0;
                foreach ($data['inventory'] as $inv) {
                    $total_stock += $inv->quantity;
                }
                echo $total_stock;
                ?>
            </p>
            <p class="text-indigo-100 text-xs">Across all branches</p>
        </div>
        
        <!-- Branches -->
        <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-xl shadow-lg p-4 text-white">
            <div class="flex items-center justify-between mb-2">
                <div class="bg-white bg-opacity-20 rounded-lg p-2">
                    <i class="fas fa-building text-xl"></i>
                </div>
                <span class="text-xs font-semibold bg-white bg-opacity-20 px-2 py-1 rounded-full">Locations</span>
            </div>
            <p class="text-2xl font-bold mb-1"><?php echo count($data['inventory']); ?></p>
            <p class="text-green-100 text-xs">Stocking this item</p>
        </div>
    </div>
</div>

<!-- Inventory by Branch -->
<div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
    <div class="px-6 py-4 bg-gradient-to-r from-gray-50 to-gray-100 border-b border-gray-200">
        <h3 class="text-lg font-bold text-gray-900 flex items-center">
            <i class="fas fa-warehouse text-indigo-600 mr-2"></i>
            Inventory by Branch
        </h3>
    </div>
    
    <?php if (count($data['inventory']) > 0): ?>
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Branch</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Quantity</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Last Updated</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                <?php foreach ($data['inventory'] as $inv): ?>
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 h-10 w-10 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-lg flex items-center justify-center">
                                <i class="fas fa-building text-white"></i>
                            </div>
                            <div class="ml-4">
                                <div class="text-sm font-semibold text-gray-900"><?php echo $inv->branch_name; ?></div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="text-2xl font-bold text-gray-900"><?php echo $inv->quantity; ?></span>
                        <span class="text-sm text-gray-500 ml-1"><?php echo $data['product']->unit; ?></span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <?php if ($inv->quantity <= $data['product']->reorder_level): ?>
                            <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                <i class="fas fa-exclamation-circle mr-1"></i>
                                Low Stock
                            </span>
                        <?php elseif ($inv->quantity <= ($data['product']->reorder_level * 2)): ?>
                            <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                <i class="fas fa-exclamation-triangle mr-1"></i>
                                Warning
                            </span>
                        <?php else: ?>
                            <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                <i class="fas fa-check-circle mr-1"></i>
                                In Stock
                            </span>
                        <?php endif; ?>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        <?php echo isset($inv->updated_at) ? date('M d, Y', strtotime($inv->updated_at)) : 'N/A'; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php else: ?>
    <div class="text-center py-12">
        <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <i class="fas fa-inbox text-4xl text-gray-400"></i>
        </div>
        <h3 class="text-lg font-semibold text-gray-900 mb-2">No Inventory Data</h3>
        <p class="text-gray-500">This product has not been stocked in any branch yet</p>
    </div>
    <?php endif; ?>
</div>
