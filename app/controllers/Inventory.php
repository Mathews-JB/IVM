<?php
class Inventory extends Controller {
    private $productModel;
    private $companyModel;

    public function __construct() {
        if (!Session::isLoggedIn()) {
            header('location: ' . URL_ROOT . '/auth/login');
            exit;
        }

        $this->productModel = $this->model('Product');
        $this->companyModel = $this->model('Company');
    }

    public function index() {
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

        $products = $this->productModel->getAllProducts($company_id, $branch_id); // Show only active products
        $companies = $this->companyModel->getAllCompanies();

        $data = [
            'title' => 'Products',
            'products' => $products,
            'companies' => $companies,
            'selected_company' => $company_id
        ];

        ob_start();
        require_once '../app/views/inventory/list.php';
        $content = ob_get_clean();
        
        $data['content'] = $content;
        $this->view('layouts/main', $data);
    }

    public function archive() {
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

        // Get only inactive products
        $db = new Database();
        $sql = 'SELECT p.*, c.name as category_name, co.name as company_name 
                FROM products p 
                LEFT JOIN categories c ON p.category_id = c.id 
                LEFT JOIN companies co ON p.company_id = co.id 
                WHERE p.is_active = 0';
        
        if ($company_id) {
            $sql .= ' AND p.company_id = :company_id';
        }
        
        $sql .= ' ORDER BY p.created_at DESC';
        
        $db->query($sql);
        if ($company_id) {
            $db->bind(':company_id', $company_id);
        }
        $products = $db->resultSet();
        
        $companies = $this->companyModel->getAllCompanies();

        $data = [
            'title' => 'Archived Products',
            'products' => $products,
            'companies' => $companies,
            'selected_company' => $company_id
        ];

        ob_start();
        require_once '../app/views/inventory/archive.php';
        $content = ob_get_clean();
        
        $data['content'] = $content;
        $this->view('layouts/main', $data);
    }

    public function stock() {
        // Get branch filter for non-super-admin users
        $branch_id = null;
        $is_filtered = false;
        $branch_name = '';
        
        if (Session::get('role') != 'super_admin') {
            $branch_id = Session::get('branch_id');
            $is_filtered = true;
            
            // Get branch name for display
            $branchModel = $this->model('Branch');
            $branch = $branchModel->getBranchById($branch_id);
            $branch_name = $branch ? $branch->name : '';
        }

        // Get all inventory data with product details using a new Database instance
        $db = new Database();
        
        $sql = 'SELECT i.*, p.name as product_name, p.sku, p.reorder_level, 
                       b.name as branch_name, c.name as company_name
                FROM inventory i
                JOIN products p ON i.product_id = p.id
                JOIN branches b ON i.branch_id = b.id
                LEFT JOIN companies c ON p.company_id = c.id
                WHERE p.is_active = 1 AND p.company_id = b.company_id';
        
        if ($branch_id) {
            $sql .= ' AND i.branch_id = :branch_id';
        }
        
        $sql .= ' ORDER BY b.name ASC, p.name ASC';
        
        $db->query($sql);
        if ($branch_id) {
            $db->bind(':branch_id', $branch_id);
        }
        $inventory = $db->resultSet();

        $data = [
            'title' => 'Stock Levels',
            'inventory' => $inventory,
            'is_filtered' => $is_filtered,
            'branch_name' => $branch_name
        ];

        ob_start();
        require_once '../app/views/inventory/stock.php';
        $content = ob_get_clean();
        
        $data['content'] = $content;
        $this->view('layouts/main', $data);
    }

