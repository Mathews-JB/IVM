<!-- Header Section -->
<div class="mb-8">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">Companies</h2>
            <p class="text-gray-500 mt-1">Manage all companies and business partners</p>
        </div>
        <a href="<?php echo URL_ROOT; ?>/companies/add" class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white px-6 py-3 rounded-lg hover:from-indigo-700 hover:to-purple-700 transition shadow-lg flex items-center transform hover:scale-105">
            <i class="fas fa-plus mr-2"></i>
            Add New Company
        </a>
    </div>
</div>

<!-- Stats Cards -->
<?php
$totalCompanies = count($companies);
$withEmail = count(array_filter($companies, function($c) { return !empty($c->email); }));
$withPhone = count(array_filter($companies, function($c) { return !empty($c->phone); }));
$withAddress = count(array_filter($companies, function($c) { return !empty($c->address); }));
?>

<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
    <!-- Total Companies -->
    <div class="bg-gradient-to-br from-indigo-500 to-indigo-600 rounded-xl p-4 text-white shadow-lg hover:shadow-xl transition transform hover:-translate-y-1">
        <div class="flex items-center justify-between mb-3">
            <div class="bg-white bg-opacity-20 rounded-lg p-2">
                <i class="fas fa-building text-xl"></i>
            </div>
        </div>
        <h3 class="text-2xl font-bold mb-1"><?php echo $totalCompanies; ?></h3>
        <p class="text-indigo-100 text-xs">Total Companies</p>
    </div>

    <!-- With Email -->
    <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl p-4 text-white shadow-lg hover:shadow-xl transition transform hover:-translate-y-1">
        <div class="flex items-center justify-between mb-3">
            <div class="bg-white bg-opacity-20 rounded-lg p-2">
                <i class="fas fa-envelope text-xl"></i>
            </div>
        </div>
        <h3 class="text-2xl font-bold mb-1"><?php echo $withEmail; ?></h3>
        <p class="text-blue-100 text-xs">With Email</p>
    </div>

    <!-- With Phone -->
    <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-xl p-4 text-white shadow-lg hover:shadow-xl transition transform hover:-translate-y-1">
        <div class="flex items-center justify-between mb-3">
            <div class="bg-white bg-opacity-20 rounded-lg p-2">
                <i class="fas fa-phone text-xl"></i>
            </div>
        </div>
        <h3 class="text-2xl font-bold mb-1"><?php echo $withPhone; ?></h3>
        <p class="text-green-100 text-xs">With Phone</p>
    </div>

    <!-- With Address -->
    <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl p-4 text-white shadow-lg hover:shadow-xl transition transform hover:-translate-y-1">
        <div class="flex items-center justify-between mb-3">
            <div class="bg-white bg-opacity-20 rounded-lg p-2">
                <i class="fas fa-map-marker-alt text-xl"></i>
            </div>
        </div>
        <h3 class="text-2xl font-bold mb-1"><?php echo $withAddress; ?></h3>
        <p class="text-purple-100 text-xs">With Address</p>
    </div>
</div>

<!-- Search Bar -->
<div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-6">
    <div class="relative">
        <input type="text" id="searchCompanies" placeholder="Search by company name, email, or phone..." 
               class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
        <i class="fas fa-search absolute left-3 top-4 text-gray-400"></i>
    </div>
</div>

<!-- Companies Table -->
<div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
    <?php if(!empty($companies)): ?>
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gradient-to-r from-gray-50 to-gray-100">
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Company Name</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Email</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Phone</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Address</th>
                    <th class="px-6 py-4 text-center text-xs font-semibold text-gray-700 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200" id="companiesTableBody">
                <?php foreach($companies as $company): ?>
                <tr class="hover:bg-gray-50 transition company-row" 
                    data-search="<?php echo strtolower($company->name . ' ' . ($company->email ?? '') . ' ' . ($company->phone ?? '')); ?>">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 h-12 w-12 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-lg flex items-center justify-center shadow-md">
                                <i class="fas fa-building text-white text-lg"></i>
                            </div>
                            <div class="ml-4">
                                <div class="text-sm font-semibold text-gray-900"><?php echo $company->name; ?></div>
                                <div class="text-xs text-gray-500">
                                    <i class="fas fa-briefcase mr-1"></i>Business Partner
                                </div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <?php if ($company->email): ?>
                        <div class="flex items-center text-sm text-gray-900">
                            <i class="fas fa-envelope mr-2 text-blue-500"></i>
                            <a href="mailto:<?php echo $company->email; ?>" class="hover:text-indigo-600">
                                <?php echo $company->email; ?>
                            </a>
                        </div>
                        <?php else: ?>
                        <span class="text-sm text-gray-400">No email</span>
                        <?php endif; ?>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <?php if ($company->phone): ?>
                        <div class="flex items-center text-sm text-gray-900">
                            <i class="fas fa-phone mr-2 text-green-500"></i>
                            <a href="tel:<?php echo $company->phone; ?>" class="hover:text-indigo-600">
                                <?php echo $company->phone; ?>
                            </a>
                        </div>
                        <?php else: ?>
                        <span class="text-sm text-gray-400">No phone</span>
                        <?php endif; ?>
                    </td>
                    <td class="px-6 py-4">
                        <?php if ($company->address): ?>
                        <div class="flex items-start text-sm text-gray-900 max-w-xs">
                            <i class="fas fa-map-marker-alt mr-2 text-purple-500 mt-1"></i>
                            <span class="line-clamp-2"><?php echo $company->address; ?></span>
                        </div>
                        <?php else: ?>
                        <span class="text-sm text-gray-400">No address</span>
                        <?php endif; ?>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-center">
                        <div class="flex items-center justify-center space-x-3">
                            <a href="<?php echo URL_ROOT; ?>/companies/edit/<?php echo $company->id; ?>" 
                               class="text-indigo-600 hover:text-indigo-900 hover:bg-indigo-50 p-2 rounded-lg transition" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="<?php echo URL_ROOT; ?>/companies/delete/<?php echo $company->id; ?>" 
                                  method="post" class="inline" onsubmit="return confirm('Are you sure you want to delete this company?');">
                                <button type="submit" class="text-red-600 hover:text-red-900 hover:bg-red-50 p-2 rounded-lg transition" title="Delete">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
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
            <i class="fas fa-building text-5xl text-gray-400"></i>
        </div>
        <h3 class="text-lg font-semibold text-gray-900 mb-2">No Companies Found</h3>
        <p class="text-gray-500 mb-6">Get started by adding your first company</p>
        <a href="<?php echo URL_ROOT; ?>/companies/add" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-lg hover:from-indigo-700 hover:to-purple-700 transition shadow-lg">
            <i class="fas fa-plus mr-2"></i>
            Add First Company
        </a>
    </div>
    <?php endif; ?>
</div>

<!-- Search Script -->
<script>
document.getElementById('searchCompanies').addEventListener('input', function(e) {
    const searchTerm = e.target.value.toLowerCase();
    const rows = document.querySelectorAll('.company-row');
    
    rows.forEach(row => {
        const searchData = row.getAttribute('data-search');
        if (searchData.includes(searchTerm)) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
});
</script>
