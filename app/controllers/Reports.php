<?php
class Reports extends Controller {
    private $productModel;
    private $companyModel;
    private $transactionModel;

    public function __construct() {
        if (!Session::isLoggedIn()) {
            header('location: ' . URL_ROOT . '/auth/login');
            exit;
        }

        // Restrict access for staff
        if (Session::get('role') == 'staff') {
            Session::flash('error', 'Access denied. You do not have permission to view reports.');
            header('location: ' . URL_ROOT . '/dashboard');
            exit;
        }

        $this->productModel = $this->model('Product');
        $this->companyModel = $this->model('Company');
        $this->transactionModel = $this->model('Transaction');
    }

    public function index() {
        // Apply branch filtering for non-super-admin users
        $branch_id = null;
        $company_id = null;
        
        if (Session::get('role') != 'super_admin') {
            $branch_id = Session::get('branch_id');
            if ($branch_id) {
                // Get company ID from branch
                $branch = $this->model('Branch')->getBranchById($branch_id);
                $company_id = $branch ? $branch->company_id : null;
            }
        }

        // Get inventory statistics for charts
        $products = $this->productModel->getAllProducts($company_id, $branch_id);
        $lowStockItems = $this->productModel->getLowStockItems($company_id, $branch_id);
        $companies = $this->companyModel->getAllCompanies();

        // Prepare chart data
        $chartData = $this->prepareChartData($products, $companies, $branch_id);

        $data = [
            'title' => 'Reports',
            'companies' => $companies,
            'total_products' => count($products),
            'low_stock_count' => count($lowStockItems),
            'chart_data' => $chartData
        ];

        $this->view('layouts/main', ['title' => 'Reports', 'content' => $this->renderView('reports/index', $data)]);
    }

    // Prepare data for charts
    private function prepareChartData($products, $companies, $branch_id = null) {
        $stockByCompany = [];
        $productCategories = [];

        foreach ($companies as $company) {
            $stockByCompany[$company->name] = 0;
        }

        foreach ($products as $product) {
            // Count stock by company
            if (isset($stockByCompany[$product->company_name])) {
                $stockByCompany[$product->company_name] += ($product->branch_stock ?? 0);
            }

            // Count products by category
            $category = !empty($product->category_name) ? $product->category_name : 'No Category';
            if (!isset($productCategories[$category])) {
                $productCategories[$category] = 0;
            }
            $productCategories[$category]++;
        }

        return [
            'stock_by_company' => $stockByCompany,
            'product_categories' => $productCategories
        ];
    }

    // Stock Report
    public function stock() {
        $company_id = isset($_GET['company']) ? $_GET['company'] : null;
        $branch_id = null;

        if (Session::get('role') != 'super_admin') {
            $branch_id = Session::get('branch_id');
            // Force company_id for non-super admins
            if ($branch_id) {
                $branch = $this->model('Branch')->getBranchById($branch_id);
                $company_id = $branch ? $branch->company_id : null;
            }
        }

        // Get products with stock info
        $products = $this->productModel->getAllProducts($company_id, $branch_id);
        
        // For each product, get detailed inventory
        foreach ($products as $product) {
            $product->inventory = $this->productModel->getInventoryByProduct($product->id);
            
            // Filter inventory by branch if not super_admin
            if ($branch_id) {
                $product->inventory = array_filter($product->inventory, function($inv) use ($branch_id) {
                    return $inv->branch_id == $branch_id;
                });
            }
            
            $product->total_stock = 0;
            foreach ($product->inventory as $inv) {
                $product->total_stock += $inv->quantity;
            }
        }

        $data = [
            'title' => 'Inventory Stock Report',
            'products' => $products,
            'companies' => $this->companyModel->getAllCompanies(),
            'selected_company' => $company_id
        ];

        $this->view('layouts/main', ['title' => 'Stock Report', 'content' => $this->renderView('reports/stock', $data)]);
    }

    // Low Stock Report
    public function lowStock() {
        $company_id = isset($_GET['company']) ? $_GET['company'] : null;
        $branch_id = null;
        
        if (Session::get('role') != 'super_admin') {
            $branch_id = Session::get('branch_id');
            // Force company_id for non-super admins
            if ($branch_id) {
                $branch = $this->model('Branch')->getBranchById($branch_id);
                $company_id = $branch ? $branch->company_id : null;
            }
        }
        
        $products = $this->productModel->getLowStockItems($company_id, $branch_id);

        $data = [
            'title' => 'Low Stock Alert Report',
            'products' => $products,
            'companies' => $this->companyModel->getAllCompanies(),
            'selected_company' => $company_id
        ];

        $this->view('layouts/main', ['title' => 'Low Stock Report', 'content' => $this->renderView('reports/low_stock', $data)]);
    }

    // Transactions Report
    public function transactions() {
        $company_id = isset($_GET['company']) ? $_GET['company'] : null;
        $start_date = isset($_GET['start_date']) ? $_GET['start_date'] : date('Y-m-d', strtotime('-30 days'));
        $end_date = isset($_GET['end_date']) ? $_GET['end_date'] : date('Y-m-d');
        $type = isset($_GET['type']) ? $_GET['type'] : null;

        $branch_id = null;
        if (Session::get('role') != 'super_admin') {
            $branch_id = Session::get('branch_id');
            // Force company_id for non-super admins
            if ($branch_id) {
                $branch = $this->model('Branch')->getBranchById($branch_id);
                $company_id = $branch ? $branch->company_id : null;
            }
        }

        $transactions = $this->transactionModel->getTransactions($company_id, $branch_id, $start_date, $end_date, $type);

        $data = [
            'title' => 'Transaction History Report',
            'transactions' => $transactions,
            'companies' => $this->companyModel->getAllCompanies(),
            'selected_company' => $company_id,
            'start_date' => $start_date,
            'end_date' => $end_date,
            'selected_type' => $type
        ];

        $this->view('layouts/main', ['title' => 'Transactions Report', 'content' => $this->renderView('reports/transactions', $data)]);
    }

    // Handle Report Generation Form
    public function generate() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $type = $_POST['report_type'];
            $company = $_POST['company_id'];
            $date_range = $_POST['date_range'];
            
            // Calculate dates based on range
            $end_date = date('Y-m-d');
            $start_date = date('Y-m-d', strtotime('-30 days')); // Default
            
            switch($date_range) {
                case 'this_month':
                    $start_date = date('Y-m-01');
                    break;
                case 'last_month':
                    $start_date = date('Y-m-01', strtotime('last month'));
                    $end_date = date('Y-m-t', strtotime('last month'));
                    break;
                case 'this_year':
                    $start_date = date('Y-01-01');
                    break;
            }

            // Redirect to appropriate report
            switch($type) {
                case 'stock':
                    header('location: ' . URL_ROOT . '/reports/stock?company=' . $company);
                    break;
                case 'low_stock':
                    header('location: ' . URL_ROOT . '/reports/lowStock?company=' . $company);
                    break;
                case 'transactions':
                    header('location: ' . URL_ROOT . '/reports/transactions?company=' . $company . '&start_date=' . $start_date . '&end_date=' . $end_date);
                    break;
                default:
                    header('location: ' . URL_ROOT . '/reports');
            }
        } else {
            header('location: ' . URL_ROOT . '/reports');
        }
    }

    // Helper to render view into variable
    private function renderView($view, $data = []) {
        ob_start();
        extract($data);
        require_once '../app/views/' . $view . '.php';
        return ob_get_clean();
    }
}
