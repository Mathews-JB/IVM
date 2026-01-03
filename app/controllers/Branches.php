<?php
class Branches extends Controller {
    private $branchModel;
    private $companyModel;

    public function __construct() {
        if (!Session::isLoggedIn()) {
            header('location: ' . URL_ROOT . '/auth/login');
            exit;
        }

        // Only super admins can manage branches
        if (Session::get('role') != 'super_admin') {
            header('location: ' . URL_ROOT . '/dashboard');
            exit;
        }

        $this->branchModel = $this->model('Branch');
        $this->companyModel = $this->model('Company');
    }

    public function index() {
        $branches = $this->branchModel->getAllBranches();

        $data = [
            'title' => 'Branches',
            'branches' => $branches
        ];

        $this->view('layouts/main', ['title' => 'Branches', 'content' => $this->renderView('branches/index', $data)]);
    }

    public function add() {
        $companies = $this->companyModel->getAllCompanies();

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);

            $data = [
                'company_id' => trim($_POST['company_id']),
                'name' => trim($_POST['name']),
                'location' => trim($_POST['location']),
                'phone' => trim($_POST['phone']),
                'companies' => $companies,
                'name_err' => '',
                'company_err' => ''
            ];

            if (empty($data['name'])) {
                $data['name_err'] = 'Please enter branch name';
            }

            if (empty($data['company_id'])) {
                $data['company_err'] = 'Please select a company';
            }

            if (empty($data['name_err']) && empty($data['company_err'])) {
                if ($this->branchModel->addBranch($data)) {
                    Session::flash('success', 'Branch added successfully');
                    header('location: ' . URL_ROOT . '/branches');
                    exit;
                } else {
                    die('Something went wrong');
                }
            } else {
                $this->view('layouts/main', ['title' => 'Add Branch', 'content' => $this->renderView('branches/add', $data)]);
            }
        } else {
            $data = [
                'company_id' => '',
                'name' => '',
                'location' => '',
                'phone' => '',
                'companies' => $companies,
                'name_err' => '',
                'company_err' => ''
            ];

            $this->view('layouts/main', ['title' => 'Add Branch', 'content' => $this->renderView('branches/add', $data)]);
        }
    }

    public function edit($id) {
        $branch = $this->branchModel->getBranchById($id);
        $companies = $this->companyModel->getAllCompanies();

        if (!$branch) {
            header('location: ' . URL_ROOT . '/branches');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);

            $data = [
                'id' => $id,
                'company_id' => trim($_POST['company_id']),
                'name' => trim($_POST['name']),
                'location' => trim($_POST['location']),
                'phone' => trim($_POST['phone']),
                'companies' => $companies,
                'name_err' => '',
                'company_err' => ''
            ];

            if (empty($data['name'])) {
                $data['name_err'] = 'Please enter branch name';
            }

            if (empty($data['company_id'])) {
                $data['company_err'] = 'Please select a company';
            }

            if (empty($data['name_err']) && empty($data['company_err'])) {
                if ($this->branchModel->updateBranch($data)) {
                    Session::flash('success', 'Branch updated successfully');
                    header('location: ' . URL_ROOT . '/branches');
                    exit;
                } else {
                    die('Something went wrong');
                }
            } else {
                $this->view('layouts/main', ['title' => 'Edit Branch', 'content' => $this->renderView('branches/edit', $data)]);
            }
        } else {
            $data = [
                'id' => $id,
                'company_id' => $branch->company_id,
                'name' => $branch->name,
                'location' => $branch->location ?? '',
                'phone' => $branch->phone ?? '',
                'companies' => $companies,
                'name_err' => '',
                'company_err' => ''
            ];

            $this->view('layouts/main', ['title' => 'Edit Branch', 'content' => $this->renderView('branches/edit', $data)]);
        }
    }

    public function delete($id) {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Check if branch has dependencies
            if ($this->branchModel->hasDependencies($id)) {
                // Get detailed counts
                $details = $this->branchModel->getDependencyDetails($id);
                
                $message = '❌ Cannot delete branch. It has associated records:<br><br>';
                if ($details['purchase_orders'] > 0) {
                    $message .= '📦 ' . $details['purchase_orders'] . ' Purchase Order(s)<br>';
                }
                if ($details['sales_orders'] > 0) {
                    $message .= '🛒 ' . $details['sales_orders'] . ' Sales Order(s)<br>';
                }
                if ($details['users'] > 0) {
                    $message .= '👥 ' . $details['users'] . ' User(s)<br>';
                }
                $message .= '<br>Please remove or reassign these records first.';
                
                Session::flash('error', $message);
                header('location: ' . URL_ROOT . '/branches');
                exit;
            }
            
            if ($this->branchModel->deleteBranch($id)) {
                Session::flash('success', 'Branch deleted successfully');
                header('location: ' . URL_ROOT . '/branches');
            } else {
                Session::flash('error', 'Failed to delete branch');
                header('location: ' . URL_ROOT . '/branches');
            }
        } else {
            header('location: ' . URL_ROOT . '/branches');
        }
    }

    private function renderView($view, $data = []) {
        ob_start();
        extract($data);
        require_once __DIR__ . '/../views/' . $view . '.php';
        return ob_get_clean();
    }
}
