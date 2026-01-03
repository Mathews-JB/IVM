<?php
class Companies extends Controller {
    private $companyModel;

    public function __construct() {
        if (!Session::isLoggedIn()) {
            header('location: ' . URL_ROOT . '/auth/login');
            exit;
        }

        // Only super admins can manage companies
        if (Session::get('role') != 'super_admin') {
            header('location: ' . URL_ROOT . '/dashboard');
            exit;
        }

        $this->companyModel = $this->model('Company');
    }

    public function index() {
        $companies = $this->companyModel->getAllCompanies();

        $data = [
            'title' => 'Companies',
            'companies' => $companies
        ];

        $this->view('layouts/main', ['title' => 'Companies', 'content' => $this->renderView('companies/index', $data)]);
    }

    public function add() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);

            $data = [
                'name' => trim($_POST['name']),
                'email' => trim($_POST['email']),
                'phone' => trim($_POST['phone']),
                'address' => trim($_POST['address']),
                'name_err' => ''
            ];

            if (empty($data['name'])) {
                $data['name_err'] = 'Please enter company name';
            }

            if (empty($data['name_err'])) {
                if ($this->companyModel->addCompany($data)) {
                    Session::flash('success', 'Company added successfully');
                    header('location: ' . URL_ROOT . '/companies');
                    exit;
                } else {
                    die('Something went wrong');
                }
            } else {
                $this->view('layouts/main', ['title' => 'Add Company', 'content' => $this->renderView('companies/add', $data)]);
            }
        } else {
            $data = [
                'name' => '',
                'email' => '',
                'phone' => '',
                'address' => '',
                'name_err' => ''
            ];

            $this->view('layouts/main', ['title' => 'Add Company', 'content' => $this->renderView('companies/add', $data)]);
        }
    }

    public function edit($id) {
        $company = $this->companyModel->getCompanyById($id);

        if (!$company) {
            header('location: ' . URL_ROOT . '/companies');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);

            $data = [
                'id' => $id,
                'name' => trim($_POST['name']),
                'email' => trim($_POST['email']),
                'phone' => trim($_POST['phone']),
                'address' => trim($_POST['address']),
                'name_err' => ''
            ];

            if (empty($data['name'])) {
                $data['name_err'] = 'Please enter company name';
            }

            if (empty($data['name_err'])) {
                if ($this->companyModel->updateCompany($data)) {
                    Session::flash('success', 'Company updated successfully');
                    header('location: ' . URL_ROOT . '/companies');
                    exit;
                } else {
                    die('Something went wrong');
                }
            } else {
                $this->view('layouts/main', ['title' => 'Edit Company', 'content' => $this->renderView('companies/edit', $data)]);
            }
        } else {
            $data = [
                'id' => $id,
                'name' => $company->name,
                'email' => $company->email,
                'phone' => $company->phone,
                'address' => $company->address,
                'name_err' => ''
            ];

            $this->view('layouts/main', ['title' => 'Edit Company', 'content' => $this->renderView('companies/edit', $data)]);
        }
    }

    public function delete($id) {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if ($this->companyModel->deleteCompany($id)) {
                Session::flash('success', 'Company deleted successfully');
                header('location: ' . URL_ROOT . '/companies');
            } else {
                die('Something went wrong');
            }
        } else {
            header('location: ' . URL_ROOT . '/companies');
        }
    }

    private function renderView($view, $data = []) {
        ob_start();
        extract($data);
        require_once __DIR__ . '/../views/' . $view . '.php';
        return ob_get_clean();
    }
}
