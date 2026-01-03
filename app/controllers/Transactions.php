<?php
class Transactions extends Controller {
    private $transactionModel;
    private $companyModel;

    public function __construct() {
        if (!Session::isLoggedIn()) {
            header('location: ' . URL_ROOT . '/auth/login');
            exit;
        }

        $this->transactionModel = $this->model('Transaction');
        $this->companyModel = $this->model('Company');
    }

    public function index() {
        $company_id = isset($_GET['company']) ? $_GET['company'] : null;
        $start_date = isset($_GET['start_date']) ? $_GET['start_date'] : date('Y-m-d', strtotime('-30 days'));
        $end_date = isset($_GET['end_date']) ? $_GET['end_date'] : date('Y-m-d');
        $type = isset($_GET['type']) ? $_GET['type'] : null;

        $branch_id = null;
        if (Session::get('role') != 'super_admin') {
            $branch_id = Session::get('branch_id');
        }

        $transactions = $this->transactionModel->getTransactions($company_id, $branch_id, $start_date, $end_date, $type);

        $data = [
            'title' => 'Transactions',
            'transactions' => $transactions,
            'companies' => $this->companyModel->getAllCompanies(),
            'selected_company' => $company_id,
            'start_date' => $start_date,
            'end_date' => $end_date,
            'selected_type' => $type
        ];

        $this->view('layouts/main', ['title' => 'Transactions', 'content' => $this->renderView('transactions/index', $data)]);
    }

    // Helper to render view into variable
    private function renderView($view, $data = []) {
        ob_start();
        extract($data);
        require_once __DIR__ . '/../views/' . $view . '.php';
        return ob_get_clean();
    }
}
