<?php
session_start();

// Database configuration - Simple file-based storage
$data_file = 'water_data.json';

// Initialize data file if it doesn't exist
if (!file_exists($data_file)) {
    $initial_data = [
        'users' => [
            'admin' => [
                'password' => password_hash('admin123', PASSWORD_BCRYPT),
                'name' => 'Water Manager',
                'account_no' => 'WM-001',
                'email' => 'admin@waterproject.com'
            ]
        ],
        'clients' => [
            'C001' => [
                'code' => 'C001',
                'name' => 'Amani Water Services',
                'contact' => '+255 712 345 678',
                'meter_code' => 'MTR-1001',
                'first_reading' => 1200,
                'date_created' => '2024-01-15',
                'status' => 'Active',
                'billing_history' => [
                    ['reading_date' => '2024-01-05', 'due_date' => '2024-01-20', 'current_reading' => 1250, 'previous_reading' => 1200, 'consumption' => 50, 'rate' => 750, 'amount' => 37500, 'status' => 'paid'],
                    ['reading_date' => '2024-02-05', 'due_date' => '2024-02-20', 'current_reading' => 1300, 'previous_reading' => 1250, 'consumption' => 50, 'rate' => 750, 'amount' => 37500, 'status' => 'paid'],
                    ['reading_date' => '2024-03-05', 'due_date' => '2024-03-20', 'current_reading' => 1360, 'previous_reading' => 1300, 'consumption' => 60, 'rate' => 750, 'amount' => 45000, 'status' => 'pending']
                ]
            ],
            'C002' => [
                'code' => 'C002',
                'name' => 'Bahari Apartments',
                'contact' => '+255 754 987 321',
                'meter_code' => 'MTR-1002',
                'first_reading' => 980,
                'date_created' => '2024-02-10',
                'status' => 'Active',
                'billing_history' => [
                    ['reading_date' => '2024-02-12', 'due_date' => '2024-02-28', 'current_reading' => 1030, 'previous_reading' => 980, 'consumption' => 50, 'rate' => 800, 'amount' => 40000, 'status' => 'paid'],
                    ['reading_date' => '2024-03-12', 'due_date' => '2024-03-28', 'current_reading' => 1090, 'previous_reading' => 1030, 'consumption' => 60, 'rate' => 800, 'amount' => 48000, 'status' => 'pending']
                ]
            ],
            'C003' => [
                'code' => 'C003',
                'name' => 'Kijiji Primary School',
                'contact' => '+255 767 543 210',
                'meter_code' => 'MTR-1003',
                'first_reading' => 640,
                'date_created' => '2024-03-01',
                'status' => 'Inactive',
                'billing_history' => [
                    ['reading_date' => '2024-03-02', 'due_date' => '2024-03-20', 'current_reading' => 700, 'previous_reading' => 640, 'consumption' => 60, 'rate' => 700, 'amount' => 42000, 'status' => 'pending']
                ]
            ]
        ],
        'settings' => [
            'company_name' => 'Water Billing Dashboard',
            'currency' => 'TZS',
            'report_period' => 'Monthly',
            'reminders' => 'Enabled'
        ]
    ];
    file_put_contents($data_file, json_encode($initial_data, JSON_PRETTY_PRINT));
}

// Load data
$data = json_decode(file_get_contents($data_file), true);

