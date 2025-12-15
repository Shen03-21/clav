<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports - Document Tracking System</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-blue: #2563eb;
            --light-blue: #3b82f6;
            --dark-blue: #1e40af;
            --sidebar-width: 250px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
        }

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: var(--sidebar-width);
            background: linear-gradient(180deg, var(--primary-blue) 0%, var(--dark-blue) 100%);
            color: white;
            padding: 20px 0;
            z-index: 1000;
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
        }

        .sidebar-header {
            padding: 0 20px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.2);
            margin-bottom: 20px;
        }

        .sidebar-header h4 {
            font-size: 18px;
            font-weight: 600;
            margin: 0;
        }

        .sidebar-menu {
            list-style: none;
            padding: 0;
        }

        .sidebar-menu li {
            margin-bottom: 5px;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            padding: 12px 20px;
            color: white;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .sidebar-menu a:hover {
            background-color: rgba(255,255,255,0.1);
            padding-left: 25px;
        }

        .sidebar-menu a.active {
            background-color: rgba(255,255,255,0.2);
            border-left: 4px solid white;
        }

        .sidebar-menu a i {
            margin-right: 12px;
            width: 20px;
            text-align: center;
        }

        .logout-btn {
            position: absolute;
            bottom: 20px;
            left: 0;
            right: 0;
            padding: 0 20px;
        }

        .logout-btn a {
            display: flex;
            align-items: center;
            padding: 12px 20px;
            color: white;
            text-decoration: none;
            background-color: rgba(220, 38, 38, 0.8);
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .logout-btn a:hover {
            background-color: rgba(220, 38, 38, 1);
            transform: translateY(-2px);
        }

        .logout-btn a i {
            margin-right: 12px;
        }

        .main-content {
            margin-left: var(--sidebar-width);
            padding: 0;
        }

        .top-navbar {
            background-color: white;
            padding: 15px 30px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }

        .top-navbar h2 {
            color: var(--primary-blue);
            margin: 0;
            font-size: 24px;
            font-weight: 600;
        }

        .content-area {
            padding: 30px;
        }

        .stats-card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            margin-bottom: 20px;
            transition: transform 0.3s ease;
        }

        .stats-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }

        .stats-card h5 {
            color: #6c757d;
            font-size: 14px;
            margin-bottom: 10px;
            text-transform: uppercase;
        }

        .stats-card h3 {
            color: var(--primary-blue);
            font-size: 32px;
            font-weight: bold;
            margin: 0;
        }

        .stats-card i {
            font-size: 40px;
            color: var(--light-blue);
            opacity: 0.3;
        }

        .report-section {
            background: white;
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }

        .report-section h4 {
            color: var(--primary-blue);
            margin-bottom: 20px;
            font-weight: 600;
        }

        .table {
            margin-bottom: 0;
        }

        .table thead th {
            background-color: var(--primary-blue);
            color: white;
            border: none;
            font-weight: 500;
        }

        .table tbody tr:hover {
            background-color: #f0f7ff;
        }

        .badge-status {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
        }

        .badge-pending {
            background-color: #fef3c7;
            color: #92400e;
        }

        .badge-approved {
            background-color: #d1fae5;
            color: #065f46;
        }

        .badge-rejected {
            background-color: #fee2e2;
            color: #991b1b;
        }

        .filter-bar {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .btn-primary {
            background-color: var(--primary-blue);
            border-color: var(--primary-blue);
        }

        .btn-primary:hover {
            background-color: var(--dark-blue);
            border-color: var(--dark-blue);
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-header">
            <h4><i class="fas fa-file-alt"></i> Admin Panel</h4>
        </div>
        <ul class="sidebar-menu">
            <li>
                <a href="{{ route('admin.dashboard') }}"><i class="fas fa-home"></i> Dashboard</a>
            </li>
            <li>
                <a href="{{ route('admin.reports') }}" class="active"><i class="fas fa-chart-bar"></i> Reports</a>
            </li>
            <li>
                <a href="{{ route('admin.logout') }}"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </li>
        </ul>
        <div class="logout-btn">
            <!-- Logout button moved to sidebar above -->
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Navbar -->
        <div class="top-navbar">
            <h2><i class="fas fa-chart-bar"></i> Reports</h2>
        </div>

        <!-- Content Area -->
        <div class="content-area">
            <!-- Statistics Cards -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="stats-card">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h5>Total Documents</h5>
                                <h3>1,247</h3>
                            </div>
                            <i class="fas fa-file-alt"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stats-card">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h5>Pending</h5>
                                <h3>89</h3>
                            </div>
                            <i class="fas fa-clock"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stats-card">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h5>Approved</h5>
                                <h3>1,098</h3>
                            </div>
                            <i class="fas fa-check-circle"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stats-card">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h5>Rejected</h5>
                                <h3>60</h3>
                            </div>
                            <i class="fas fa-times-circle"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filter Bar -->
            <div class="filter-bar">
                <div class="row align-items-end">
                    <div class="col-md-3">
                        <label class="form-label">Date From</label>
                        <input type="date" class="form-control">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Date To</label>
                        <input type="date" class="form-control">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Status</label>
                        <select class="form-select">
                            <option>All Status</option>
                            <option>Pending</option>
                            <option>Approved</option>
                            <option>Rejected</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <button class="btn btn-primary w-100"><i class="fas fa-filter"></i> Filter</button>
                    </div>
                </div>
            </div>

            <!-- Recent Documents Report -->
            <div class="report-section">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4><i class="fas fa-file-invoice"></i> Recent Documents</h4>
                    <button class="btn btn-primary btn-sm"><i class="fas fa-download"></i> Export</button>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Document ID</th>
                                <th>Title</th>
                                <th>Department</th>
                                <th>Date Submitted</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>DOC-2024-001</td>
                                <td>Budget Proposal Q1</td>
                                <td>Finance</td>
                                <td>2024-12-10</td>
                                <td><span class="badge-status badge-approved">Approved</span></td>
                                <td><button class="btn btn-sm btn-primary">View</button></td>
                            </tr>
                            <tr>
                                <td>DOC-2024-002</td>
                                <td>Project Plan 2025</td>
                                <td>IT</td>
                                <td>2024-12-12</td>
                                <td><span class="badge-status badge-pending">Pending</span></td>
                                <td><button class="btn btn-sm btn-primary">View</button></td>
                            </tr>
                            <tr>
                                <td>DOC-2024-003</td>
                                <td>Employee Contract</td>
                                <td>HR</td>
                                <td>2024-12-11</td>
                                <td><span class="badge-status badge-approved">Approved</span></td>
                                <td><button class="btn btn-sm btn-primary">View</button></td>
                            </tr>
                            <tr>
                                <td>DOC-2024-004</td>
                                <td>Marketing Strategy</td>
                                <td>Marketing</td>
                                <td>2024-12-09</td>
                                <td><span class="badge-status badge-rejected">Rejected</span></td>
                                <td><button class="btn btn-sm btn-primary">View</button></td>
                            </tr>
                            <tr>
                                <td>DOC-2024-005</td>
                                <td>Equipment Purchase</td>
                                <td>Operations</td>
                                <td>2024-12-13</td>
                                <td><span class="badge-status badge-pending">Pending</span></td>
                                <td><button class="btn btn-sm btn-primary">View</button></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Department Summary -->
            <div class="report-section">
                <h4><i class="fas fa-building"></i> Department Summary</h4>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Department</th>
                                <th>Total Documents</th>
                                <th>Pending</th>
                                <th>Approved</th>
                                <th>Rejected</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Finance</td>
                                <td>324</td>
                                <td>23</td>
                                <td>285</td>
                                <td>16</td>
                            </tr>
                            <tr>
                                <td>IT</td>
                                <td>412</td>
                                <td>31</td>
                                <td>365</td>
                                <td>16</td>
                            </tr>
                            <tr>
                                <td>HR</td>
                                <td>289</td>
                                <td>19</td>
                                <td>256</td>
                                <td>14</td>
                            </tr>
                            <tr>
                                <td>Marketing</td>
                                <td>156</td>
                                <td>11</td>
                                <td>137</td>
                                <td>8</td>
                            </tr>
                            <tr>
                                <td>Operations</td>
                                <td>66</td>
                                <td>5</td>
                                <td>55</td>
                                <td>6</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
</body>
</html>
            </div>
        </div>
        <div class="logout-title">You have been logged out</div>
        <div class="logout-text">Thank you for using the Document Tracking System. See you again!</div>
        <a href="/" class="btn btn-primary">Login Again</a>
    </div>
</body>
</html>