    public function viewProduct($id) {
        $product = $this->productModel->getProductById($id);

        if (!$product) {
            Session::flash('error', 'Product not found');
            header('location: ' . URL_ROOT . '/inventory');
            exit;
        }

        // Security Check: Ensure user belongs to the same company as the product
        if (Session::get('role') != 'super_admin') {
            $branch_id = Session::get('branch_id');
            $branch = $this->model('Branch')->getBranchById($branch_id);
            if ($branch && $product->company_id != $branch->company_id) {
                Session::flash('error', 'Access Denied');
                header('location: ' . URL_ROOT . '/inventory');
                exit;
            }
        }

        // Get inventory levels for this product
        $db = new Database();
        
        // Filter by branch for non-super-admins
        if (Session::get('role') != 'super_admin') {
            $branch_id = Session::get('branch_id');
            $db->query('SELECT i.*, b.name as branch_name 
                       FROM inventory i
                       JOIN branches b ON i.branch_id = b.id
                       WHERE i.product_id = :product_id AND i.branch_id = :branch_id
                       ORDER BY b.name ASC');
            $db->bind(':product_id', $id);
            $db->bind(':branch_id', $branch_id);
        } else {
            // Super admin sees all branches
            $db->query('SELECT i.*, b.name as branch_name 
                       FROM inventory i
                       JOIN branches b ON i.branch_id = b.id
                       WHERE i.product_id = :product_id
                       ORDER BY b.name ASC');
            $db->bind(':product_id', $id);
        }
        
        $inventory = $db->resultSet();

        $data = [
            'title' => 'View Product',
            'product' => $product,
            'inventory' => $inventory
        ];

        ob_start();
        require_once '../app/views/inventory/view.php';
        $content = ob_get_clean();
        
        $data['content'] = $content;
        $this->view('layouts/main', $data);
    }

    public function add() {
        // Get user's company if not super_admin
        if (Session::get('role') != 'super_admin') {
            $user = $this->model('User')->getUserById(Session::get('user_id'));
            $userBranch = $this->model('Branch')->getBranchById($user->branch_id);
            $companies = [$this->companyModel->getCompanyById($userBranch->company_id)];
        } else {
            $companies = $this->companyModel->getAllCompanies();
        }

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);

            $data = [
                'company_id' => trim($_POST['company_id']),
                'category_id' => !empty($_POST['category_id']) ? trim($_POST['category_id']) : null,
                'name' => trim($_POST['name']),
                'sku' => trim($_POST['sku']),
                'description' => trim($_POST['description']),
                'type' => trim($_POST['type']),
                'unit' => trim($_POST['unit']),
                'unit' => trim($_POST['unit']),
                'price' => floatval($_POST['price'] ?? 0),
                'reorder_level' => trim($_POST['reorder_level']),
                'opening_stock' => intval($_POST['opening_stock'] ?? 0),
                'branch_id' => Session::get('branch_id'),
                'user_id' => Session::get('user_id'),
                'companies' => $companies,
                'name_err' => '',
                'company_err' => ''
            ];

            // Validate
            if (empty($data['name'])) {
                $data['name_err'] = 'Please enter product name';
            }

            if (empty($data['company_id'])) {
                $data['company_err'] = 'Please select a company';
            } elseif (Session::get('role') != 'super_admin') {
                // Verify admin can only add products for their branch's company
                $user = $this->model('User')->getUserById(Session::get('user_id'));
                $userBranch = $this->model('Branch')->getBranchById($user->branch_id);
                if ($data['company_id'] != $userBranch->company_id) {
                    $data['company_err'] = 'You can only add products for your branch\'s company';
                }
            }

            // Make sure no errors
            if (empty($data['name_err']) && empty($data['company_err'])) {
                if ($this->productModel->addProduct($data)) {
                    Session::flash('success', 'Product added successfully');
                    header('location: ' . URL_ROOT . '/inventory');
                    exit;
                } else {
                    die('Something went wrong');
                }
            } else {
                ob_start();
                require_once '../app/views/inventory/add.php';
                $content = ob_get_clean();
                
                $data['content'] = $content;
                $data['title'] = 'Add Product';
                $this->view('layouts/main', $data);
            }
        } else {
            $data = [
                'title' => 'Add Product',
                'companies' => $companies,
                'company_id' => '',
                'category_id' => '',
                'name' => '',
                'sku' => '',
                'description' => '',
                'type' => 'stock',
                'unit' => 'pcs',
                'price' => '0.00',
                'reorder_level' => 10,
                'name_err' => '',
                'company_err' => ''
            ];

            ob_start();
            require_once '../app/views/inventory/add.php';
            $content = ob_get_clean();
            
            $data['content'] = $content;
            $this->view('layouts/main', $data);
        }
    }

    public function edit($id) {
        $companies = $this->companyModel->getAllCompanies();
        $product = $this->productModel->getProductById($id);

        if (!$product) {
            header('location: ' . URL_ROOT . '/inventory');
            exit;
        }

        // Security Check
        if (Session::get('role') != 'super_admin') {
            $branch_id = Session::get('branch_id');
            $branch = $this->model('Branch')->getBranchById($branch_id);
            if ($branch && $product->company_id != $branch->company_id) {
                Session::flash('error', 'Access Denied');
                header('location: ' . URL_ROOT . '/inventory');
                exit;
            }
        }

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);

            $data = [
                'id' => $id,
                'category_id' => !empty($_POST['category_id']) ? trim($_POST['category_id']) : null,
                'name' => trim($_POST['name']),
                'sku' => trim($_POST['sku']),
                'description' => trim($_POST['description']),
                'type' => trim($_POST['type']),
                'unit' => trim($_POST['unit']),
                'reorder_level' => trim($_POST['reorder_level']),
                'companies' => $companies,
                'product' => $product,
                'name_err' => ''
            ];

            if (empty($data['name'])) {
                $data['name_err'] = 'Please enter product name';
            }