// Ensure required data structures exist for the new profile flow
if (!isset($data['clients']) || !is_array($data['clients'])) {
    $data['clients'] = [];
}
if (!isset($data['settings']) || !is_array($data['settings'])) {
    $data['settings'] = [
        'company_name' => 'Water Billing Dashboard',
        'currency' => 'TZS',
        'report_period' => 'Monthly',
        'reminders' => 'Enabled'
    ];
}
if (!isset($data['users']) || !is_array($data['users'])) {
    $data['users'] = [];
}
foreach ($data['users'] as $username => $user) {
    if (!isset($data['users'][$username]['contact'])) {
        $data['users'][$username]['contact'] = 'Not provided';
    }
    if (!isset($data['users'][$username]['address'])) {
        $data['users'][$username]['address'] = 'Not provided';
    }
    if (!isset($data['users'][$username]['residence'])) {
        $data['users'][$username]['residence'] = 'Not provided';
    }
    if (!isset($data['users'][$username]['meter_code'])) {
        $data['users'][$username]['meter_code'] = 'N/A';
    }
    if (!isset($data['users'][$username]['pipe_number'])) {
        $data['users'][$username]['pipe_number'] = 'N/A';
    }
    if (!isset($data['users'][$username]['billing_history']) || !is_array($data['users'][$username]['billing_history'])) {
        $data['users'][$username]['billing_history'] = [
            ['month' => '2024-04', 'reading_date' => '2024-04-05', 'amount' => 28000, 'status' => 'paid'],
            ['month' => '2024-05', 'reading_date' => '2024-05-05', 'amount' => 32000, 'status' => 'pending']
        ];
    }
}

// Helper functions
function save_data($data) {
    global $data_file;
    file_put_contents($data_file, json_encode($data, JSON_PRETTY_PRINT));
}

function format_currency($value) {
    return number_format($value, 0, '.', ',');
}

// Handle logout
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit();
}

// Handle login
$login_error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['login'])) {
    $login_input = trim($_POST['username']);
    $password = trim($_POST['password']);
    $username = null;

    if ($login_input !== '') {
        if (isset($data['users'][$login_input])) {
            $username = $login_input;
        } else {
            foreach ($data['users'] as $user_key => $user_data) {
                if (strtolower($user_key) === strtolower($login_input)) {
                    $username = $user_key;
                    break;
                }
                if (isset($user_data['email']) && strtolower($user_data['email']) === strtolower($login_input)) {
                    $username = $user_key;
                    break;
                }
            }
        }
    }

    if ($username && password_verify($password, $data['users'][$username]['password'])) {
        $_SESSION['username'] = $username;
        $_SESSION['user_data'] = $data['users'][$username];
        header('Location: ' . $_SERVER['PHP_SELF'] . '?page=profile&login_success=1');
        exit();
    } else {
        $login_error = 'Invalid username or password';
    }
}

// Handle payment
$payment_message = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['pay_bill']) && isset($_SESSION['username'])) {
    $bill_index = (int)$_POST['bill_index'];
    $username = $_SESSION['username'];
    if (isset($data['users'][$username]['billing_history'][$bill_index])) {
        $data['users'][$username]['billing_history'][$bill_index]['status'] = 'paid';
        $data['users'][$username]['billing_history'][$bill_index]['date_paid'] = date('Y-m-d');
        save_data($data);
        $_SESSION['user_data'] = $data['users'][$username];
        $current_user = $data['users'][$username];
        $payment_message = '<div class="success-message">✓ Bill paid successfully!</div>';
    }
}

// Handle settings save
$settings_message = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save_settings'])) {
    $data['settings']['company_name'] = trim($_POST['company_name']);
    $data['settings']['currency'] = trim($_POST['currency']);
    $data['settings']['report_period'] = trim($_POST['report_period']);
    $data['settings']['reminders'] = trim($_POST['reminders']);
    save_data($data);
    $settings_message = '<div class="success-message">Settings saved successfully.</div>';
}

