<!-- Header Section -->
<div class="mb-6 md:mb-8">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h2 class="text-xl md:text-2xl font-bold text-gray-900">Sales Orders</h2>
            <p class="text-sm md:text-base text-gray-500 mt-1">Manage customer sales and orders</p>
        </div>
        <a href="<?php echo URL_ROOT; ?>/sales/create" class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white px-4 md:px-6 py-2 md:py-3 rounded-lg hover:from-indigo-700 hover:to-purple-700 transition shadow-lg flex items-center justify-center transform hover:scale-105 text-sm md:text-base">
            <i class="fas fa-plus mr-2"></i>
            New Sales Order
        </a>
    </div>
</div>

<!-- Stats Cards -->
<?php
$totalOrders = count($data['orders'] ?? []);
$pendingOrders = count(array_filter($data['orders'] ?? [], function($o) { return $o->status == 'pending'; }));
$totalRevenue = array_sum(array_map(function($o) { return $o->total_amount; }, $data['orders'] ?? []));
$todayOrders = count(array_filter($data['orders'] ?? [], function($o) { 
    return date('Y-m-d', strtotime($o->created_at)) == date('Y-m-d'); 
}));
?>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-gradient-to-br from-indigo-500 to-indigo-600 rounded-xl p-4 text-white shadow-lg">
        <div class="flex items-center justify-between mb-3">
            <div class="bg-white bg-opacity-20 rounded-lg p-2">
                <i class="fas fa-shopping-cart text-xl"></i>
            </div>
            <span class="text-xs font-semibold bg-white bg-opacity-20 px-2 py-1 rounded-full">Total</span>
        </div>
        <h3 class="text-2xl font-bold mb-1"><?php echo $totalOrders; ?></h3>
        <p class="text-indigo-100 text-xs">Total Sales Orders</p>
    </div>

    <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-xl p-4 text-white shadow-lg">
        <div class="flex items-center justify-between mb-3">
            <div class="bg-white bg-opacity-20 rounded-lg p-2">
                <i class="fas fa-check-circle text-xl"></i>
            </div>
            <span class="text-xs font-semibold bg-white bg-opacity-20 px-2 py-1 rounded-full">Revenue</span>
        </div>
        <h3 class="text-2xl font-bold mb-1">K<?php echo number_format($totalRevenue, 2); ?></h3>
        <p class="text-green-100 text-xs">Total Revenue</p>
    </div>

    <div class="bg-gradient-to-br from-yellow-500 to-yellow-600 rounded-xl p-4 text-white shadow-lg">
        <div class="flex items-center justify-between mb-3">
            <div class="bg-white bg-opacity-20 rounded-lg p-2">
                <i class="fas fa-clock text-xl"></i>
            </div>
            <span class="text-xs font-semibold bg-white bg-opacity-20 px-2 py-1 rounded-full">Pending</span>
        </div>
        <h3 class="text-2xl font-bold mb-1"><?php echo $pendingOrders; ?></h3>
        <p class="text-yellow-100 text-xs">Pending Orders</p>
    </div>

    <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl p-4 text-white shadow-lg">
        <div class="flex items-center justify-between mb-3">
            <div class="bg-white bg-opacity-20 rounded-lg p-2">
                <i class="fas fa-calendar-check text-xl"></i>
            </div>
            <span class="text-xs font-semibold bg-white bg-opacity-20 px-2 py-1 rounded-full">Today</span>
        </div>
        <h3 class="text-2xl font-bold mb-1"><?php echo $todayOrders; ?></h3>
        <p class="text-blue-100 text-xs">Orders Today</p>
    </div>
</div>

