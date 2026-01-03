<?php
class Users extends Controller {
    private $userModel;
    private $companyModel;

    public function __construct() {
        if (!Session::isLoggedIn()) {
            header('location: ' . URL_ROOT . '/auth/login');
            exit;
        }

        // Only admins can access
        if (Session::get('role') != 'super_admin' && Session::get('role') != 'admin') {
            header('location: ' . URL_ROOT . '/dashboard');
            exit;
        }

        $this->userModel = $this->model('User');
        $this->companyModel = $this->model('Company');
    }

    public function index() {
        // If not super admin, filter by branch
        $branch_id = null;
        if (Session::get('role') != 'super_admin') {
            $branch_id = Session::get('branch_id');
        }
        

        
        // Super admins should see inactive users (pending approval)
        $include_inactive = (Session::get('role') == 'super_admin');
        $all_users = $this->userModel->getAllUsers($branch_id, $include_inactive);
        
        // Filter: Show Active users OR Pending users (inactive but never logged in)
        // Hide: Deactivated users (inactive AND have logged in before)
        $users = array_filter($all_users, function($user) {
            // Always show active
            if ($user->is_active == 1) return true;
            
            // Show if inactive but never logged in (Pending)
            if ($user->is_active == 0 && empty($user->last_login)) return true;
            
            // Hide otherwise (Deactivated)
            return false;
        });
        

        $companies = $this->companyModel->getAllCompanies();

        $data = [
            'title' => 'User Management',
            'users' => $users,
            'companies' => $companies
        ];

        ob_start();
        require_once '../app/views/users/list.php';
        $content = ob_get_clean();
        
        $data['content'] = $content;
        $this->view('layouts/main', $data);
    }

    public function directory() {
        // Only super admins can access
        if (Session::get('role') != 'super_admin') {
            header('location: ' . URL_ROOT . '/dashboard');
            exit;
        }

        $role_filter = isset($_GET['role']) ? $_GET['role'] : '';
        $search = isset($_GET['search']) ? $_GET['search'] : '';
        
        // Get all users
        $users = $this->userModel->getAllUsers();
        
        // Filter by role if specified
        if ($role_filter && $role_filter != 'all') {
            $users = array_filter($users, function($user) use ($role_filter) {
                return $user->role == $role_filter;
            });
        }
        
        // Filter by search if specified
        if ($search) {
            $users = array_filter($users, function($user) use ($search) {
                return stripos($user->full_name, $search) !== false || 
                       stripos($user->email, $search) !== false ||
                       stripos($user->username, $search) !== false;
            });
        }

        $data = [
            'title' => 'User Directory',
            'users' => $users,
            'role_filter' => $role_filter,
            'search' => $search
        ];

        ob_start();
        require_once '../app/views/users/directory.php';
        $content = ob_get_clean();
        
        $data['content'] = $content;
        $this->view('layouts/main', $data);
    }

    public function invite() {
        // Only super admins can invite
        if (Session::get('role') != 'super_admin') {
            header('location: ' . URL_ROOT . '/users');
            exit;
        }

        $companies = $this->companyModel->getAllCompanies();
        $branches = [];

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);

            $data = [
                'email' => trim($_POST['email']),
                'role' => trim($_POST['role']),
                'branch_id' => !empty($_POST['branch_id']) && $_POST['branch_id'] !== 'Select Branch' ? trim($_POST['branch_id']) : null,
                'companies' => $companies,
                'branches' => $branches,
                'email_err' => '',
                'branch_err' => ''
            ];