// Handle user details submission
$details_message = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save_details']) && isset($_SESSION['username'])) {
    $username = $_SESSION['username'];
    $new_name = trim($_POST['detail_name']);
    $new_contact = trim($_POST['detail_contact']);
    $new_address = trim($_POST['detail_address']);
    $new_residence = trim($_POST['detail_residence']);
    $new_meter_code = trim($_POST['detail_meter_code']);
    $new_pipe_number = trim($_POST['detail_pipe_number']);

    if ($new_name === '' || $new_contact === '' || $new_address === '' || $new_residence === '' || $new_meter_code === '' || $new_pipe_number === '') {
        $details_message = '<div class="error-message">Please fill in all required fields.</div>';
    } else {
        $data['users'][$username]['name'] = $new_name;
        $data['users'][$username]['contact'] = $new_contact;
        $data['users'][$username]['address'] = $new_address;
        $data['users'][$username]['residence'] = $new_residence;
        $data['users'][$username]['meter_code'] = $new_meter_code;
        $data['users'][$username]['pipe_number'] = $new_pipe_number;
        
        if (!isset($data['users'][$username]['account_no'])) {
            $data['users'][$username]['account_no'] = 'WM-' . str_pad(count($data['users']), 3, '0', STR_PAD_LEFT);
        }
        
        if (!isset($data['users'][$username]['billing_history'])) {
            $data['users'][$username]['billing_history'] = [
                ['month' => '2024-04', 'reading_date' => '2024-04-05', 'amount' => 28000, 'status' => 'paid'],
                ['month' => '2024-05', 'reading_date' => '2024-05-05', 'amount' => 32000, 'status' => 'pending'],
                ['month' => '2024-06', 'reading_date' => '2024-06-05', 'amount' => 31000, 'status' => 'pending']
            ];
        }
        
        save_data($data);
        $_SESSION['user_data'] = $data['users'][$username];
        header('Location: ' . $_SERVER['PHP_SELF'] . '?page=profile&details_saved=1');
        exit();
    }
}

// Determine page to display
$page = isset($_GET['page']) ? $_GET['page'] : 'login';
$has_details = false;
if (isset($_SESSION['username'])) {
    if (!in_array($page, ['login', 'details', 'profile'], true)) {
        $page = 'profile';
    }
    // Check if user has completed details
    $username = $_SESSION['username'];
    if (isset($data['users'][$username]['name']) && $data['users'][$username]['name'] !== 'Not provided' && 
        isset($data['users'][$username]['contact']) && $data['users'][$username]['contact'] !== 'Not provided' &&
        isset($data['users'][$username]['address']) && $data['users'][$username]['address'] !== 'Not provided') {
        $has_details = true;
    }
    // If user has details but is on login, redirect to profile
    if ($has_details && $page === 'login') {
        $page = 'profile';
    }
    // If user doesn't have details and not on details page, redirect to details
    if (!$has_details && $page !== 'details') {
        $page = 'details';
    }
} else {
    $page = 'login';
}
$action = isset($_GET['action']) ? $_GET['action'] : '';
$username = isset($_SESSION['username']) ? $_SESSION['username'] : null;
$current_user = $username && isset($data['users'][$username]) ? $data['users'][$username] : null;
$selected_bill_index = isset($_GET['bill']) ? (int)$_GET['bill'] : 0;
$selected_bill = $current_user && isset($current_user['billing_history'][$selected_bill_index]) ? $current_user['billing_history'][$selected_bill_index] : null;

$login_message = '';
if (isset($_GET['login_success']) && $_GET['login_success'] === '1') {
    $login_message = '<div class="success-message">Login successful! Welcome. Please complete your details.</div>';
}
if (isset($_GET['details_saved']) && $_GET['details_saved'] === '1') {
    $login_message = '<div class="success-message">Details saved successfully!</div>';
}
$selected_client_code = isset($_GET['client']) && isset($data['clients'][$_GET['client']]) ? $_GET['client'] : ($client_codes[0] ?? null);
$selected_client = $selected_client_code ? $data['clients'][$selected_client_code] : null;
$selected_bill_index = isset($_GET['bill']) ? (int)$_GET['bill'] : 0;
$selected_bill = $selected_client && isset($selected_client['billing_history'][$selected_bill_index]) ? $selected_client['billing_history'][$selected_bill_index] : null;

