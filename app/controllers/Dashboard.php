<?php
class Dashboard extends Controller {
    private $productModel;
    private $companyModel;

    public function __construct() {
        // Check if logged in
        if (!Session::isLoggedIn()) {
            header('location: ' . URL_ROOT . '/auth/login');
            exit;
        }

        $this->productModel = $this->model('Product');
        $this->companyModel = $this->model('Company');
    }

    public function index() {
        try {
            // Filter companies based on user role
            if (Session::get('role') == 'super_admin') {
                // Super admin sees all companies
                $companies = $this->companyModel->getAllCompanies();
            } else {
                // Regular admin sees only their branch's company
                $branch_id = Session::get('branch_id');
                if ($branch_id) {
                    $branchModel = $this->model('Branch');
                    $branch = $branchModel->getBranchById($branch_id);
                    if ($branch && $branch->company_id) {
                        $company = $this->companyModel->getCompanyById($branch->company_id);
                        $companies = $company ? [$company] : [];
                    } else {
                        $companies = [];
                    }
                } else {
                    $companies = [];
                }
            }
            
            // Determine company_id and branch_id
            $company_id = null;
            $branch_id = null;
            
            if (Session::get('role') != 'super_admin') {
                $branch_id = Session::get('branch_id');
                if ($branch_id) {
                    $branch = $this->model('Branch')->getBranchById($branch_id);
                    $company_id = $branch ? $branch->company_id : null;
                }
            }
            
            // Filter low stock items by company and branch
            $lowStockItems = $this->productModel->getLowStockItems($company_id, $branch_id);
            
            // Create low stock notifications if there are any low stock items
            if (!empty($lowStockItems) && count($lowStockItems) > 0) {
                $notificationModel = $this->model('Notification');
                
                // Check if we already notified today
                $db = new Database();
                $db->query('SELECT id FROM notifications 
                           WHERE user_id = :user_id 
                           AND type = "warning" 
                           AND title = "Low Stock Alert"
                           AND DATE(created_at) = CURDATE()
                           LIMIT 1');
                $db->bind(':user_id', Session::get('user_id'));
                $existingNotification = $db->single();
                
                // Only create notification once per day
                if (!$existingNotification) {
                    $notificationModel->createLowStockNotification(
                        Session::get('user_id'), 
                        count($lowStockItems)
                    );
                }
            }
            
            // Get total products count
            $products = $this->productModel->getAllProducts($company_id, $branch_id);
            $totalProducts = count($products);
            
            // Calculate inventory value (quantity * price)
            $db = new Database();
            if ($branch_id) {
                $db->query('SELECT SUM(i.quantity * p.price) as total_value
                           FROM inventory i
                           JOIN products p ON i.product_id = p.id
                           WHERE i.branch_id = :branch_id');
                $db->bind(':branch_id', $branch_id);
            } else {
                $db->query('SELECT SUM(i.quantity * p.price) as total_value
                           FROM inventory i
                           JOIN products p ON i.product_id = p.id');
            }
            $valueResult = $db->single();
            $inventoryValue = $valueResult ? ($valueResult->total_value ?? 0) : 0;
            
            // Ensure we have arrays even if empty
            $companies = $companies ?: [];
            $lowStockItems = $lowStockItems ?: [];
            
            $data = [
                'title' => 'Dashboard',
                'companies' => $companies,
                'low_stock_items' => $lowStockItems,
                'total_products' => $totalProducts,
                'inventory_value' => $inventoryValue,
                'total_companies' => count($companies),
                'low_stock_count' => count($lowStockItems)
            ];

            // Start output buffering
            ob_start();
            require_once '../app/views/dashboard/index.php';
            $content = ob_get_clean();
            
            $data['content'] = $content;
            $this->view('layouts/main', $data);
            
        } catch (Exception $e) {
            // If there's a database error, show setup instructions
            $data = [
                'title' => 'Dashboard - Setup Required',
                'content' => $this->getSetupInstructions()
            ];
            $this->view('layouts/main', $data);
        }
    }
    
    public function exportSummaryCsv() {
        if (!Session::isLoggedIn()) {
            header('location: ' . URL_ROOT . '/auth/login');
            exit;
        }

        try {
            // Gather data similar to index()
            $company_id = null;
            $branch_id = null;
            if (Session::get('role') != 'super_admin') {
                $branch_id = Session::get('branch_id');
                if ($branch_id) {
                    $branch = $this->model('Branch')->getBranchById($branch_id);
                    $company_id = $branch ? $branch->company_id : null;
                }
            }

            // Get stats
            $lowStockItems = $this->productModel->getLowStockItems($company_id, $branch_id);
            $products = $this->productModel->getAllProducts($company_id, $branch_id);
            $totalProducts = count($products);
            
            $db = new Database();
            if ($branch_id) {
                $db->query('SELECT SUM(i.quantity * p.price) as total_value FROM inventory i JOIN products p ON i.product_id = p.id WHERE i.branch_id = :branch_id');
                $db->bind(':branch_id', $branch_id);
            } else {
                $db->query('SELECT SUM(i.quantity * p.price) as total_value FROM inventory i JOIN products p ON i.product_id = p.id');
            }
            $valueResult = $db->single();
            $inventoryValue = $valueResult ? ($valueResult->total_value ?? 0) : 0;

            $filename = "dashboard_summary_" . date('Y-m-d') . ".csv";
            
            header('Content-Type: text/csv');
            header('Content-Disposition: attachment; filename="' . $filename . '"');
            
            // Clean buffer to avoid HTML pollution
            if (ob_get_level()) ob_clean();
            
            $output = fopen('php://output', 'w');
            
            // Add BOM
            fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
            
            // Summary Stats Section
            fputcsv($output, ['--- Dashboard Summary ---']);
            fputcsv($output, ['Report Date', date('Y-m-d H:i:s')]);
            fputcsv($output, ['Total Products', $totalProducts]);
            fputcsv($output, ['Total Inventory Value', number_format($inventoryValue, 2)]);
            fputcsv($output, ['Low Stock Items Count', count($lowStockItems)]);
            fputcsv($output, []); // Empty line
            
            // Low Stock Items Section
            fputcsv($output, ['--- Low Stock Alerts ---']);
            fputcsv($output, ['Product Name', 'SKU', 'Current Stock', 'Reorder Level']);
            
            foreach ($lowStockItems as $item) {
                fputcsv($output, [
                    $item->name,
                    $item->sku,
                    $item->total_stock,
                    $item->reorder_level
                ]);
            }
            
            fclose($output);
        } catch (Exception $e) {
            // Clean buffer to avoid HTML pollution
            if (ob_get_level()) ob_clean();
            header('Content-Type: text/plain');
            echo "Export Failed: " . $e->getMessage();
        }
        exit;
    }

    private function getSetupInstructions() {
        return '
        <div class="max-w-4xl mx-auto">
            <div class="bg-yellow-50 border-l-4 border-yellow-400 p-6 rounded-lg mb-6">
                <div class="flex items-center mb-4">
                    <i class="fas fa-exclamation-triangle text-yellow-600 text-3xl mr-4"></i>
                    <h2 class="text-2xl font-bold text-gray-800">Database Setup Required</h2>
                </div>
                <p class="text-gray-700 mb-4">It looks like your database hasn\'t been set up yet. Follow these steps to get started:</p>
            </div>
            
            <div class="bg-white rounded-xl shadow-md p-8">
                <h3 class="text-xl font-bold text-gray-800 mb-6">Setup Instructions</h3>
                
                <div class="space-y-6">
                    <div class="flex items-start">
                        <div class="bg-indigo-600 text-white rounded-full w-8 h-8 flex items-center justify-center font-bold mr-4 flex-shrink-0">1</div>
                        <div>
                            <h4 class="font-semibold text-gray-800 mb-2">Open phpMyAdmin</h4>
                            <p class="text-gray-600">Navigate to: <code class="bg-gray-100 px-2 py-1 rounded">http://localhost/phpmyadmin</code></p>
                        </div>
                    </div>
                    
                    <div class="flex items-start">
                        <div class="bg-indigo-600 text-white rounded-full w-8 h-8 flex items-center justify-center font-bold mr-4 flex-shrink-0">2</div>
                        <div>
                            <h4 class="font-semibold text-gray-800 mb-2">Create Database</h4>
                            <p class="text-gray-600">Create a new database named: <code class="bg-gray-100 px-2 py-1 rounded">ivm_system</code></p>
                        </div>
                    </div>
                    
                    <div class="flex items-start">
                        <div class="bg-indigo-600 text-white rounded-full w-8 h-8 flex items-center justify-center font-bold mr-4 flex-shrink-0">3</div>
                        <div>
                            <h4 class="font-semibold text-gray-800 mb-2">Import Database Files</h4>
                            <p class="text-gray-600 mb-2">Select the <code class="bg-gray-100 px-2 py-1 rounded">ivm_system</code> database and import these files in order:</p>
                            <ol class="list-decimal list-inside text-gray-600 ml-4 space-y-1">
                                <li><code class="bg-gray-100 px-2 py-1 rounded">database.sql</code></li>
                                <li><code class="bg-gray-100 px-2 py-1 rounded">database_phase2.sql</code></li>
                                <li><code class="bg-gray-100 px-2 py-1 rounded">database_profile_update.sql</code></li>
                                <li><code class="bg-gray-100 px-2 py-1 rounded">sample_data.sql</code> (optional but recommended)</li>
                            </ol>
                        </div>
                    </div>
                    
                    <div class="flex items-start">
                        <div class="bg-indigo-600 text-white rounded-full w-8 h-8 flex items-center justify-center font-bold mr-4 flex-shrink-0">4</div>
                        <div>
                            <h4 class="font-semibold text-gray-800 mb-2">Refresh This Page</h4>
                            <p class="text-gray-600">Once the database is imported, refresh this page to see your dashboard!</p>
                        </div>
                    </div>
                </div>
                
                <div class="mt-8 p-4 bg-blue-50 rounded-lg">
                    <h4 class="font-semibold text-blue-900 mb-2"><i class="fas fa-info-circle mr-2"></i>Default Admin Credentials</h4>
                    <p class="text-blue-800">After importing sample_data.sql, you can login with:</p>
                    <ul class="text-blue-800 mt-2 ml-4">
                        <li><strong>Username:</strong> admin</li>
                        <li><strong>Password:</strong> admin123</li>
                    </ul>
                </div>
            </div>
        </div>';
    }
}