<!-- Filters -->
<div class="bg-white rounded-lg md:rounded-xl shadow-sm border border-gray-200 p-4 md:p-6 mb-6">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3 md:gap-4">
        <div class="flex-1">
            <div class="relative">
                <input type="text" id="searchOrders" placeholder="Search by order number or customer..." 
                       class="w-full pl-10 pr-4 py-2 md:py-3 text-sm md:text-base border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                <i class="fas fa-search absolute left-3 top-3 md:top-4 text-gray-400 text-sm md:text-base"></i>
            </div>
        </div>
        <div class="flex items-center gap-3">
            <select id="statusFilter" class="px-3 md:px-4 py-2 md:py-3 text-sm md:text-base border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                <option value="">All Status</option>
                <option value="pending">Pending</option>
                <option value="completed">Completed</option>
                <option value="cancelled">Cancelled</option>
            </select>
            <div class="relative group">
                <button id="exportMenuBtn" onclick="toggleExportMenu()" class="bg-green-600 text-white px-3 md:px-4 py-2 md:py-3 text-sm md:text-base rounded-lg hover:bg-green-700 transition transform hover:scale-105 shadow-lg flex items-center focus:outline-none">
                    <i class="fas fa-download mr-1 md:mr-2"></i>
                    Export
                    <i class="fas fa-chevron-down ml-1 md:ml-2"></i>
                </button>
                <div id="exportDropdown" class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-xl z-50 hidden border border-gray-100">
                    <a href="<?php echo URL_ROOT; ?>/sales/exportCsv" target="_blank" class="block px-4 py-3 text-gray-700 hover:bg-gray-50 hover:text-green-600 rounded-t-lg transition">
                        <i class="fas fa-file-excel mr-2 text-green-600"></i> Export to Excel
                    </a>
                    <button onclick="ExportUtils.exportPdf('salesTable', 'sales_orders.pdf', { orientation: 'landscape', header: 'Sales Orders Report' }); toggleExportMenu();" class="w-full text-left block px-4 py-3 text-gray-700 hover:bg-gray-50 hover:text-red-600 rounded-b-lg transition">
                        <i class="fas fa-file-pdf mr-2 text-red-600"></i> Export to PDF
                    </button>
                    <button onclick="window.print(); toggleExportMenu();" class="w-full text-left block px-4 py-3 text-gray-700 hover:bg-gray-50 hover:text-gray-600 rounded-b-lg transition border-t border-gray-100">
                        <i class="fas fa-print mr-2 text-gray-600"></i> Print
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Orders Table - Desktop -->
<div class="hidden md:block bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
    <?php if(!empty($orders)): ?>
    <div class="overflow-x-auto">
        <table id="salesTable" class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gradient-to-r from-gray-50 to-gray-100">
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Order #</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Customer</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Branch</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Total</th>
                    <th class="px-6 py-4 text-center text-xs font-semibold text-gray-700 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Date</th>
                    <th class="px-6 py-4 text-center text-xs font-semibold text-gray-700 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200" id="ordersTableBody">
                <?php foreach($orders as $order): ?>
                <tr class="hover:bg-gray-50 transition order-row" 
                    data-search="<?php echo strtolower($order->order_number . ' ' . $order->customer_name); ?>"
                    data-status="<?php echo $order->status; ?>">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="text-sm font-mono font-bold text-indigo-600 bg-indigo-50 px-2 py-1 rounded">
                            <?php echo $order->order_number; ?>
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 h-10 w-10 bg-gradient-to-br from-blue-500 to-purple-600 rounded-full flex items-center justify-center text-white font-semibold shadow-md">
                                <?php echo strtoupper(substr($order->customer_name, 0, 1)); ?>
                            </div>
                            <div class="ml-3">
                                <div class="text-sm font-semibold text-gray-900"><?php echo $order->customer_name; ?></div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                            <?php echo $order->branch_name; ?>
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="text-sm font-bold text-gray-900">K <?php echo number_format($order->total_amount, 2); ?></span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-center">
                        <?php
                        $statusConfig = [
                            'completed' => ['bg' => 'bg-green-100', 'text' => 'text-green-800', 'border' => 'border-green-200', 'icon' => 'fa-check-circle'],
                            'pending' => ['bg' => 'bg-yellow-100', 'text' => 'text-yellow-800', 'border' => 'border-yellow-200', 'icon' => 'fa-clock'],
                            'cancelled' => ['bg' => 'bg-red-100', 'text' => 'text-red-800', 'border' => 'border-red-200', 'icon' => 'fa-times-circle']
                        ];
                        $config = $statusConfig[$order->status] ?? $statusConfig['pending'];
                        ?>
                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-bold rounded-full <?php echo $config['bg'] . ' ' . $config['text']; ?> border <?php echo $config['border']; ?>">
                            <i class="fas <?php echo $config['icon']; ?> mr-1"></i>
                            <?php echo ucfirst($order->status); ?>
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                        <i class="fas fa-calendar mr-1 text-gray-400"></i>
                        <?php echo date('M j, Y', strtotime($order->created_at)); ?>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-center">
                        <a href="<?php echo URL_ROOT; ?>/sales/viewOrder/<?php echo $order->id; ?>" 
                           class="text-indigo-600 hover:text-indigo-900 hover:bg-indigo-50 p-2 rounded-lg transition inline-block mr-2" title="View">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="<?php echo URL_ROOT; ?>/sales/receipt/<?php echo $order->id; ?>" 
                           class="text-green-600 hover:text-green-900 hover:bg-green-50 p-2 rounded-lg transition inline-block" title="Receipt">
                            <i class="fas fa-receipt"></i>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php else: ?>
    <div class="text-center py-16">
        <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <i class="fas fa-shopping-cart text-5xl text-gray-400"></i>
        </div>
        <h3 class="text-lg font-semibold text-gray-900 mb-2">No Sales Orders Found</h3>
        <p class="text-gray-500 mb-6">Create your first sales order to get started</p>
        <a href="<?php echo URL_ROOT; ?>/sales/create" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-lg hover:from-indigo-700 hover:to-purple-700 transition shadow-lg">
            <i class="fas fa-plus mr-2"></i>
            Create First Order
        </a>
    </div>
    <?php endif; ?>
</div>

