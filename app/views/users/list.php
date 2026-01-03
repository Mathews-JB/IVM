<!-- Header Section -->
<div class="mb-8">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">Users</h2>
            <p class="text-gray-500 mt-1">Manage system users and permissions</p>
        </div>
        <div class="flex space-x-3">
            <?php if (Session::get('role') == 'super_admin'): ?>
            <a href="<?php echo URL_ROOT; ?>/users/deactivated" class="bg-gray-100 text-gray-700 px-4 py-3 rounded-lg hover:bg-gray-200 transition flex items-center shadow-sm" title="View Deactivated Users">
                <i class="fas fa-trash-alt mr-2"></i>
                Trash
            </a>
            <?php endif; ?>
            <div class="inline-flex rounded-md shadow-sm" role="group">
                <a href="<?php echo URL_ROOT; ?>/users/invite" class="bg-white text-indigo-600 border border-indigo-200 px-6 py-3 rounded-l-lg hover:bg-indigo-50 transition flex items-center">
                    <i class="fas fa-paper-plane mr-2"></i>
                    Invite User
                </a>
                <a href="<?php echo URL_ROOT; ?>/users/invitations" class="bg-indigo-50 text-indigo-700 border-t border-b border-r border-indigo-200 px-4 py-3 rounded-r-lg hover:bg-indigo-100 transition flex items-center" title="View Invitation History">
                    <i class="fas fa-history"></i>
                </a>
            </div>
            <a href="<?php echo URL_ROOT; ?>/users/add" class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white px-6 py-3 rounded-lg hover:from-indigo-700 hover:to-purple-700 transition shadow-lg flex items-center transform hover:scale-105">
                <i class="fas fa-user-plus mr-2"></i>
                Add New User
            </a>
        </div>
    </div>
</div>

<!-- Stats Cards -->
<?php
$totalUsers = count($data['users']);
$adminCount = count(array_filter($data['users'], function($u) { return in_array($u->role, ['super_admin', 'admin']); }));
$managerCount = count(array_filter($data['users'], function($u) { return $u->role == 'manager'; }));
$staffCount = count(array_filter($data['users'], function($u) { return $u->role == 'staff'; }));
?>

<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
    <!-- Total Users -->
    <div class="bg-gradient-to-br from-indigo-500 to-indigo-600 rounded-xl p-4 text-white shadow-lg hover:shadow-xl transition transform hover:-translate-y-1">
        <div class="flex items-center justify-between mb-3">
            <div class="bg-white bg-opacity-20 rounded-lg p-2">
                <i class="fas fa-users text-xl"></i>
            </div>
        </div>
        <h3 class="text-2xl font-bold mb-1"><?php echo $totalUsers; ?></h3>
        <p class="text-indigo-100 text-xs">Total Users</p>
    </div>

    <!-- Admins -->
    <div class="bg-gradient-to-br from-red-500 to-orange-500 rounded-xl p-4 text-white shadow-lg hover:shadow-xl transition transform hover:-translate-y-1">
        <div class="flex items-center justify-between mb-3">
            <div class="bg-white bg-opacity-20 rounded-lg p-2">
                <i class="fas fa-user-shield text-xl"></i>
            </div>
        </div>
        <h3 class="text-2xl font-bold mb-1"><?php echo $adminCount; ?></h3>
        <p class="text-red-100 text-xs">Administrators</p>
    </div>

    <!-- Managers -->
    <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl p-4 text-white shadow-lg hover:shadow-xl transition transform hover:-translate-y-1">
        <div class="flex items-center justify-between mb-3">
            <div class="bg-white bg-opacity-20 rounded-lg p-2">
                <i class="fas fa-user-tie text-xl"></i>
            </div>
        </div>
        <h3 class="text-2xl font-bold mb-1"><?php echo $managerCount; ?></h3>
        <p class="text-blue-100 text-xs">Managers</p>
    </div>

    <!-- Staff -->
    <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-xl p-4 text-white shadow-lg hover:shadow-xl transition transform hover:-translate-y-1">
        <div class="flex items-center justify-between mb-3">
            <div class="bg-white bg-opacity-20 rounded-lg p-2">
                <i class="fas fa-user text-xl"></i>
            </div>
        </div>
        <h3 class="text-2xl font-bold mb-1"><?php echo $staffCount; ?></h3>
        <p class="text-green-100 text-xs">Staff Members</p>
    </div>
