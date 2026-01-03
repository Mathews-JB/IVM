<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-xl shadow-md p-8">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Edit Branch</h2>
        
        <form action="<?php echo URL_ROOT; ?>/branches/edit/<?php echo $id; ?>" method="post">
            <div class="space-y-6">
                <div>
                    <label class="block text-gray-700 text-sm font-semibold mb-2">
                        Company <span class="text-red-500">*</span>
                    </label>
                    <select name="company_id" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-600 <?php echo (!empty($company_err)) ? 'border-red-500' : ''; ?>">
                        <option value="">Select Company</option>
                        <?php foreach($companies as $company): ?>
                            <option value="<?php echo $company->id; ?>" <?php echo ($company_id == $company->id) ? 'selected' : ''; ?>>
                                <?php echo $company->name; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <span class="text-red-500 text-sm"><?php echo $company_err; ?></span>
                </div>

                <div>
                    <label class="block text-gray-700 text-sm font-semibold mb-2">
                        Branch Name <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="name" value="<?php echo $name; ?>" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-600 <?php echo (!empty($name_err)) ? 'border-red-500' : ''; ?>">
                    <span class="text-red-500 text-sm"><?php echo $name_err; ?></span>
                </div>

                <div>
                    <label class="block text-gray-700 text-sm font-semibold mb-2">Location</label>
                    <input type="text" name="location" value="<?php echo $location; ?>" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-600" placeholder="Branch location/address">
                </div>

                <div>
                    <label class="block text-gray-700 text-sm font-semibold mb-2">Phone</label>
                    <input type="text" name="phone" value="<?php echo $phone; ?>" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-600" placeholder="+260 XXX XXX XXX">
                </div>
            </div>

            <div class="flex items-center justify-end space-x-4 mt-8">
                <a href="<?php echo URL_ROOT; ?>/branches" class="px-6 py-3 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition">
                    Cancel
                </a>
                <button type="submit" class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white px-6 py-3 rounded-lg hover:from-indigo-700 hover:to-purple-700 transition transform hover:scale-105">
                    <i class="fas fa-save mr-2"></i>Update Branch
                </button>
            </div>
        </form>
    </div>
</div>