$total_clients = count($data['clients']);
$total_active_clients = count(array_filter($data['clients'], function($client) {
    return $client['status'] === 'Active';
}));
$total_pending_amount = 0;
$total_paid_amount = 0;
$total_consumption = 0;
foreach ($data['clients'] as $client) {
    foreach ($client['billing_history'] as $bill) {
        $total_consumption += $bill['consumption'];
        if ($bill['status'] === 'pending') {
            $total_pending_amount += $bill['amount'];
        } else {
            $total_paid_amount += $bill['amount'];
        }
    }
}

$selected_client_summary = null;
if ($selected_client) {
    $pending = 0;
    $paid = 0;
    $consumption = 0;
    foreach ($selected_client['billing_history'] as $bill) {
        $consumption += $bill['consumption'];
        if ($bill['status'] === 'pending') {
            $pending += $bill['amount'];
        } else {
            $paid += $bill['amount'];
        }
    }
    $selected_client_summary = [
        'bills_count' => count($selected_client['billing_history']),
        'total_pending' => $pending,
        'total_paid' => $paid,
        'total_consumption' => $consumption
    ];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Water Bill Payment System</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #e8f2ff;
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.12);
            background: #ffffff;
        }

        .header {
            padding: 30px 40px;
            background: linear-gradient(135deg, #2f80ed 0%, #6fcf97 100%);
            color: white;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
        }

        .header-left {
            max-width: 720px;
        }

        .header h1 {
            font-size: 34px;
            margin-bottom: 10px;
        }

        .header p {
            font-size: 16px;
            opacity: 0.94;
            line-height: 1.5;
        }

        .water-icon {
            width: 90px;
            height: 90px;
            background: rgba(255, 255, 255, 0.18);
            border-radius: 50%;
            display: grid;
            place-items: center;
            font-size: 42px;
            box-shadow: inset 0 0 0 1px rgba(255, 255, 255, 0.25);
        }

        .dashboard-grid {
            display: grid;
            grid-template-columns: 280px 1fr;
            gap: 24px;
            padding: 30px 40px 40px;
        }

        .login-page {
            min-height: calc(100vh - 40px);
            display: grid;
            place-items: center;
            padding: 40px;
        }

        .login-form {
            width: 100%;
            max-width: 420px;
            padding: 32px;
            border-radius: 22px;
            background: #ffffff;
            box-shadow: 0 24px 60px rgba(34, 63, 125, 0.12);
        }

        .login-btn {
            width: 100%;
            margin-top: 12px;
            padding: 14px 18px;
            border: none;
            border-radius: 14px;
            background: #2f80ed;
            color: white;
            font-weight: 700;
            cursor: pointer;
        }

        .login-btn:hover {
            background: #1d62d0;
        }

        .dashboard-grid {
            display: grid;
            grid-template-columns: 280px 1fr;
            gap: 24px;
            padding: 30px 40px 40px;
        }

        .sidebar {
            background: linear-gradient(180deg, #1765d3 0%, #0f386d 100%);
            color: white;
            border-radius: 20px;
            padding: 25px;
            display: flex;
            flex-direction: column;
            gap: 24px;
            min-height: 720px;
        }

        .brand-block {
            display: grid;
            gap: 18px;
        }

        .brand-title {
            font-size: 22px;
            font-weight: 700;
        }

        .brand-subtitle {
            font-size: 14px;
            opacity: 0.88;
            line-height: 1.6;
        }

        .nav-links {
            display: grid;
            gap: 12px;
        }

        .nav-link {
            display: block;
            padding: 14px 16px;
            border-radius: 14px;
            color: #d7e8ff;
            text-decoration: none;
            font-weight: 600;
            transition: background 0.25s, color 0.25s;
        }

        .nav-link.active,
        .nav-link:hover {
            background: rgba(255, 255, 255, 0.16);
            color: white;
        }

        .sidebar-note {
            margin-top: auto;
            font-size: 13px;
            line-height: 1.7;
            opacity: 0.88;
        }

        .main-panel {
            display: flex;
            flex-direction: column;
            gap: 24px;
        }

        .panel-card {
            background: #ffffff;
            border: 1px solid #e7efff;
            border-radius: 18px;
            padding: 24px;
            box-shadow: 0 12px 28px rgba(41, 101, 255, 0.04);
        }

        .section-title {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 22px;
            gap: 12px;
        }

        .section-title h2 {
            font-size: 22px;
            color: #1f3171;
        }

        .section-description {
            color: #576a93;
            font-size: 14px;
            line-height: 1.6;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 18px;
            margin-bottom: 24px;
        }

        .stat-card {
            background: linear-gradient(135deg, #f0f7ff 0%, #eef6ff 100%);
            border-radius: 16px;
            padding: 22px;
            border: 1px solid #d7e7ff;
        }

        .stat-card h3 {
            font-size: 12px;
            text-transform: uppercase;
            color: #6a80b8;
            letter-spacing: 0.04em;
            margin-bottom: 10px;
        }

        .stat-card .stat-value {
            font-size: 28px;
            font-weight: 700;
            color: #1f316f;
        }

        .stat-card .stat-label {
            color: #556085;
            font-size: 13px;
            margin-top: 8px;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            overflow: hidden;
            border-radius: 16px;
        }

        .data-table th,
        .data-table td {
            padding: 16px 18px;
            text-align: left;
            border-bottom: 1px solid #edf2fd;
            font-size: 14px;
            color: #34426f;
        }

        .data-table thead {
            background: #f2f6ff;
        }

        .data-table th {
            font-weight: 700;
            color: #1f316f;
            font-size: 13px;
            letter-spacing: 0.02em;
        }

        .data-table tbody tr:hover {
            background: #f8fbff;
        }

        .client-layout {
            display: grid;
            grid-template-columns: 360px 1fr;
            gap: 24px;
        }

        .client-details,
        .client-list {
            background: #ffffff;
            border: 1px solid #e7efff;
            border-radius: 18px;
            padding: 20px;
        }

        .client-details h3,
        .client-list h3 {
            margin-bottom: 16px;
            color: #1f316f;
        }

        .client-details table {
            width: 100%;
            border-collapse: collapse;
        }

        .client-details th,
        .client-details td {
            text-align: left;
            padding: 12px;
            border-bottom: 1px solid #edf2fd;
            color: #34426f;
        }

        .client-details th {
            font-weight: 700;
            color: #1f316f;
            font-size: 13px;
        }

        .client-list .data-table th,
        .client-list .data-table td {
            padding: 12px 14px;
        }

        .client-list .button-small {
            width: 100%;
            text-align: center;
        }

        .data-table tbody tr.selected-row {
            background: #e8f5ff;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 6px 12px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
            color: #1f316f;
            background: #eff6ff;
        }

        .badge.active {
            background: #d8f2d9;
            color: #197a30;
        }

        .badge.inactive {
            background: #f9e8e8;
            color: #9d1f1f;
        }

        .button-small {
            background: #2f80ed;
            color: white;
            border: none;
            padding: 10px 14px;
            border-radius: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: background 0.25s;
        }

        .button-small:hover {
            background: #175ec8;
        }

        .detail-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 18px;
            margin-top: 20px;
        }

        .detail-card {
            background: #f7faff;
            border-radius: 16px;
            padding: 20px;
            border: 1px solid #dfe8ff;
        }

        .detail-card h3 {
            font-size: 14px;
            color: #3852a3;
            margin-bottom: 10px;
        }

        .detail-card p {
            color: #556085;
            font-size: 14px;
            line-height: 1.7;
        }

        .form-grid {
            display: grid;
            gap: 18px;
            margin-top: 20px;
        }

        .input-group {
            display: grid;
            gap: 8px;
        }

        .input-group label {
            color: #334165;
            font-size: 13px;
            font-weight: 700;
        }

        .input-group input,
        .input-group select {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #d3d9ee;
            border-radius: 12px;
            font-size: 14px;
            color: #1f2d45;
            background: #fff;
        }

        .save-button {
            width: fit-content;
            margin-top: 10px;
            background: #2f80ed;
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 14px;
            cursor: pointer;
            font-weight: 700;
        }

        .save-button:hover {
            background: #1d62d0;
        }

        .report-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 12px;
        }

        .report-table th,
        .report-table td {
            padding: 14px 16px;
            border-bottom: 1px solid #edf2fd;
            font-size: 14px;
            color: #34426f;
        }

        .report-table thead {
            background: #f2f6ff;
        }

        .report-summary {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 18px;
            margin-bottom: 20px;
        }

        .report-summary .stat-card {
            background: #ffffff;
            border: 1px solid #e7efff;
            box-shadow: none;
        }

        .subbutton-row {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 22px;
        }

        .subbutton {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 12px 20px;
            font-size: 14px;
            border-radius: 14px;
            border: 1px solid transparent;
            text-decoration: none;
            color: #1f316f;
            background: #f2f6ff;
            font-weight: 700;
            transition: all 0.2s ease;
        }

        .subbutton:hover {
            background: #dbe8ff;
        }

        .subbutton.active {
            background: #2f80ed;
            color: white;
            border-color: #1f62d8;
        }

        .form-group {
            margin-bottom: 28px;
        }

        .form-group label {
            display: block;
            margin-bottom: 10px;
            color: #334165;
            font-size: 14px;
            font-weight: 700;
        }

        .form-group input {
            width: 100%;
            padding: 14px 16px;
            border: 1px solid #d3d9ee;
            border-radius: 14px;
            font-size: 15px;
            color: #1f2d45;
            background: #fff;
        }

        .left-panel {
            display: grid;
            gap: 24px;
        }

        .billing-list {
            background: #ffffff;
            border: 1px solid #e7efff;
            border-radius: 18px;
            padding: 20px;
        }

        .right-panel {
            background: #ffffff;
            border: 1px solid #e7efff;
            border-radius: 18px;
            padding: 20px;
        }

        .client-layout {
            display: grid;
            grid-template-columns: 1.4fr 1fr;
            gap: 24px;
        }

        .client-details,
        .client-list,
        .billing-list,
        .right-panel {
            background: #ffffff;
            border: 1px solid #e7efff;
            border-radius: 18px;
            padding: 20px;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 18px;
            gap: 16px;
        }

        .section-header h3 {
            margin: 0;
            color: #1f316f;
        }

        .register-button {
            background: #2f80ed;
            color: white;
            border: none;
            padding: 14px 22px;
            border-radius: 14px;
            cursor: pointer;
            font-weight: 700;
            margin-top: 12px;
        }

        .register-button:hover {
            background: #1d62d0;
        }

        @media (max-width: 1100px) {
            .dashboard-grid {
                grid-template-columns: 1fr;
            }

            .sidebar {
                min-height: auto;
            }
        }

        @media (max-width: 768px) {
            .header {
                flex-direction: column;
                align-items: flex-start;
                padding: 24px;
            }

            .header h1 {
                font-size: 28px;
            }

            .dashboard-grid {
                padding: 24px;
            }

            .data-table th,
            .data-table td,
            .report-table th,
            .report-table td {
                padding: 12px;
                font-size: 13px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="header-left">
                <h1>Water Bill Payment System</h1>
                <p>Register, log in, and view your meter, bills, and unpaid debts in one place.</p>
            </div>
        </div>

        <?php if ($page === 'login'): ?>
            <div class="content login-page">
                <div class="login-form">
                    <h2 style="text-align: center; margin-bottom: 30px; color: #333;">Login</h2>

                    <?php if (!empty($login_message)): ?>
                        <?php echo $login_message; ?>
                    <?php endif; ?>
                    <?php if (!empty($login_error)): ?>
                        <div class="error-message"><?php echo $login_error; ?></div>
                    <?php endif; ?>

                    <form method="POST" action="">
                        <div class="form-group">
                            <label for="username">Username</label>
                            <input type="text" id="username" name="username" required placeholder="Enter your username">
                        </div>

                        <div class="form-group">
                            <label for="password">Password</label>
                            <input type="password" id="password" name="password" required placeholder="Enter your password">
                        </div>

                        <button type="submit" name="login" class="login-btn">Login</button>
                    </form>

                    <div class="demo-credentials" style="margin-top: 18px;" id="login-hint">
                        Hint: Default password is your username
                    </div>
                </div>
            </div>
        <?php elseif ($page === 'details'): ?>
            <div class="content login-page">
                <div class="login-form">
                    <h2 style="text-align: center; margin-bottom: 24px; color: #333;">Complete Your Details</h2>

                    <?php if (!empty($details_message)): ?>
                        <?php echo $details_message; ?>
                    <?php endif; ?>
                    <?php if (!empty($login_message)): ?>
                        <?php echo $login_message; ?>
                    <?php endif; ?>

                    <form method="POST" action="">
                        <div class="form-group">
                            <label for="detail_name">Full Name</label>
                            <input type="text" id="detail_name" name="detail_name" required placeholder="Your full name" value="<?php echo isset($_POST['detail_name']) ? htmlspecialchars($_POST['detail_name']) : ''; ?>">
                        </div>
                        <div class="form-group">
                            <label for="detail_contact">Phone Number</label>
                            <input type="text" id="detail_contact" name="detail_contact" required placeholder="Your phone number" value="<?php echo isset($_POST['detail_contact']) ? htmlspecialchars($_POST['detail_contact']) : ''; ?>">
                        </div>
                        <div class="form-group">
                            <label for="detail_address">Address</label>
                            <input type="text" id="detail_address" name="detail_address" required placeholder="Your address" value="<?php echo isset($_POST['detail_address']) ? htmlspecialchars($_POST['detail_address']) : ''; ?>">
                        </div>
                        <div class="form-group">
                            <label for="detail_residence">Residence / Area</label>
                            <input type="text" id="detail_residence" name="detail_residence" required placeholder="Where you live" value="<?php echo isset($_POST['detail_residence']) ? htmlspecialchars($_POST['detail_residence']) : ''; ?>">
                        </div>
                        <div class="form-group">
                            <label for="detail_meter_code">Meter Number</label>
                            <input type="text" id="detail_meter_code" name="detail_meter_code" required placeholder="Your meter number" value="<?php echo isset($_POST['detail_meter_code']) ? htmlspecialchars($_POST['detail_meter_code']) : ''; ?>">
                        </div>
                        <div class="form-group">
                            <label for="detail_pipe_number">Pipe Number</label>
                            <input type="text" id="detail_pipe_number" name="detail_pipe_number" required placeholder="Your pipe number" value="<?php echo isset($_POST['detail_pipe_number']) ? htmlspecialchars($_POST['detail_pipe_number']) : ''; ?>">
                        </div>
                        <button type="submit" name="save_details" class="register-button">Save Details</button>
                    </form>

                    <div class="demo-credentials" style="margin-top: 18px;">
                        <a href="?logout=1" style="font-weight:700;color:#2f80ed;">Logout</a>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="content profile-page">
                <div class="login-form" style="max-width: 900px; width: 100%;">
                    <?php if (!empty($payment_message)): ?>
                        <?php echo $payment_message; ?>
                    <?php endif; ?>
                    <?php if (!empty($login_message)): ?>
                        <?php echo $login_message; ?>
                    <?php endif; ?>

                    <div class="section-title" style="margin-bottom: 20px; text-align: center;">
                        <h2>Welcome, <?php echo htmlspecialchars($current_user['name'] ?? 'User'); ?></h2>
                        <p class="section-description">Your profile shows your name, phone, address, meter number, and bills.</p>
                    </div>

                    <?php if ($current_user): ?>
                        <div class="panel-card" style="margin-bottom: 24px;">
                            <table class="data-table">
                                <tbody>
                                    <tr><th>Username</th><td><?php echo htmlspecialchars($username); ?></td></tr>
                                    <tr><th>Full Name</th><td><?php echo htmlspecialchars($current_user['name']); ?></td></tr>
                                    <tr><th>Phone</th><td><?php echo htmlspecialchars($current_user['contact']); ?></td></tr>
                                    <tr><th>Address</th><td><?php echo htmlspecialchars($current_user['address']); ?></td></tr>
                                    <tr><th>Residence</th><td><?php echo htmlspecialchars($current_user['residence']); ?></td></tr>
                                    <tr><th>Meter Number</th><td><?php echo htmlspecialchars($current_user['meter_code']); ?></td></tr>
                                    <tr><th>Pipe Number</th><td><?php echo htmlspecialchars($current_user['pipe_number']); ?></td></tr>
                                    <tr><th>Account No</th><td><?php echo htmlspecialchars($current_user['account_no']); ?></td></tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="button-row" style="display:flex; gap: 12px; flex-wrap: wrap; margin-bottom: 20px; justify-content: center;">
                            <a href="?page=profile&action=paid" class="button-small">View Paid Bills by Month</a>
                            <a href="?page=profile&action=due" class="button-small">View Unpaid Debts by Month</a>
                            <a href="?page=profile" class="button-small">Overview</a>
                            <a href="?logout=1" class="button-small" style="background:#e73c3c;border-color:#ca2f2f;">Logout</a>
                        </div>

                        <?php if ($action === 'paid'): ?>
                            <div class="panel-card">
                                <h3>Paid Bills by Month</h3>
                                <table class="data-table">
                                    <thead>
                                        <tr>
                                            <th>Month</th>
                                            <th>Reading Date</th>
                                            <th>Amount</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($current_user['billing_history'] as $bill): ?>
                                            <?php if ($bill['status'] === 'paid'): ?>
                                                <tr>
                                                    <td><?php echo htmlspecialchars($bill['month']); ?></td>
                                                    <td><?php echo htmlspecialchars($bill['reading_date']); ?></td>
                                                    <td>TZS <?php echo format_currency($bill['amount']); ?></td>
                                                    <td><span class="badge active">Paid</span></td>
                                                </tr>
                                            <?php endif; ?>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php elseif ($action === 'due'): ?>
                            <div class="panel-card">
                                <h3>Unpaid Debts by Month</h3>
                                <table class="data-table">
                                    <thead>
                                        <tr>
                                            <th>Month</th>
                                            <th>Reading Date</th>
                                            <th>Amount</th>
                                            <th>Status</th>
                                            <th></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($current_user['billing_history'] as $index => $bill): ?>
                                            <?php if ($bill['status'] === 'pending'): ?>
                                                <tr>
                                                    <td><?php echo htmlspecialchars($bill['month']); ?></td>
                                                    <td><?php echo htmlspecialchars($bill['reading_date']); ?></td>
                                                    <td>TZS <?php echo format_currency($bill['amount']); ?></td>
                                                    <td><span class="badge inactive">Pending</span></td>
                                                    <td>
                                                        <form method="POST" action="?page=profile&action=due" style="margin:0; display:inline;">
                                                            <input type="hidden" name="bill_index" value="<?php echo $index; ?>">
                                                            <button type="submit" name="pay_bill" class="button-small" style="background:#2f80ed; border-color:#2563eb;">Pay Now</button>
                                                        </form>
                                                    </td>
                                                </tr>
                                            <?php endif; ?>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <div class="panel-card">
                                <h3>Profile Overview</h3>
                                <p>Tap the buttons above to see bills you have already paid or debts you still need to pay by month.</p>
                            </div>
                        <?php endif; ?>
                    <?php else: ?>
                        <div class="panel-card">
                            <p class="section-description">No profile was found. Please log in again.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>