</div>

<!-- Search Bar -->
<div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-6">
    <div class="relative">
        <input type="text" id="searchUsers" placeholder="Search by name, username, or role..." 
               class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
        <i class="fas fa-search absolute left-3 top-4 text-gray-400"></i>
    </div>
</div>

<!-- Users Table -->
<div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
    <?php if (count($data['users']) > 0): ?>
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gradient-to-r from-gray-50 to-gray-100">
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">User</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Username</th>
                    <th class="px-6 py-4 text-center text-xs font-semibold text-gray-700 uppercase tracking-wider">Role</th>
                    <th class="px-6 py-4 text-center text-xs font-semibold text-gray-700 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Branch</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Company</th>
                    <th class="px-6 py-4 text-center text-xs font-semibold text-gray-700 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200" id="usersTableBody">
                <?php foreach ($data['users'] as $user): ?>
                <tr class="hover:bg-gray-50 transition user-row" 
                    data-search="<?php echo strtolower($user->full_name . ' ' . $user->username . ' ' . $user->role); ?>">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 h-12 w-12 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-full flex items-center justify-center text-white font-bold text-lg shadow-md">
                                <?php echo strtoupper(substr($user->full_name, 0, 1)); ?>
                            </div>
                            <div class="ml-4">
                                <div class="text-sm font-semibold text-gray-900"><?php echo $user->full_name; ?></div>
                                <div class="text-xs text-gray-500">
                                    <i class="fas fa-envelope mr-1"></i><?php echo $user->email ?? 'No email'; ?>
                                </div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="text-sm font-mono text-gray-700 bg-gray-100 px-2 py-1 rounded">
                            @<?php echo $user->username; ?>
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-center">
                        <?php
                        $roleConfig = [
                            'super_admin' => ['bg' => 'bg-red-100', 'text' => 'text-red-800', 'border' => 'border-red-200', 'icon' => 'fa-crown'],
                            'admin' => ['bg' => 'bg-orange-100', 'text' => 'text-orange-800', 'border' => 'border-orange-200', 'icon' => 'fa-user-shield'],
                            'manager' => ['bg' => 'bg-blue-100', 'text' => 'text-blue-800', 'border' => 'border-blue-200', 'icon' => 'fa-user-tie'],
                            'staff' => ['bg' => 'bg-green-100', 'text' => 'text-green-800', 'border' => 'border-green-200', 'icon' => 'fa-user']
                        ];
                        $config = $roleConfig[$user->role] ?? ['bg' => 'bg-gray-100', 'text' => 'text-gray-800', 'border' => 'border-gray-200', 'icon' => 'fa-user'];
                        ?>
                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-bold rounded-full <?php echo $config['bg'] . ' ' . $config['text']; ?> border <?php echo $config['border']; ?>">
                            <i class="fas <?php echo $config['icon']; ?> mr-1"></i>
                            <?php echo ucfirst(str_replace('_', ' ', $user->role)); ?>
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-center">
                        <?php if (isset($user->is_active) && $user->is_active == 1): ?>
                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-bold rounded-full bg-green-100 text-green-800 border border-green-200">
                            <i class="fas fa-check-circle mr-1"></i>
                            Active
                        </span>
                        <?php else: ?>
                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-bold rounded-full bg-yellow-100 text-yellow-800 border border-yellow-200">
                            <i class="fas fa-clock mr-1"></i>
                            Pending / Inactive
                        </span>
                        <?php endif; ?>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <?php if ($user->branch_name): ?>
                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-indigo-100 text-indigo-800">
                            <i class="fas fa-building mr-1"></i>
                            <?php echo $user->branch_name; ?>
                        </span>
                        <?php else: ?>
                        <span class="text-sm text-gray-400">Not Assigned</span>
                        <?php endif; ?>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <?php if ($user->company_name): ?>
                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-purple-100 text-purple-800">
                            <?php echo $user->company_name; ?>
                        </span>
                        <?php else: ?>
                        <span class="text-sm text-gray-400">N/A</span>
                        <?php endif; ?>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-center">
                        <?php if ($user->id != Session::get('user_id')): ?>
                        <div class="flex items-center justify-center space-x-3">
                            <?php if (isset($user->is_active) && $user->is_active == 1): ?>
                                <!-- Active user actions -->
                                <form method="POST" action="<?php echo URL_ROOT; ?>/users/resetPassword/<?php echo $user->id; ?>" 
                                      class="inline" onsubmit="return confirm('Reset password to: password123?');">
                                    <button type="submit" class="text-blue-600 hover:text-blue-900 hover:bg-blue-50 p-2 rounded-lg transition" title="Reset Password">
                                        <i class="fas fa-key"></i>
                                    </button>
                                </form>
                                <form method="POST" action="<?php echo URL_ROOT; ?>/users/delete/<?php echo $user->id; ?>" 
                                      class="inline" onsubmit="return confirm('Are you sure you want to deactivate this user? They will not be able to log in.');">
                                    <button type="submit" class="text-orange-600 hover:text-orange-900 hover:bg-orange-50 p-2 rounded-lg transition" title="Deactivate User">
                                        <i class="fas fa-user-slash"></i>
                                    </button>
                                </form>
                                <a href="<?php echo URL_ROOT; ?>/users/edit/<?php echo $user->id; ?>" 
                                   class="text-indigo-600 hover:text-indigo-900 hover:bg-indigo-50 p-2 rounded-lg transition" title="Edit User">
                                    <i class="fas fa-edit"></i>
                                </a>
                            <?php else: ?>
                                <!-- Inactive user actions -->
                                <!-- Inactive user actions -->
                                <?php if (Session::get('role') == 'super_admin'): ?>
                                <form method="POST" action="<?php echo URL_ROOT; ?>/users/reactivate/<?php echo $user->id; ?>" 
                                      class="inline" onsubmit="return confirm('Approve/Reactivate this user? They will be able to log in.');">
                                    <button type="submit" class="bg-green-100 text-green-700 hover:bg-green-200 px-3 py-1 rounded-md transition text-sm font-semibold shadow-sm border border-green-200" title="Approve / Reactivate User">
                                        <i class="fas fa-check mr-1"></i> Approve
                                    </button>
                                </form>
                                <?php endif; ?>
                                <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-500">
                                    <i class="fas fa-clock mr-1"></i>
                                    Pending / Inactive
                                </span>
                            <?php endif; ?>
                        </div>
                        <?php else: ?>
                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-600">
                            <i class="fas fa-user-shield mr-1"></i>
                            Current User
                        </span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php else: ?>
    <div class="text-center py-16">
        <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <i class="fas fa-users text-5xl text-gray-400"></i>
        </div>
        <h3 class="text-lg font-semibold text-gray-900 mb-2">No Users Found</h3>
        <p class="text-gray-500 mb-6">Get started by adding your first user</p>
        <a href="<?php echo URL_ROOT; ?>/users/add" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-lg hover:from-indigo-700 hover:to-purple-700 transition shadow-lg">
            <i class="fas fa-user-plus mr-2"></i>
            Add First User
        </a>
    </div>
    <?php endif; ?>
</div>

<!-- Search Script -->
<script>
document.getElementById('searchUsers').addEventListener('input', function(e) {
    const searchTerm = e.target.value.toLowerCase();
    const rows = document.querySelectorAll('.user-row');
    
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
