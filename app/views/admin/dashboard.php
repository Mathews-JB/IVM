<div class="mb-6">
    <h3 class="text-lg font-semibold text-gray-700">System Overview & User Management</h3>
</div>

<!-- Statistics Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl shadow-lg p-6 text-white">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-blue-100 text-sm font-medium">Total Users</p>
                <h3 class="text-4xl font-bold mt-2"><?php echo $data['user_stats']->total_users; ?></h3>
            </div>
            <div class="bg-white bg-opacity-20 rounded-full p-4">
                <i class="fas fa-users text-3xl"></i>
            </div>
        </div>
    </div>

    <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl shadow-lg p-6 text-white">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-purple-100 text-sm font-medium">Administrators</p>
                <h3 class="text-4xl font-bold mt-2"><?php echo $data['user_stats']->admin_count; ?></h3>
            </div>
            <div class="bg-white bg-opacity-20 rounded-full p-4">
                <i class="fas fa-user-shield text-3xl"></i>
            </div>
        </div>
    </div>

    <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-xl shadow-lg p-6 text-white">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-green-100 text-sm font-medium">Active Users (7 days)</p>
                <h3 class="text-4xl font-bold mt-2"><?php echo $data['user_stats']->active_users; ?></h3>
            </div>
            <div class="bg-white bg-opacity-20 rounded-full p-4">
                <i class="fas fa-user-check text-3xl"></i>
            </div>
        </div>
    </div>

    <div class="bg-gradient-to-br from-orange-500 to-orange-600 rounded-xl shadow-lg p-6 text-white">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-orange-100 text-sm font-medium">Companies</p>
                <h3 class="text-4xl font-bold mt-2"><?php echo $data['total_companies']; ?></h3>
            </div>
            <div class="bg-white bg-opacity-20 rounded-full p-4">
                <i class="fas fa-building text-3xl"></i>
            </div>
        </div>
    </div>
</div>

<!-- Recent Users & System Info -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
    <!-- Recent Users -->
    <div class="bg-white rounded-xl shadow-md p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-xl font-bold text-gray-800">Recent Users</h3>
            <a href="<?php echo URL_ROOT; ?>/users" class="text-indigo-600 hover:text-indigo-800 text-sm font-semibold">
                View All <i class="fas fa-arrow-right ml-1"></i>
            </a>
        </div>
        <div class="space-y-3">
            <?php foreach ($data['recent_users'] as $user): ?>
            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition">
                <div class="flex items-center space-x-3">
                    <?php if ($user->profile_picture): ?>
                        <img src="<?php echo URL_ROOT; ?>/<?php echo $user->profile_picture; ?>" alt="Profile" class="w-10 h-10 rounded-full object-cover">
                    <?php else: ?>
                        <div class="w-10 h-10 bg-gradient-to-br from-purple-500 to-indigo-600 rounded-full flex items-center justify-center text-white font-bold">
                            <?php echo strtoupper(substr($user->full_name, 0, 1)); ?>
                        </div>
                    <?php endif; ?>
                    <div>
                        <p class="font-semibold text-gray-800 text-sm"><?php echo $user->full_name; ?></p>
                        <p class="text-xs text-gray-500">@<?php echo $user->username; ?></p>
                    </div>
                </div>
                <span class="px-2 py-1 bg-indigo-100 text-indigo-800 rounded text-xs font-semibold">
                    <?php echo ucfirst(str_replace('_', ' ', $user->role)); ?>
                </span>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- System Information -->
    <div class="bg-white rounded-xl shadow-md p-6">
        <h3 class="text-xl font-bold text-gray-800 mb-4">System Information</h3>
        <div class="space-y-3">
            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                <div class="flex items-center space-x-3">
                    <i class="fas fa-code text-indigo-600"></i>
                    <span class="text-gray-700">PHP Version</span>
                </div>
                <span class="font-semibold text-gray-900"><?php echo phpversion(); ?></span>
            </div>
            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                <div class="flex items-center space-x-3">
                    <i class="fas fa-database text-green-600"></i>
                    <span class="text-gray-700">Database</span>
                </div>
                <span class="font-semibold text-gray-900">MySQL</span>
            </div>
            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                <div class="flex items-center space-x-3">
                    <i class="fas fa-server text-blue-600"></i>
                    <span class="text-gray-700">Server</span>
                </div>
                <span class="font-semibold text-gray-900">XAMPP</span>
            </div>
            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                <div class="flex items-center space-x-3">
                    <i class="fas fa-calendar text-purple-600"></i>
                    <span class="text-gray-700">System Time</span>
                </div>
                <span class="font-semibold text-gray-900"><?php echo date('g:i A'); ?></span>
            </div>
        </div>
        <a href="<?php echo URL_ROOT; ?>/admin/systemInfo" class="block mt-4 text-center text-indigo-600 hover:text-indigo-800 text-sm font-semibold">
            View Detailed Info <i class="fas fa-arrow-right ml-1"></i>
        </a>
    </div>
