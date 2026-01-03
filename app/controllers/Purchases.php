<?php
class Purchases extends Controller {
    private $purchaseOrderModel;
    private $productModel;

    public function __construct() {
        if (!Session::isLoggedIn()) {
            header('location: ' . URL_ROOT . '/auth/login');
            exit;
        }

        $this->purchaseOrderModel = $this->model('PurchaseOrder');
        $this->productModel = $this->model('Product');
        $this->notificationModel = $this->model('Notification');
    }

    public function index() {
        $branch_id = null;
        if (Session::get('role') != 'super_admin') {
            $branch_id = Session::get('branch_id');
        }

        $status = isset($_GET['status']) ? $_GET['status'] : null;
        $orders = $this->purchaseOrderModel->getAllOrders($branch_id, $status);

        $data = [
            'title' => 'Purchase Orders',
            'orders' => $orders,
            'selected_status' => $status
        ];

        $this->view('layouts/main', ['title' => 'Purchase Orders', 'content' => $this->renderView('purchases/index', $data)]);
    }

    public function create() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Don't use FILTER_SANITIZE_STRING as it's deprecated and corrupts JSON
            // Instead, sanitize individual fields as needed
            
            // Parse items from JSON first (before any sanitization)
            $items = json_decode($_POST['items_json'] ?? '[]', true);

            if (empty($items)) {
                Session::flash('error', 'Please add at least one item to the order');
                header('location: ' . URL_ROOT . '/purchases/create');
                exit;
            }

            // Validate branch_id
            // Super admins select branch from form, others use their assigned branch
            if (Session::get('role') == 'super_admin') {
                $branch_id = isset($_POST['branch_id']) ? trim($_POST['branch_id']) : null;
                if (empty($branch_id)) {
                    Session::flash('error', 'Please select a branch for this order');
                    header('location: ' . URL_ROOT . '/purchases/create');
                    exit;
                }
            } else {
                $branch_id = Session::get('branch_id');
                if (empty($branch_id)) {
                    Session::flash('error', 'No branch assigned to your account. Please contact administrator.');
                    header('location: ' . URL_ROOT . '/purchases/create');
                    exit;
                }
            }

            $data = [
                'branch_id' => $branch_id,
                'supplier_name' => htmlspecialchars(trim($_POST['supplier_name'] ?? ''), ENT_QUOTES, 'UTF-8'),
                'supplier_phone' => htmlspecialchars(trim($_POST['supplier_phone'] ?? ''), ENT_QUOTES, 'UTF-8'),
                'supplier_email' => htmlspecialchars(trim($_POST['supplier_email'] ?? ''), ENT_QUOTES, 'UTF-8'),
                'total_amount' => floatval($_POST['total_amount'] ?? 0),
                'created_by' => Session::get('user_id'),
                'items' => $items
            ];

            $orderId = $this->purchaseOrderModel->createOrder($data);