<!-- Orders Cards - Mobile -->
<div class="md:hidden space-y-4">
    <?php if(!empty($orders)): ?>
        <?php foreach($orders as $order): ?>
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 order-card" 
             data-search="<?php echo strtolower($order->order_number . ' ' . $order->customer_name); ?>"
             data-status="<?php echo $order->status; ?>">
            <div class="flex items-start justify-between mb-3">
                <div class="flex items-center">
                    <div class="h-10 w-10 bg-gradient-to-br from-blue-500 to-purple-600 rounded-full flex items-center justify-center text-white font-semibold text-sm">
                        <?php echo strtoupper(substr($order->customer_name, 0, 1)); ?>
                    </div>
                    <div class="ml-3">
                        <div class="text-sm font-semibold text-gray-900"><?php echo $order->customer_name; ?></div>
                        <div class="text-xs font-mono text-indigo-600"><?php echo $order->order_number; ?></div>
                    </div>
                </div>
                <?php
                $statusConfig = [
                    'completed' => ['bg' => 'bg-green-100', 'text' => 'text-green-800', 'icon' => 'fa-check-circle'],
                    'pending' => ['bg' => 'bg-yellow-100', 'text' => 'text-yellow-800', 'icon' => 'fa-clock'],
                    'cancelled' => ['bg' => 'bg-red-100', 'text' => 'text-red-800', 'icon' => 'fa-times-circle']
                ];
                $config = $statusConfig[$order->status] ?? $statusConfig['pending'];
                ?>
                <span class="px-2 py-1 inline-flex text-xs font-bold rounded-full <?php echo $config['bg'] . ' ' . $config['text']; ?>">
                    <i class="fas <?php echo $config['icon']; ?> mr-1"></i>
                    <?php echo ucfirst($order->status); ?>
                </span>
            </div>
            
            <div class="grid grid-cols-2 gap-3 mb-3">
                <div>
                    <div class="text-xs text-gray-500">Total Amount</div>
                    <div class="text-sm font-bold text-gray-900">K <?php echo number_format($order->total_amount, 2); ?></div>
                </div>
                <div>
                    <div class="text-xs text-gray-500">Branch</div>
                    <div class="text-sm font-semibold text-gray-900"><?php echo $order->branch_name; ?></div>
                </div>
            </div>
            
            <div class="flex items-center justify-between pt-3 border-t border-gray-200">
                <div class="text-xs text-gray-500">
                    <i class="fas fa-calendar mr-1"></i>
                    <?php echo date('M j, Y', strtotime($order->created_at)); ?>
                </div>
                <div class="flex items-center gap-2">
                    <a href="<?php echo URL_ROOT; ?>/sales/viewOrder/<?php echo $order->id; ?>" 
                       class="text-indigo-600 hover:bg-indigo-50 p-2 rounded-lg transition">
                        <i class="fas fa-eye"></i>
                    </a>
                    <a href="<?php echo URL_ROOT; ?>/sales/receipt/<?php echo $order->id; ?>" 
                       class="text-green-600 hover:bg-green-50 p-2 rounded-lg transition">
                        <i class="fas fa-receipt"></i>
                    </a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    <?php else: ?>
    <div class="text-center py-12 bg-white rounded-lg border border-gray-200">
        <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-3">
            <i class="fas fa-shopping-cart text-4xl text-gray-400"></i>
        </div>
        <h3 class="text-base font-semibold text-gray-900 mb-2">No Sales Orders</h3>
        <p class="text-sm text-gray-500 mb-4">Create your first order</p>
        <a href="<?php echo URL_ROOT; ?>/sales/create" class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-lg text-sm">
            <i class="fas fa-plus mr-2"></i>
            Create Order
        </a>
    </div>
    <?php endif; ?>
</div>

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
<!-- Search & Filter Script -->
<script>
// Search functionality
document.getElementById('searchOrders').addEventListener('input', function(e) {
    const searchTerm = e.target.value.toLowerCase();
    filterOrders();
});

// Status filter
document.getElementById('statusFilter').addEventListener('change', function(e) {
    filterOrders();
});

function filterOrders() {
    const searchTerm = document.getElementById('searchOrders').value.toLowerCase();
    const statusFilter = document.getElementById('statusFilter').value;
    
    // Desktop table rows
    const rows = document.querySelectorAll('.order-row');
    rows.forEach(row => {
        const searchData = row.getAttribute('data-search');
        const status = row.getAttribute('data-status');
        const matchesSearch = searchData.includes(searchTerm);
        const matchesStatus = !statusFilter || status === statusFilter;
        
        row.style.display = (matchesSearch && matchesStatus) ? '' : 'none';
    });
    
    // Mobile cards
    const cards = document.querySelectorAll('.order-card');
    cards.forEach(card => {
        const searchData = card.getAttribute('data-search');
        const status = card.getAttribute('data-status');
        const matchesSearch = searchData.includes(searchTerm);
        const matchesStatus = !statusFilter || status === statusFilter;
        
        card.style.display = (matchesSearch && matchesStatus) ? '' : 'none';
    });
}
</script>