            // Validate Email
            if (empty($data['email'])) {
                $data['email_err'] = 'Please enter email';
            } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
                $data['email_err'] = 'Invalid email format';
            }

            // Validate Branch
            if (in_array($data['role'], ['admin', 'manager', 'staff']) && empty($data['branch_id'])) {
                $data['branch_err'] = 'Branch is required for this role';
            }

            if (empty($data['email_err']) && empty($data['branch_err'])) {
                // Generate secure token
                $token = bin2hex(random_bytes(32));
                
                $invitationData = [
                    'email' => $data['email'],
                    'token' => $token,
                    'role' => $data['role'],
                    'branch_id' => $data['branch_id'],
                    'expires_at' => date('Y-m-d H:i:s', strtotime('+48 hours')),
                    'created_by' => Session::get('user_id')
                ];

                $invitationModel = $this->model('Invitation');
                if ($invitationModel->createInvitation($invitationData)) {
                    // Send Email Implementation
                    $inviteLink = URL_ROOT . '/auth/accept_invite/' . $token;
                    $subject = "You are invited to join " . SITENAME;
                    $message = "You have been invited to join the Inventory Management System.\n\n";
                    $message .= "Role: " . ucfirst($data['role']) . "\n";
                    $message .= "Click the link below to set up your account:\n";
                    $message .= $inviteLink . "\n\n";
                    $message .= "This link expires in 48 hours.";
                    $headers = "From: no-reply@ivmsystem.com" . "\r\n";
                    
                    // Send Email
                    $to = $data['email'];
                    $subject = "Invitation to join " . SITENAME;
                    
                    // HTML Email Template
                    $message = '
                    <html>
                    <head>
                        <title>Invitation to join ' . SITENAME . '</title>
                        <style>
                            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                            .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                            .header { background: #4f46e5; color: white; padding: 20px; text-align: center; border-radius: 10px 10px 0 0; }
                            .content { background: #f9fafb; padding: 30px; border: 1px solid #e5e7eb; border-radius: 0 0 10px 10px; }
                            .button { display: inline-block; padding: 12px 24px; background: #4f46e5; color: white; text-decoration: none; border-radius: 5px; font-weight: bold; margin: 20px 0; }
                            .footer { text-align: center; padding-top: 20px; font-size: 12px; color: #6b7280; }
                        </style>
                    </head>
                    <body>
                        <div class="container">
                            <div class="header">
                                <h1>Welcome to ' . SITENAME . '</h1>
                            </div>
                            <div class="content">
                                <p>Hello,</p>
                                <p>You have been invited to join <strong>' . SITENAME . '</strong> as a <strong>' . ucfirst($data['role']) . '</strong>.</p>
                                <p>To set up your account and get started, please click the button below:</p>
                                <div style="text-align: center;">
                                    <a href="' . $inviteLink . '" class="button">Accept Invitation</a>
                                </div>
                                <p>Or copy and paste this link into your browser:</p>
                                <p><small>' . $inviteLink . '</small></p>
                                <p>This link will expire in 48 hours.</p>
                            </div>
                            <div class="footer">
                                <p>&copy; ' . date('Y') . ' ' . SITENAME . '. All rights reserved.</p>
                            </div>
                        </div>
                    </body>
                    </html>
                    ';

                    // Headers for HTML email
                    $headers = "MIME-Version: 1.0" . "\r\n";
                    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
                    $headers .= 'From: ' . SITENAME . ' <no-reply@' . $_SERVER['HTTP_HOST'] . '>' . "\r\n";
                    $headers .= 'X-Mailer: PHP/' . phpversion();

                    // Attempt to send email
                    if (Session::get('role') == 'super_admin') {
                       @mail($to, $subject, $message, $headers);
                    }

                    // Render Success View (Keep this for backup/verification)
                    $data['success'] = true;
                    $data['invite_link'] = $inviteLink;
                    
                    ob_start();
                    require_once '../app/views/users/invite.php';
                    $content = ob_get_clean();
                    $data['content'] = $content;
                    $data['title'] = 'Invitation Sent';
                    $this->view('layouts/main', $data);
                    exit;
                } else {
                    die('Something went wrong');
                }
            } else {
                ob_start();
                require_once '../app/views/users/invite.php';
                $content = ob_get_clean();
                $data['content'] = $content;
                $data['title'] = 'Invite User';
                $this->view('layouts/main', $data);
            }
        } else {
            $data = [
                'email' => '',
                'role' => 'staff',
                'branch_id' => '',
                'companies' => $companies,
                'branches' => $branches,
                'email_err' => '',
                'branch_err' => ''
            ];

            ob_start();
            require_once '../app/views/users/invite.php';
            $content = ob_get_clean();
            $data['content'] = $content;
            $data['title'] = 'Invite User';
            $this->view('layouts/main', $data);
        }
    }

    public function invitations() {
        if (Session::get('role') != 'super_admin') {
            header('location: ' . URL_ROOT . '/users');
            exit;
        }

        $invitations = $this->model('Invitation')->getAllInvitations();
        
        $data = [
            'title' => 'Invitation Repository',
            'invitations' => $invitations
        ];

        ob_start();
        require_once '../app/views/users/invitations.php';
        $content = ob_get_clean();
        
        $data['content'] = $content;
        $this->view('layouts/main', $data);
    }

    public function deleteInvitation($id) {
        if (Session::get('role') != 'super_admin') {
            header('location: ' . URL_ROOT . '/users');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if ($this->model('Invitation')->deleteInvitation($id)) {
                Session::flash('success', 'Invitation deleted successfully');
            } else {
                Session::flash('error', 'Failed to delete invitation');
            }
            header('location: ' . URL_ROOT . '/users/invitations');
        }
    }

    public function add() {
        $companies = $this->companyModel->getAllCompanies();
        $branches = [];

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);

            $data = [
                'branch_id' => !empty($_POST['branch_id']) && $_POST['branch_id'] !== 'Select Branch' ? trim($_POST['branch_id']) : null,
                'username' => trim($_POST['username']),
                'password' => trim($_POST['password']),
                'full_name' => trim($_POST['full_name']),
                'email' => trim($_POST['email']),
                'role' => trim($_POST['role']),
                'companies' => $companies,
                'branches' => $branches,
                'username_err' => '',
                'password_err' => '',
                'full_name_err' => '',
                'email_err' => ''
            ];

            // Validate and Enforce Permissions
            if (Session::get('role') != 'super_admin') {
                // Force branch_id for non-super admins
                $data['branch_id'] = Session::get('branch_id');
                
                // Prevent creating super_admin
                if ($data['role'] == 'super_admin') {
                    $data['role'] = 'staff'; // Fallback
                    Session::flash('error', 'You cannot create Super Admin users', 'alert alert-danger');
                }
                
                // Users created by admins are pending approval (inactive)
                $data['is_active'] = 0;
            } else {
                // Super admins create active users by default
                $data['is_active'] = 1;
            }

            // Validate
            if (empty($data['username'])) {
                $data['username_err'] = 'Please enter username';
            } elseif ($this->userModel->findUserByUsername($data['username'])) {
                $data['username_err'] = 'Username already exists';
            }

            if (empty($data['full_name'])) {
                $data['full_name_err'] = 'Please enter full name';
            }

            if (empty($data['email'])) {
                $data['email_err'] = 'Please enter email';
            } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
                $data['email_err'] = 'Invalid email format';
            }

            if (empty($data['password'])) {
                $data['password_err'] = 'Please enter password';
            } elseif (strlen($data['password']) < 6) {
                $data['password_err'] = 'Password must be at least 6 characters';
            }


            if (in_array($data['role'], ['admin', 'manager', 'staff']) && empty($data['branch_id'])) {
                Session::flash('error', 'Branch is required for ' . ucfirst($data['role']) . ' role');
                // Re-render view logic... actually just blocking save is good, but we need to pass error.
                // The current flow doesn't handle generic errors well in standard vars, it uses Session flash for success.
                // Let's add a dedicated error field or just return to view with error.
                $data['branch_err'] = 'Branch is required for this role'; // We need to add this to the view too? Or just use flash.
            }

            if (empty($data['username_err']) && empty($data['full_name_err']) && empty($data['password_err']) && empty($data['email_err']) && empty($data['branch_err'] ?? '')) {
                $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
                
                if ($this->userModel->register($data)) {
                    if ($data['is_active'] == 0) {
                        Session::flash('success', 'User added successfully and is pending approval by Super Admin');
                    } else {
                        Session::flash('success', 'User added successfully');
                    }
                    header('location: ' . URL_ROOT . '/users');
                    exit;
                } else {
                    die('Something went wrong');
                }
            } else {
                ob_start();
                require_once '../app/views/users/add.php';
                $content = ob_get_clean();
                
                $data['content'] = $content;
                $data['title'] = 'Add User';
                $this->view('layouts/main', $data);
            }
        } else {
            $data = [
                'title' => 'Add User',
                'companies' => $companies,
                'branches' => $branches,
                'branch_id' => '',
                'username' => '',
                'password' => '',
                'full_name' => '',
                'email' => '',
                'role' => 'staff',
                'username_err' => '',
                'password_err' => '',
                'full_name_err' => '',
                'email_err' => ''
            ];

            ob_start();
            require_once '../app/views/users/add.php';
            $content = ob_get_clean();
            
            $data['content'] = $content;
            $this->view('layouts/main', $data);
        }
    }

    public function delete($id) {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Prevent self-deletion
            if ($id == Session::get('user_id')) {
                Session::flash('error', 'You cannot delete your own account');
                header('location: ' . URL_ROOT . '/users');
                exit;
            }

            $result = $this->userModel->deleteUser($id);
            
            if ($result['success']) {
                Session::flash('success', $result['message']);
            } else {
                Session::flash('error', $result['message']);
            }
            
            header('location: ' . URL_ROOT . '/users');
            exit;
        }
    }
    // Reset user password to default
    public function resetPassword($id) {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $defaultPassword = 'password123';
            $hashedPassword = password_hash($defaultPassword, PASSWORD_DEFAULT);
            
            if ($this->userModel->resetPassword($id, $hashedPassword)) {
                Session::flash('success', 'Password reset successfully. New password: password123');
                header('location: ' . URL_ROOT . '/users');
            } else {
                Session::flash('error', 'Failed to reset password');
                header('location: ' . URL_ROOT . '/users');
            }
        } else {
            header('location: ' . URL_ROOT . '/users');
        }
    }
    
    // Reactivate user
    public function reactivate($id) {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Only super admins can reactivate users
            if (Session::get('role') != 'super_admin') {
                Session::flash('error', 'Only super admins can reactivate users');
                header('location: ' . URL_ROOT . '/users');
                exit;
            }
            
            $result = $this->userModel->reactivateUser($id);
            
            if ($result['success']) {
                Session::flash('success', $result['message']);
            } else {
                Session::flash('error', $result['message']);
            }
            
            header('location: ' . URL_ROOT . '/users');
            exit;
        }
    }

    // Edit User
    public function edit($id) {
        $user = $this->userModel->getUserById($id);
        
        if (!$user) {
            header('location: ' . URL_ROOT . '/users');
            exit;
        }

        // Security Check: Non-super admins can only edit users in their branch
        if (Session::get('role') != 'super_admin') {
            if ($user->branch_id != Session::get('branch_id')) {
                Session::flash('error', 'Access Denied: You can only edit users in your branch');
                header('location: ' . URL_ROOT . '/users');
                exit;
            }
        }

        $companies = $this->companyModel->getAllCompanies();
        $branches = [];
        
        // If user has a company (derived from branch), fetch branches for that company
        $userCompanyId = null;
        if ($user->branch_id) {
             $branch = $this->model('Branch')->getBranchById($user->branch_id);
             $userCompanyId = $branch ? $branch->company_id : null;
             if ($userCompanyId) {
                 $branches = $this->model('Branch')->getBranchesByCompany($userCompanyId);
             }
        }

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);

            $data = [
                'id' => $id,
                'user' => $user,
                'companies' => $companies,
                'all_branches' => $branches,
                'branch_id' => !empty($_POST['branch_id']) && $_POST['branch_id'] !== 'Select Branch' ? trim($_POST['branch_id']) : null,
                'username' => trim($_POST['username']),
                'password' => trim($_POST['password']),
                'full_name' => trim($_POST['full_name']),
                'role' => trim($_POST['role']),
                'username_err' => '',
                'password_err' => '',
                'full_name_err' => '',
                'branch_err' => ''
            ];

            // Validate Permissions on Post Data
            if (Session::get('role') != 'super_admin') {
                $data['branch_id'] = Session::get('branch_id'); // Force branch
                if ($data['role'] == 'super_admin') {
                    $data['role'] = 'staff'; // Prevent privilege escalation
                    // Optionally set an error, but forcing staff is safer default behavior
                }
            }

            // Validate
            if (empty($data['username'])) {
                $data['username_err'] = 'Please enter username';
            } else {
                $existingUser = $this->userModel->findUserByUsername($data['username']);
                if ($existingUser && $existingUser->id != $id) {
                    $data['username_err'] = 'Username already exists';
                }
            }

            if (empty($data['full_name'])) {
                $data['full_name_err'] = 'Please enter full name';
            }

            if (!empty($data['password']) && strlen($data['password']) < 6) {
                $data['password_err'] = 'Password must be at least 6 characters';
            }

            if (in_array($data['role'], ['admin', 'manager', 'staff']) && empty($data['branch_id'])) {
                $data['branch_err'] = 'Branch is required for this role';
            }

            if (empty($data['username_err']) && empty($data['full_name_err']) && empty($data['password_err']) && empty($data['branch_err'])) {
                
                if (!empty($data['password'])) {
                    $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
                }

                if ($this->userModel->updateUser($data)) {
                    Session::flash('success', 'User updated successfully');
                    header('location: ' . URL_ROOT . '/users');
                    exit;
                } else {
                    die('Something went wrong');
                }
            } else {
                $this->view('layouts/main', ['title' => 'Edit User', 'content' => $this->renderView('users/edit', $data)]);
            }

        } else {
            $data = [
                'id' => $id,
                'user' => $user,
                'companies' => $companies,
                'all_branches' => $branches,
                'branch_id' => $user->branch_id,
                'username' => $user->username,
                'password' => '',
                'full_name' => $user->full_name,
                'role' => $user->role,
                'username_err' => '',
                'password_err' => '',
                'full_name_err' => '',
                'branch_err' => ''
            ];

            $this->view('layouts/main', ['title' => 'Edit User', 'content' => $this->renderView('users/edit', $data)]);
        }
    }

    // Helper to render view
    private function renderView($view, $data = []) {
        ob_start();
        extract($data);
        require_once __DIR__ . '/../views/' . $view . '.php';
        return ob_get_clean();
    }
    // Get branches by company ID (AJAX)
    public function getBranches($company_id) {
        $branchModel = $this->model('Branch');
        $branches = $branchModel->getBranchesByCompany($company_id);
        echo json_encode($branches);
    }
    // Deactivated Users Repository
    public function deactivated() {
        // Only super admins can access
        if (Session::get('role') != 'super_admin') {
            header('location: ' . URL_ROOT . '/users');
            exit;
        }

        // Get all users including inactive
        $all_users = $this->userModel->getAllUsers(null, true);
        
        // Filter: Show ONLY Deactivated users (inactive AND have logged in before)
        $users = array_filter($all_users, function($user) {
            return ($user->is_active == 0 && !empty($user->last_login));
        });

        $data = [
            'title' => 'Deactivated Users',
            'users' => $users
        ];

        ob_start();
        require_once '../app/views/users/deactivated.php';
        $content = ob_get_clean();
        
        $data['content'] = $content;
        $this->view('layouts/main', $data);
    }
}
