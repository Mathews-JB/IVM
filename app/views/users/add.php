<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-xl shadow-md p-8">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Add New User</h2>
        
        <form action="<?php echo URL_ROOT; ?>/users/add" method="post">
            <div class="grid grid-cols-1 gap-6">
                <!-- Full Name -->
                <div>
                    <label class="block text-gray-700 text-sm font-semibold mb-2">
                        Full Name <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="full_name" value="<?php echo $data['full_name']; ?>" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-600 <?php echo (!empty($data['full_name_err'])) ? 'border-red-500' : ''; ?>" placeholder="Enter full name">
                    <span class="text-red-500 text-sm"><?php echo $data['full_name_err']; ?></span>
                </div>

                <!-- Email -->
                <div>
                    <label class="block text-gray-700 text-sm font-semibold mb-2">
                        Email Address <span class="text-red-500">*</span>
                    </label>
                    <input type="email" name="email" value="<?php echo $data['email'] ?? ''; ?>" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-600 <?php echo (!empty($data['email_err'])) ? 'border-red-500' : ''; ?>" placeholder="user@example.com (Required for notifications)">
                    <span class="text-red-500 text-sm"><?php echo $data['email_err'] ?? ''; ?></span>
                </div>

                <!-- Username -->
                <div>
                    <label class="block text-gray-700 text-sm font-semibold mb-2">
                        Username <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="username" value="<?php echo $data['username']; ?>" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-600 <?php echo (!empty($data['username_err'])) ? 'border-red-500' : ''; ?>" placeholder="Choose username">
                    <span class="text-red-500 text-sm"><?php echo $data['username_err']; ?></span>
                </div>

                <!-- Password -->
                <div>
                    <label class="block text-gray-700 text-sm font-semibold mb-2">
                        Password <span class="text-red-500">*</span>
                    </label>
                    <input type="password" name="password" value="<?php echo $data['password']; ?>" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-600 <?php echo (!empty($data['password_err'])) ? 'border-red-500' : ''; ?>" placeholder="At least 6 characters">
                    <span class="text-red-500 text-sm"><?php echo $data['password_err']; ?></span>
                </div>

                <!-- Role -->
                <div>
                    <label class="block text-gray-700 text-sm font-semibold mb-2">Role</label>
                    <select name="role" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-600">
                        <option value="staff" <?php echo ($data['role'] == 'staff') ? 'selected' : ''; ?>>Staff</option>
                        <option value="manager" <?php echo ($data['role'] == 'manager') ? 'selected' : ''; ?>>Manager</option>
                        
                        <?php if (Session::get('role') == 'super_admin'): ?>
                            <option value="admin" <?php echo ($data['role'] == 'admin') ? 'selected' : ''; ?>>Admin</option>
                            <option value="super_admin" <?php echo ($data['role'] == 'super_admin') ? 'selected' : ''; ?>>Super Admin</option>
                        <?php else: ?>
                             <!-- Admins can only create managers and staff -->
                        <?php endif; ?>
                    </select>
                </div>

                <?php if (Session::get('role') == 'super_admin'): ?>
                <!-- Company -->
                <div>
                    <label class="block text-gray-700 text-sm font-semibold mb-2">Company (Required for Branch)</label>
                    <select name="company_id" id="company_select" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-600">
                        <option value="">Select Company</option>
                        <?php foreach ($data['companies'] as $company): ?>
                        <option value="<?php echo $company->id; ?>" <?php echo (isset($_POST['company_id']) && $_POST['company_id'] == $company->id) ? 'selected' : ''; ?>><?php echo $company->name; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Branch -->
                <div>
                    <label class="block text-gray-700 text-sm font-semibold mb-2">Branch</label>
                    <select name="branch_id" id="branch_select" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-600 <?php echo (!empty($data['branch_err'])) ? 'border-red-500' : ''; ?>">
                        <option value="">Select Branch</option>
                    </select>
                    <span class="text-red-500 text-sm"><?php echo $data['branch_err'] ?? ''; ?></span>
                </div>
                <?php else: ?>
                    <!-- Hidden fields for non-super admin (auto-assigned in backend) -->
                    <input type="hidden" name="branch_id" value="<?php echo Session::get('branch_id'); ?>">
                    <div class="p-4 bg-gray-50 rounded-lg border border-gray-200">
                        <p class="text-sm text-gray-600">
                            <i class="fas fa-lock mr-2 text-gray-400"></i>
                            User will be assigned to your branch automatically.
                        </p>
                    </div>
                <?php endif; ?>
            </div>

            <div class="flex items-center justify-end space-x-4 mt-8">
                <a href="<?php echo URL_ROOT; ?>/users" class="px-6 py-3 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition">
                    Cancel
                </a>
                <button type="submit" class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white px-6 py-3 rounded-lg hover:from-indigo-700 hover:to-purple-700 transition transform hover:scale-105">
                    <i class="fas fa-save mr-2"></i>Save User
                </button>
            </div>
        </form>
    </div>
</div>

<script>
// Load branches function
function loadBranches(companyId, selectedBranchId = null) {
    const branchSelect = document.getElementById('branch_select');
    branchSelect.innerHTML = '<option value="">Loading...</option>';

    if (companyId) {
        fetch('<?php echo URL_ROOT; ?>/users/getBranches/' + companyId)
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.text().then(text => {
                    try {
                        return JSON.parse(text);
                    } catch (e) {
                        console.error('Server returned invalid JSON:', text);
                        throw new Error('Invalid JSON response');
                    }
                });
            })
            .then(data => {
                branchSelect.innerHTML = '<option value="">Select Branch</option>';
                if (Array.isArray(data)) {
                    data.forEach(branch => {
                        const option = document.createElement('option');
                        option.value = branch.id;
                        option.textContent = branch.name;
                        if (selectedBranchId && branch.id == selectedBranchId) {
                            option.selected = true;
                        }
                        branchSelect.appendChild(option);
                    });
                } else {
                    console.error('Expected array but got:', data);
                }
            })
            .catch(err => {
                console.error('Error fetching branches:', err);
                branchSelect.innerHTML = '<option value="">Error loading branches (Check Console)</option>';
            });
    } else {
        branchSelect.innerHTML = '<option value="">Select Branch</option>';
    }
}

// Event listener
document.getElementById('company_select').addEventListener('change', function() {
    loadBranches(this.value);
});

// Check on load (for validation errors)
document.addEventListener('DOMContentLoaded', function() {
    const companySelect = document.getElementById('company_select');
    const selectedBranch = '<?php echo $_POST['branch_id'] ?? ''; ?>';
    if (companySelect.value) {
        loadBranches(companySelect.value, selectedBranch);
    }
});
</script>