</div>

<!-- User Distribution by Role -->
<div class="bg-white rounded-xl shadow-md p-6">
    <h3 class="text-xl font-bold text-gray-800 mb-4">User Distribution by Role</h3>
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <?php
        $roleCounts = [
            'super_admin' => 0,
            'admin' => 0,
            'manager' => 0,
            'staff' => 0
        ];
        foreach ($data['users'] as $user) {
            if (isset($roleCounts[$user->role])) {
                $roleCounts[$user->role]++;
            }
        }
        ?>
        <div class="text-center p-4 bg-red-50 rounded-lg">
            <i class="fas fa-user-shield text-4xl text-red-600 mb-2"></i>
            <p class="text-2xl font-bold text-gray-900"><?php echo $roleCounts['super_admin']; ?></p>
            <p class="text-sm text-gray-600">Super Admins</p>
        </div>
        <div class="text-center p-4 bg-orange-50 rounded-lg">
            <i class="fas fa-user-tie text-4xl text-orange-600 mb-2"></i>
            <p class="text-2xl font-bold text-gray-900"><?php echo $roleCounts['admin']; ?></p>
            <p class="text-sm text-gray-600">Admins</p>
        </div>
        <div class="text-center p-4 bg-blue-50 rounded-lg">
            <i class="fas fa-user-cog text-4xl text-blue-600 mb-2"></i>
            <p class="text-2xl font-bold text-gray-900"><?php echo $roleCounts['manager']; ?></p>
            <p class="text-sm text-gray-600">Managers</p>
        </div>
        <div class="text-center p-4 bg-green-50 rounded-lg">
            <i class="fas fa-user text-4xl text-green-600 mb-2"></i>
            <p class="text-2xl font-bold text-gray-900"><?php echo $roleCounts['staff']; ?></p>
            <p class="text-sm text-gray-600">Staff</p>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="mt-6 bg-gradient-to-r from-indigo-600 to-purple-600 rounded-xl shadow-lg p-6 text-white">
    <h3 class="text-xl font-bold mb-4">Quick Admin Actions</h3>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <a href="<?php echo URL_ROOT; ?>/users/add" class="bg-white bg-opacity-20 hover:bg-opacity-30 rounded-lg p-4 text-center transition">
            <i class="fas fa-user-plus text-3xl mb-2"></i>
            <p class="text-sm font-semibold">Add User</p>
        </a>
        <a href="<?php echo URL_ROOT; ?>/users" class="bg-white bg-opacity-20 hover:bg-opacity-30 rounded-lg p-4 text-center transition">
            <i class="fas fa-users-cog text-3xl mb-2"></i>
            <p class="text-sm font-semibold">Manage Users</p>
        </a>
        <a href="<?php echo URL_ROOT; ?>/settings" class="bg-white bg-opacity-20 hover:bg-opacity-30 rounded-lg p-4 text-center transition">
            <i class="fas fa-cog text-3xl mb-2"></i>
            <p class="text-sm font-semibold">Settings</p>
        </a>
        <a href="<?php echo URL_ROOT; ?>/reports" class="bg-white bg-opacity-20 hover:bg-opacity-30 rounded-lg p-4 text-center transition">
            <i class="fas fa-chart-line text-3xl mb-2"></i>
            <p class="text-sm font-semibold">Reports</p>
        </a>
    </div>
</div>