            if (empty($data['name_err'])) {
                if ($this->productModel->updateProduct($data)) {
                    Session::flash('success', 'Product updated successfully');
                    header('location: ' . URL_ROOT . '/inventory');
                    exit;
                } else {
                    die('Something went wrong');
                }
            } else {
                ob_start();
                require_once '../app/views/inventory/edit.php';
                $content = ob_get_clean();
                
                $data['content'] = $content;
                $data['title'] = 'Edit Product';
                $this->view('layouts/main', $data);
            }
        } else {
            $data = [
                'title' => 'Edit Product',
                'companies' => $companies,
                'product' => $product,
                'id' => $id,
                'category_id' => $product->category_id,
                'name' => $product->name,
                'sku' => $product->sku,
                'description' => $product->description,
                'type' => $product->type,
                'unit' => $product->unit,
                'reorder_level' => $product->reorder_level,
                'name_err' => ''
            ];

            ob_start();
            require_once '../app/views/inventory/edit.php';
            $content = ob_get_clean();
            
            $data['content'] = $content;
            $this->view('layouts/main', $data);
        }
    }

    public function delete($id) {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Soft delete - no need for foreign key checks anymore
            $result = $this->productModel->deleteProduct($id);
            
            if ($result['success']) {
                Session::flash('success', $result['message']);
            } else {
                Session::flash('error', $result['message']);
            }
            
            header('location: ' . URL_ROOT . '/inventory');
            exit;
        } else {
            header('location: ' . URL_ROOT . '/inventory');
            exit;
        }
    }
    
    // Reactivate product
    public function reactivate($id) {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $result = $this->productModel->reactivateProduct($id);
            
            if ($result['success']) {
                Session::flash('success', $result['message']);
            } else {
                Session::flash('error', $result['message']);
            }
            
            header('location: ' . URL_ROOT . '/inventory');
            exit;
        }
    }

    // API endpoint to get all products with inventory
    public function getProducts() {
        header('Content-Type: application/json');
        
        $branch_id = Session::get('branch_id');
        $products = $this->productModel->getAllProducts(null, $branch_id);
        
        // Add inventory info to each product
        foreach ($products as $product) {
            $inventory = $this->productModel->getInventoryByProductAndBranch($product->id, $branch_id);
            $product->available_stock = $inventory ? $inventory->quantity : 0;
        }
        
        echo json_encode(['success' => true, 'products' => $products]);
        exit;
    }

    // API endpoint to search products
    public function searchProducts() {
        header('Content-Type: application/json');
        
        if (!isset($_GET['q'])) {
            echo json_encode(['success' => false, 'products' => []]);
            exit;
        }
        
        $query = trim($_GET['q']);
        $branch_id = Session::get('branch_id');
        
        // Search products by name or SKU
        $this->productModel->db->query('SELECT p.* FROM products p WHERE (p.name LIKE :query OR p.sku LIKE :query) LIMIT 20');
        $this->productModel->db->bind(':query', '%' . $query . '%');
        $products = $this->productModel->db->resultSet();
        
        // Add inventory info
        foreach ($products as $product) {
            $inventory = $this->productModel->getInventoryByProductAndBranch($product->id, $branch_id);
            $product->available_stock = $inventory ? $inventory->quantity : 0;
        }
        
        echo json_encode(['success' => true, 'products' => $products]);
        exit;
    }
    // API endpoint to get next SKU sequence
    public function ajaxGetNextSku() {
        if (!Session::isLoggedIn()) {
            echo json_encode(['error' => 'Unauthorized']);
            exit;
        }

        $prefix = isset($_GET['prefix']) ? trim($_GET['prefix']) : '';
        
        if (empty($prefix)) {
            echo json_encode(['sequence' => '001']);
            exit;
        }

        $nextSeq = $this->productModel->getNextSkuSequence($prefix);
        
        // Pad with zeros (e.g., 1 -> 001)
        $sequence = str_pad($nextSeq, 3, '0', STR_PAD_LEFT);
        
        header('Content-Type: application/json');
        echo json_encode(['sequence' => $sequence]);
        exit;
    }
    // API endpoint to add product via AJAX
    public function ajaxAddProduct() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);

            if (!Session::isLoggedIn()) {
                echo json_encode(['success' => false, 'message' => 'Unauthorized']);
                exit;
            }

            // Get user's branch for company validation
            if (Session::get('role') != 'super_admin') {
                $user = $this->model('User')->getUserById(Session::get('user_id'));
                $userBranch = $this->model('Branch')->getBranchById($user->branch_id);
                $allowedCompanyId = $userBranch->company_id;
                
                if ($_POST['company_id'] != $allowedCompanyId) {
                    echo json_encode(['success' => false, 'message' => 'Unauthorized company']);
                    exit;
                }
            }

            $data = [
                'company_id' => trim($_POST['company_id']),
                'category_id' => null, // Optional
                'name' => trim($_POST['name']),
                'sku' => trim($_POST['sku']),
                'description' => trim($_POST['description']),
                'type' => trim($_POST['type']),
                'unit' => trim($_POST['unit']),
                'price' => floatval($_POST['price'] ?? 0),
                'reorder_level' => trim($_POST['reorder_level'])
            ];

            // Validate
            if (empty($data['name']) || empty($data['company_id'])) {
                echo json_encode(['success' => false, 'message' => 'Missing required fields']);
                exit;
            }

            // Check if SKU exists
            if (!empty($data['sku'])) {
                $existing = $this->productModel->findByBarcodeOrSku($data['sku']);
                if ($existing) {
                    echo json_encode(['success' => false, 'message' => 'SKU already exists']);
                    exit;
                }
            }

            try {
                $productId = $this->productModel->addProduct($data);
                if ($productId) {
                    // Fetch full product details
                    $product = $this->productModel->getProductById($productId);
                    
                    // Format for JSON
                    $responseProduct = [
                        'id' => $product->id,
                        'name' => $product->name,
                        'sku' => $product->sku,
                        'company_id' => $product->company_id,
                        'company_name' => $product->company_name,
                        'price' => 0.00
                    ];

                    echo json_encode(['success' => true, 'product' => $responseProduct]);
                } else {
                    echo json_encode(['success' => false, 'message' => 'Database error']);
                }
            } catch (Exception $e) {
                echo json_encode(['success' => false, 'message' => $e->getMessage()]);
            }
        }
    }

    public function exportProductsCsv() {
        if (!Session::isLoggedIn()) {
            header('location: ' . URL_ROOT . '/auth/login');
            exit;
        }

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

        $products = $this->productModel->getAllProducts($company_id, $branch_id);
        
        $filename = "products_export_" . date('Y-m-d') . ".csv";
        
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        
        // Clean buffer to avoid HTML pollution
        if (ob_get_level()) ob_clean();
        
        $output = fopen('php://output', 'w');
        
        // Add BOM for Excel UTF-8 compatibility
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
        
        // Headers
        fputcsv($output, ['ID', 'Name', 'SKU', 'Category', 'Company', 'Type', 'Unit', 'Price', 'Reorder Level']);
        
        foreach ($products as $product) {
            fputcsv($output, [
                $product->id,
                $product->name,
                $product->sku,
                $product->category_name ?? 'N/A',
                $product->company_name ?? 'N/A',
                $product->type,
                $product->unit,
                $product->price,
                $product->reorder_level
            ]);
        }
        
        fclose($output);
        exit;
    }

    public function exportStockCsv() {
        if (!Session::isLoggedIn()) {
            header('location: ' . URL_ROOT . '/auth/login');
            exit;
        }

        $branch_id = null;
        if (Session::get('role') != 'super_admin') {
            $branch_id = Session::get('branch_id');
        }

        // Reuse logic from stock() method for data fetching
        $db = new Database();
        
        $sql = 'SELECT i.*, p.name as product_name, p.sku, p.reorder_level, 
                       b.name as branch_name, c.name as company_name
                FROM inventory i
                JOIN products p ON i.product_id = p.id
                JOIN branches b ON i.branch_id = b.id
                LEFT JOIN companies c ON p.company_id = c.id
                WHERE p.is_active = 1 AND p.company_id = b.company_id';
        
        if ($branch_id) {
            $sql .= ' AND i.branch_id = :branch_id';
        }
        
        $sql .= ' ORDER BY b.name ASC, p.name ASC';
        
        $db->query($sql);
        if ($branch_id) {
            $db->bind(':branch_id', $branch_id);
        }
        $inventory = $db->resultSet();
        
        $filename = "stock_levels_" . date('Y-m-d') . ".csv";
        
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        
        // Clean buffer to avoid HTML pollution
        if (ob_get_level()) ob_clean();
        
        $output = fopen('php://output', 'w');
        
        // Add BOM for Excel UTF-8 compatibility
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
        
        // Headers
        fputcsv($output, ['Product Name', 'SKU', 'Branch', 'Quantity', 'Reorder Level', 'Status']);
        
        foreach ($inventory as $item) {
            $status = 'In Stock';
            if ($item->quantity <= 0) {
                $status = 'Out of Stock';
            } elseif ($item->quantity <= $item->reorder_level) {
                $status = 'Low Stock';
            }

            fputcsv($output, [
                $item->product_name,
                $item->sku,
                $item->branch_name,
                $item->quantity,
                $item->reorder_level,
                $status
            ]);
        }
        
        fclose($output);
        exit;
    }
}