            if ($orderId) {
                // Get order details for notification
                $order = $this->purchaseOrderModel->getOrderById($orderId);
                
                // Create Order Notification
                $this->notificationModel->createOrderNotification(
                    Session::get('user_id'),
                    'purchase',
                    $order->order_number
                );

                Session::flash('success', 'Purchase order created successfully');
                header('location: ' . URL_ROOT . '/purchases/viewOrder/' . $orderId);
                exit;
            } else {
                Session::flash('error', 'Failed to create purchase order');
                header('location: ' . URL_ROOT . '/purchases/create');
                exit;
            }
        } else {
            // Get companies for the modal (filtered by user's branch if not super admin)
            $companyModel = $this->model('Company');
            
            // Get products for dropdown
            $products = [];
            if (Session::get('role') != 'super_admin') {
                // Get user's branch company only
                $user = $this->model('User')->getUserById(Session::get('user_id'));
                $userBranch = $this->model('Branch')->getBranchById($user->branch_id);
                $companies = [$companyModel->getCompanyById($userBranch->company_id)];
                // Filter products by company
                $products = $this->productModel->getAllProducts($userBranch->company_id);
            } else {
                // Super admin sees all companies and products
                $companies = $companyModel->getAllCompanies();
                $products = $this->productModel->getAllProducts();
            }
            
            // Get branches for super admin selection
            $branches = [];
            if (Session::get('role') == 'super_admin') {
                $branchModel = $this->model('Branch');
                $branches = $branchModel->getAllBranches();
            }

            $data = [
                'title' => 'Create Purchase Order',
                'companies' => $companies,
                'branches' => $branches,
                'products' => $products
            ];

            $this->view('layouts/main', ['title' => 'Create Purchase Order', 'content' => $this->renderView('purchases/create', $data)]);
        }
    }

    public function viewOrder($id) {
        $order = $this->purchaseOrderModel->getOrderById($id);
        
        if (!$order) {
            header('location: ' . URL_ROOT . '/purchases');
            exit;
        }

        // Check branch access
        if (Session::get('role') != 'super_admin' && $order->branch_id != Session::get('branch_id')) {
            header('location: ' . URL_ROOT . '/purchases');
            exit;
        }

        $items = $this->purchaseOrderModel->getOrderItems($id);

        $data = [
            'title' => 'Purchase Order Details',
            'order' => $order,
            'items' => $items
        ];

        $this->view('layouts/main', ['title' => 'Purchase Order #' . $order->order_number, 'content' => $this->renderView('purchases/view', $data)]);
    }

    public function receipt($id) {
        $order = $this->purchaseOrderModel->getOrderById($id);
        
        if (!$order) {
            header('location: ' . URL_ROOT . '/purchases');
            exit;
        }

        // Check branch access
        if (Session::get('role') != 'super_admin' && $order->branch_id != Session::get('branch_id')) {
            header('location: ' . URL_ROOT . '/purchases');
            exit;
        }

        $items = $this->purchaseOrderModel->getOrderItems($id);

        $data = [
            'order' => $order,
            'items' => $items
        ];

        extract($data);
        require_once __DIR__ . '/../views/purchases/receipt.php';
    }

    public function receive($id) {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if ($this->purchaseOrderModel->receiveOrder($id, Session::get('user_id'))) {
                // Create notification for received order
                $order = $this->purchaseOrderModel->getOrderById($id);
                $notificationModel = $this->model('Notification');
                $notificationModel->create([
                    'user_id' => Session::get('user_id'),
                    'title' => 'Purchase Order Received',
                    'message' => "Purchase order #{$order->order_number} has been received and inventory updated.",
                    'type' => 'success',
                    'link' => '/purchases/viewOrder/' . $id
                ]);

                Session::flash('success', 'Purchase order received and inventory updated');
                header('location: ' . URL_ROOT . '/purchases/viewOrder/' . $id);
            } else {
                Session::flash('error', 'Failed to receive purchase order');
                header('location: ' . URL_ROOT . '/purchases/viewOrder/' . $id);
            }
        } else {
            header('location: ' . URL_ROOT . '/purchases');
        }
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

            echo json_encode([
                'success' => true,
                'product' => [
                    'id' => $product->id,
                    'name' => $product->name,
                    'sku' => $product->sku,
                    'barcode' => $product->barcode
                ]
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Product not found']);
        }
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
        $orders = $this->purchaseOrderModel->getAllOrders($branch_id, $status);
        
        $filename = "purchase_orders_" . date('Y-m-d') . ".csv";
        
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        
        // Clean buffer to avoid HTML pollution
        if (ob_get_level()) ob_clean();
        
        $output = fopen('php://output', 'w');
        
        // Add BOM for Excel UTF-8 compatibility
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
        
        // Headers
        fputcsv($output, ['Order #', 'Supplier', 'Phone', 'Branch', 'Status', 'Total Amount', 'Date']);
        
        foreach ($orders as $order) {
            fputcsv($output, [
                $order->order_number,
                $order->supplier_name,
                $order->supplier_phone,
                $order->branch_name,
                ucfirst($order->status),
                $order->total_amount,
                date('Y-m-d H:i:s', strtotime($order->created_at))
            ]);
        }
        
        fclose($output);
        exit;
    }

    private function renderView($view, $data = []) {
        ob_start();
        extract($data);
        require_once __DIR__ . '/../views/' . $view . '.php';
        return ob_get_clean();
    }
}
