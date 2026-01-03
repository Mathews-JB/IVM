<?php
class Sales extends Controller {
    private $salesOrderModel;
    private $productModel;

    public function __construct() {
        if (!Session::isLoggedIn()) {
            header('location: ' . URL_ROOT . '/auth/login');
            exit;
        }

        $this->salesOrderModel = $this->model('SalesOrder');
        $this->productModel = $this->model('Product');
        $this->notificationModel = $this->model('Notification');
    }

    public function index() {
        $branch_id = null;
        if (Session::get('role') != 'super_admin') {
            $branch_id = Session::get('branch_id');
        }

        $status = isset($_GET['status']) ? $_GET['status'] : null;
        $orders = $this->salesOrderModel->getAllOrders($branch_id, $status);

        $data = [
            'title' => 'Sales Orders',
            'orders' => $orders,
            'selected_status' => $status
        ];

        ob_start();
        require_once '../app/views/sales/index.php';
        $content = ob_get_clean();
        
        $data['content'] = $content;
        $this->view('layouts/main', $data);
    }

    public function create() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);

            // Parse items (Form sends array, not JSON)
            $items = isset($_POST['items']) ? $_POST['items'] : [];

            if (empty($items)) {
                Session::flash('error', 'Please add at least one item to the order');
                header('location: ' . URL_ROOT . '/sales/create');
                exit;
            }

            // Validate branch_id
            // Super admins select branch from form, others use their assigned branch
            if (Session::get('role') == 'super_admin') {
                $branch_id = isset($_POST['branch_id']) ? trim($_POST['branch_id']) : null;
                if (empty($branch_id)) {
                    Session::flash('error', 'Please select a branch for this order');
                    header('location: ' . URL_ROOT . '/sales/create');
                    exit;
                }
            } else {
                $branch_id = Session::get('branch_id');
                if (empty($branch_id)) {
                    Session::flash('error', 'No branch assigned to your account. Please contact administrator.');
                    header('location: ' . URL_ROOT . '/sales/create');
                    exit;
                }
            }

            $data = [
                'branch_id' => $branch_id,
                'customer_name' => trim($_POST['customer_name']),
                'customer_phone' => trim($_POST['customer_phone']),
                'customer_email' => trim($_POST['customer_email']),
                'payment_method' => $_POST['payment_method'],
                'status' => 'completed', // Default to completed for POS sales
                'total_amount' => floatval($_POST['total_amount']),
                'created_by' => Session::get('user_id'),
                'items' => $items
            ];

            $result = $this->salesOrderModel->createOrder($data);

            if ($result['success']) {
                // Get order details for notification
                $order = $this->salesOrderModel->getOrderById($result['order_id']);
                
                // Create Order Notification
                $this->notificationModel->createOrderNotification(
                    Session::get('user_id'),
                    'sales',
                    $order->order_number
                );

                // Check for low stock items
                $this->checkLowStock($items);

                Session::flash('success', 'Sales order created successfully');
                header('location: ' . URL_ROOT . '/sales/viewOrder/' . $result['order_id']);
                exit;
            } else {
                // Show specific error message
                $errorMsg = $result['error'] ?? 'Failed to create sales order';
                Session::flash('error', $errorMsg);
                header('location: ' . URL_ROOT . '/sales/create');
                exit;
            }
        } else {
            // Get products for search
            // Get products for search
            $branch_id = null;
            $company_id = null;

            if (Session::get('role') != 'super_admin') {
                $branch_id = Session::get('branch_id');
                // Get company ID from branch to filter products
                if ($branch_id) {
                    $branch = $this->model('Branch')->getBranchById($branch_id);
                    $company_id = $branch ? $branch->company_id : null;
                }
            }
            
            // Get all products (filter by branch if not super admin to ensure availability)
            $products = $this->productModel->getAllProducts($company_id, $branch_id);
            
            // TODO: Filter is temporarily disabled for debugging
            // The validation in SalesOrder::createOrder() will still prevent selling items with 0 stock
            // For non-super-admins, filter out products with 0 stock at their branch
            // if ($branch_id) {
            //     $products = array_values(array_filter($products, function($product) {
            //         return isset($product->branch_stock) && $product->branch_stock > 0;
            //     }));
            // }
            
            // Get branches for super admin
            $branches = [];
            if (Session::get('role') == 'super_admin') {
                $branchModel = $this->model('Branch');
                $branches = $branchModel->getAllBranches();
            }

            $data = [
                'title' => 'Create Sales Order',
                'products' => $products,
                'branches' => $branches
            ];

            ob_start();
            require_once '../app/views/sales/create.php';
            $content = ob_get_clean();
            
            $data['content'] = $content;
            $this->view('layouts/main', $data);
        }
    }

    public function viewOrder($id) {
        $order = $this->salesOrderModel->getOrderById($id);
        
        if (!$order) {
            header('location: ' . URL_ROOT . '/sales');
            exit;
        }

        // Check branch access
        if (Session::get('role') != 'super_admin' && $order->branch_id != Session::get('branch_id')) {
            header('location: ' . URL_ROOT . '/sales');
            exit;
        }

        $items = $this->salesOrderModel->getOrderItems($id);

        $data = [
            'title' => 'Sales Order Details',
            'order' => $order,
            'items' => $items
        ];

        ob_start();
        require_once '../app/views/sales/view.php';
        $content = ob_get_clean();
        
        $data['content'] = $content;
        $data['title'] = 'Sales Order #' . $order->order_number;
        $this->view('layouts/main', $data);
    }

    public function receipt($id) {
        $order = $this->salesOrderModel->getOrderById($id);
        
        if (!$order) {
            header('location: ' . URL_ROOT . '/sales');
            exit;
        }

        $items = $this->salesOrderModel->getOrderItems($id);

        $data = [
            'order' => $order,
            'items' => $items
        ];

        extract($data);
        require_once __DIR__ . '/../views/sales/receipt.php';
    }

    // AJAX endpoint for barcode lookup
    public function lookup() {
        header('Content-Type: application/json');
        
        if (!isset($_GET['code'])) {
            echo json_encode(['success' => false, 'message' => 'No code provided']);
            exit;
        }

        $product = $this->productModel->findByBarcodeOrSku($_GET['code']);

        if ($product) {
            // Security Check: Validate Company Ownership
            if (Session::get('role') != 'super_admin') {
                $userBranch = $this->model('Branch')->getBranchById(Session::get('branch_id'));
                if ($product->company_id != $userBranch->company_id) {
                    echo json_encode(['success' => false, 'message' => 'Product not found']);
                    exit;
                }
            }

            // Get inventory for current branch
            $branch_id = Session::get('branch_id');
            $inventory = $this->productModel->getInventoryByProductAndBranch($product->id, $branch_id);

            echo json_encode([
                'success' => true,
                'product' => [
                    'id' => $product->id,
                    'name' => $product->name,
                    'sku' => $product->sku,
                    'barcode' => $product->barcode,
                    'available_stock' => $inventory ? $inventory->quantity : 0
                ]
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Product not found']);
        }
        exit;
    }

    // Check for low stock items after sale
    private function checkLowStock($items) {
        $branch_id = Session::get('branch_id');
        
        foreach ($items as $item) {
            $product = $this->productModel->getProductById($item['product_id']);
            $inventory = $this->productModel->getInventoryByProductAndBranch($item['product_id'], $branch_id);
            
            if ($product && $inventory && $inventory->quantity <= $product->reorder_level) {
                // Create specific low stock notification
                $this->notificationModel->create([
                    'user_id' => Session::get('user_id'),
                    'title' => 'Low Stock Alert: ' . $product->name,
                    'message' => "Stock for {$product->name} has dropped to {$inventory->quantity} (Reorder Level: {$product->reorder_level})",
                    'type' => 'warning',
                    'link' => '/inventory/stock'
                ]);
            }
        }
    }

    // AJAX endpoint to get stock levels for a branch
    public function getStockLevels($branch_id) {
        header('Content-Type: application/json');
        
        // Use provided branch or session branch
        $target_branch = $branch_id ?: Session::get('branch_id');
        
        if (!$target_branch) {
            echo json_encode(['success' => false, 'message' => 'Branch not specified']);
            exit;
        }

        // Check access
        if (Session::get('role') != 'super_admin' && Session::get('branch_id') != $target_branch) {
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            exit;
        }

        // Get inventory for all products in this branch
        $this->db = new Database(); // Use fresh connection
        $this->db->query('SELECT product_id, quantity FROM inventory WHERE branch_id = :branch_id');
        $this->db->bind(':branch_id', $target_branch);
        $inventory = $this->db->resultSet();
        
        $stock_map = [];
        foreach ($inventory as $item) {
            $stock_map[$item->product_id] = $item->quantity;
        }

        echo json_encode(['success' => true, 'stock' => $stock_map]);
        exit;
    }

    public function exportCsv() {
        if (!Session::isLoggedIn()) {
            header('location: ' . URL_ROOT . '/auth/login');
            exit;
        }

        $branch_id = null;
        if (Session::get('role') != 'super_admin') {
            $branch_id = Session::get('branch_id');
        }

        $status = isset($_GET['status']) ? $_GET['status'] : null;
        $orders = $this->salesOrderModel->getAllOrders($branch_id, $status);
        
        $filename = "sales_orders_" . date('Y-m-d') . ".csv";
        
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        
        // Clean buffer to avoid HTML pollution
        if (ob_get_level()) ob_clean();
        
        $output = fopen('php://output', 'w');
        
        // Add BOM for Excel UTF-8 compatibility
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
        
        // Headers
        fputcsv($output, ['Order #', 'Customer Name', 'Phone', 'Branch', 'Status', 'Total Amount', 'Date']);
        
        foreach ($orders as $order) {
            fputcsv($output, [
                $order->order_number,
                $order->customer_name,
                $order->customer_phone,
                $order->branch_name,
                ucfirst($order->status),
                $order->total_amount,
                date('Y-m-d H:i:s', strtotime($order->created_at))
            ]);
        }
        
        fclose($output);
        exit;
    }
}
