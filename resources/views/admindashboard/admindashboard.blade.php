<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Management - Document Tracking System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f8fafc;
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: 260px;
            background: linear-gradient(180deg, #1e40af 0%, #1e3a8a 100%);
            padding: 20px 0;
            z-index: 1000;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
            overflow-y: auto;
        }

        .sidebar-brand {
            color: white;
            font-weight: 700;
            font-size: 20px;
            padding: 0 25px 30px;
            display: flex;
            align-items: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .sidebar-brand i {
            font-size: 28px;
            margin-right: 12px;
        }

        .sidebar-menu {
            list-style: none;
            padding: 20px 0;
        }

        .sidebar-menu li {
            margin-bottom: 5px;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            padding: 14px 25px;
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            transition: all 0.3s ease;
            font-size: 15px;
        }

        .sidebar-menu a:hover,
        .sidebar-menu a.active {
            background: rgba(255, 255, 255, 0.15);
            color: white;
            border-left: 4px solid white;
            padding-left: 21px;
        }

        .sidebar-menu a i {
            font-size: 20px;
            margin-right: 12px;
            width: 25px;
        }

        /* Main Content */
        .main-content {
            margin-left: 260px;
            padding: 0;
        }

        /* Top Navbar */
        .top-navbar {
            background: white;
            padding: 20px 30px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .page-title {
            font-size: 24px;
            font-weight: 700;
            color: #1e293b;
        }

        .admin-info {
            display: flex;
            align-items: center;
        }

        .admin-avatar {
            width: 45px;
            height: 45px;
            background: linear-gradient(135deg, #2563eb, #1e40af);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            margin-right: 12px;
            font-size: 16px;
        }

        .admin-details {
            margin-right: 20px;
        }

        .admin-name {
            font-weight: 600;
            font-size: 15px;
            color: #1e293b;
        }

        .admin-role {
            font-size: 12px;
            color: #64748b;
        }

        .admin-role i {
            color: #2563eb;
        }

        /* Content Area */
        .content-area {
            padding: 30px;
        }

        /* Tab Navigation */
        .tab-navigation {
            display: flex;
            gap: 10px;
            margin-bottom: 30px;
            border-bottom: 2px solid #e2e8f0;
            padding-bottom: 0;
        }

        .tab-btn {
            padding: 12px 24px;
            background: transparent;
            border: none;
            color: #64748b;
            font-weight: 600;
            font-size: 15px;
            cursor: pointer;
            transition: all 0.3s ease;
            border-bottom: 3px solid transparent;
            margin-bottom: -2px;
        }

        .tab-btn:hover {
            color: #2563eb;
        }

        .tab-btn.active {
            color: #2563eb;
            border-bottom-color: #2563eb;
        }

        .tab-content {
            display: none;
        }

        .tab-content.active {
            display: block;
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Card Styles */
        .management-card {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            margin-bottom: 25px;
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid #f1f5f9;
        }

        .card-title {
            font-size: 18px;
            font-weight: 700;
            color: #1e293b;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .btn-primary-custom {
            background: linear-gradient(135deg, #2563eb, #1e40af);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .btn-primary-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(37, 99, 235, 0.4);
        }

        /* Table Styles */
        .custom-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
        }

        .custom-table thead {
            background: #f8fafc;
        }

        .custom-table th {
            padding: 15px;
            text-align: left;
            font-weight: 600;
            color: #475569;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 2px solid #e2e8f0;
        }

        .custom-table td {
            padding: 15px;
            color: #1e293b;
            font-size: 14px;
            border-bottom: 1px solid #e2e8f0;
        }

        .custom-table tbody tr:hover {
            background: #f8fafc;
        }

        /* Permission Badges */
        .permission-badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: 600;
            margin: 2px;
        }

        .permission-read {
            background: #dbeafe;
            color: #1e40af;
        }

        .permission-write {
            background: #d1fae5;
            color: #065f46;
        }

        .permission-delete {
            background: #fecaca;
            color: #991b1b;
        }

        .permission-admin {
            background: #e9d5ff;
            color: #6b21a8;
        }

        /* Role Badges */
        .role-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
        }

        .role-admin {
            background: #dbeafe;
            color: #1e40af;
        }

        .role-dept-head {
            background: #e0e7ff;
            color: #4338ca;
        }

        .role-user {
            background: #f3f4f6;
            color: #374151;
        }

        /* Action Buttons */
        .action-btn {
            padding: 6px 12px;
            border: none;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            margin-right: 5px;
            transition: all 0.3s ease;
        }

        .btn-edit {
            background: #dbeafe;
            color: #2563eb;
        }

        .btn-edit:hover {
            background: #2563eb;
            color: white;
        }

        .btn-delete {
            background: #fee2e2;
            color: #dc2626;
        }

        .btn-delete:hover {
            background: #dc2626;
            color: white;
        }

        /* Form Styles */
        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            font-weight: 600;
            color: #334155;
            margin-bottom: 8px;
            font-size: 14px;
        }

        .form-control, .form-select {
            width: 100%;
            padding: 10px 15px;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            font-size: 14px;
            transition: all 0.3s ease;
        }

        .form-control:focus, .form-select:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
        }

        .checkbox-group {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
        }

        .checkbox-item {
            display: flex;
            align-items: center;
            padding: 10px 15px;
            background: #f8fafc;
            border-radius: 8px;
            cursor: pointer;
        }

        .checkbox-item input[type="checkbox"] {
            margin-right: 8px;
            width: 18px;
            height: 18px;
            cursor: pointer;
        }

        .checkbox-item label {
            margin: 0;
            cursor: pointer;
            font-size: 14px;
            color: #475569;
        }

        /* Tag Item */
        .tag-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 15px;
            background: #f8fafc;
            border-radius: 8px;
            margin-bottom: 10px;
        }

        .tag-color {
            width: 30px;
            height: 30px;
            border-radius: 6px;
            margin-right: 12px;
        }

        .tag-info {
            flex: 1;
            display: flex;
            align-items: center;
        }

        .tag-name {
            font-weight: 600;
            color: #1e293b;
        }

        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 2000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            animation: fadeIn 0.3s ease;
        }

        .modal.show {
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .modal-dialog {
            background: white;
            border-radius: 15px;
            width: 90%;
            max-width: 600px;
            max-height: 90vh;
            overflow-y: auto;
            animation: slideUp 0.3s ease;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .modal-header {
            background: linear-gradient(135deg, #2563eb, #1e40af);
            color: white;
            padding: 20px 25px;
            border-radius: 15px 15px 0 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .modal-title {
            font-size: 20px;
            font-weight: 700;
            margin: 0;
        }

        .modal-close {
            background: rgba(255, 255, 255, 0.2);
            border: none;
            color: white;
            font-size: 24px;
            cursor: pointer;
            width: 35px;
            height: 35px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }

        .modal-close:hover {
            background: rgba(255, 255, 255, 0.3);
        }

        .modal-body {
            padding: 25px;
        }

        .modal-footer {
            padding: 20px 25px;
            border-top: 1px solid #e2e8f0;
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }

        .btn-secondary {
            background: #e2e8f0;
            color: #475569;
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
        }

        .btn-secondary:hover {
            background: #cbd5e1;
        }

        /* Stats */
        .stats-mini {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
            margin-bottom: 25px;
        }

        .stat-mini {
            background: #f8fafc;
            padding: 15px;
            border-radius: 10px;
            border-left: 4px solid #2563eb;
        }

        .stat-mini-number {
            font-size: 24px;
            font-weight: 700;
            color: #1e293b;
        }

        .stat-mini-label {
            font-size: 12px;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-brand">
            <i class="bi bi-shield-check"></i>
            Admin Panel
        </div>
        <ul class="sidebar-menu">
            <li><a href="{{ route('admin.dashboard') }}" class="active"><i class="bi bi-grid"></i> Dashboard</a></li>
            <li><a href="{{ url('/admin/reports') }}"><i class="bi bi-bar-chart"></i> Reports</a></li>
            <li><a href="#" onclick="if(confirm('Are you sure you want to logout?')){ window.location.href='/'; } return false;"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Navbar -->
        <div class="top-navbar">
            <div class="page-title">
                <i class="bi bi-shield-check me-2"></i>System Management
            </div>
            <div class="admin-info">
                <div class="admin-avatar">AS</div>
                <div class="admin-details">
                    <div class="admin-name">Admin Smith</div>
                    <div class="admin-role"><i class="bi bi-shield-check"></i> System Administrator</div>
                </div>
            </div>
        </div>

        <!-- Content Area -->
        <div class="content-area">
            <!-- Tab Navigation -->
            <div class="tab-navigation">
                <button class="tab-btn active" onclick="switchTab('users')">
                    <i class="bi bi-people me-2"></i>User Management
                </button>
                <button class="tab-btn" onclick="switchTab('config')">
                    <i class="bi bi-gear me-2"></i>System Configuration
                </button>
                <button class="tab-btn" onclick="switchTab('documents')">
                    <i class="bi bi-file-earmark-text me-2"></i>Document Management
                </button>
            </div>

            <!-- User Management Tab -->
            <div id="users-tab" class="tab-content active">
                <div class="stats-mini">
                    <div class="stat-mini">
                        <div class="stat-mini-number">156</div>
                        <div class="stat-mini-label">Total Users</div>
                    </div>
                    <div class="stat-mini">
                        <div class="stat-mini-number">5</div>
                        <div class="stat-mini-label">Administrators</div>
                    </div>
                    <div class="stat-mini">
                        <div class="stat-mini-number">12</div>
                        <div class="stat-mini-label">Department Heads</div>
                    </div>
                    <div class="stat-mini">
                        <div class="stat-mini-number">139</div>
                        <div class="stat-mini-label">Regular Users</div>
                    </div>
                </div>

                <div class="management-card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="bi bi-people-fill"></i>
                            User Accounts
                        </h3>
                        <button class="btn-primary-custom" data-bs-toggle="modal" data-bs-target="#addUserModal">
                            <i class="bi bi-person-plus"></i> Add New User
                        </button>
                    </div>
                    
                    <table class="custom-table">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Permissions</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><i class="bi bi-person-circle me-2"></i>John Doe</td>
                                <td>john.doe@example.com</td>
                                <td><span class="role-badge role-user">User</span></td>
                                <td>
                                    <span class="permission-badge permission-read">Read</span>
                                    <span class="permission-badge permission-write">Write</span>
                                </td>
                                <td><span class="badge bg-success">Active</span></td>
                                <td>
                                    <button class="action-btn btn-edit" onclick="editUser('John Doe')">
                                        <i class="bi bi-pencil"></i> Edit
                                    </button>
                                    <button class="action-btn btn-delete" onclick="deleteUser('John Doe')">
                                        <i class="bi bi-trash"></i> Delete
                                    </button>
                                </td>
                            </tr>
                            <tr>
                                <td><i class="bi bi-person-circle me-2"></i>Sarah Williams</td>
                                <td>sarah.williams@example.com</td>
                                <td><span class="role-badge role-dept-head">Dept Head</span></td>
                                <td>
                                    <span class="permission-badge permission-read">Read</span>
                                    <span class="permission-badge permission-write">Write</span>
                                    <span class="permission-badge permission-delete">Delete</span>
                                </td>
                                <td><span class="badge bg-success">Active</span></td>
                                <td>
                                    <button class="action-btn btn-edit" onclick="editUser('Sarah Williams')">
                                        <i class="bi bi-pencil"></i> Edit
                                    </button>
                                    <button class="action-btn btn-delete" onclick="deleteUser('Sarah Williams')">
                                        <i class="bi bi-trash"></i> Delete
                                    </button>
                                </td>
                            </tr>
                            <tr>
                                <td><i class="bi bi-person-circle me-2"></i>Admin Smith</td>
                                <td>admin.smith@example.com</td>
                                <td><span class="role-badge role-admin">Administrator</span></td>
                                <td>
                                    <span class="permission-badge permission-admin">Full Access</span>
                                </td>
                                <td><span class="badge bg-success">Active</span></td>
                                <td>
                                    <button class="action-btn btn-edit" onclick="editUser('Admin Smith')">
                                        <i class="bi bi-pencil"></i> Edit
                                    </button>
                                    <button class="action-btn btn-delete" onclick="deleteUser('Admin Smith')">
                                        <i class="bi bi-trash"></i> Delete
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- System Configuration Tab -->
            <div id="config-tab" class="tab-content">
                <!-- Document Types -->
                <div class="management-card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="bi bi-file-earmark-text"></i>
                            Document Types
                        </h3>
                        <button class="btn-primary-custom" onclick="showAddDocTypeModal()"><i class="bi bi-plus-circle"></i> Add Document Type</button>
                        <script>
                            // ...existing code...

                            // Show Add Document Type Modal (Bootstrap 5)
                            function showAddDocTypeModal() {
                                var modal = new bootstrap.Modal(document.getElementById('addDocTypeModal'));
                                modal.show();
                            }
                        </script>
                    </div>
                    
                    <div class="tag-item">
                        <div class="tag-info">
                            <div class="tag-color" style="background: #3b82f6;"></div>
                            <div>
                                <div class="tag-name">Financial Report</div>
                                <small class="text-muted">For budget and financial documents</small>
                            </div>
                        </div>
                        <div>
                            <button class="action-btn btn-edit" onclick="editDocType('Financial Report')">
                                <i class="bi bi-pencil"></i> Edit
                            </button>
                            <button class="action-btn btn-delete" onclick="deleteDocType('Financial Report')">
                                <i class="bi bi-trash"></i> Delete
                            </button>
                        </div>
                    </div>

                    <div class="tag-item">
                        <div class="tag-info">
                            <div class="tag-color" style="background: #10b981;"></div>
                            <div>
                                <div class="tag-name">Project Proposal</div>
                                <small class="text-muted">For project and initiative documents</small>
                            </div>
                        </div>
                        <div>
                            <button class="action-btn btn-edit" onclick="editDocType('Project Proposal')">
                                <i class="bi bi-pencil"></i> Edit
                            </button>
                            <button class="action-btn btn-delete" onclick="deleteDocType('Project Proposal')">
                                <i class="bi bi-trash"></i> Delete
                            </button>
                        </div>
                    </div>

                    <div class="tag-item">
                        <div class="tag-info">
                            <div class="tag-color" style="background: #f59e0b;"></div>
                            <div>
                                <div class="tag-name">Legal Document</div>
                                <small class="text-muted">For contracts and legal papers</small>
                            </div>
                        </div>
                        <div>
                            <button class="action-btn btn-edit" onclick="editDocType('Legal Document')">
                                <i class="bi bi-pencil"></i> Edit
                            </button>
                            <button class="action-btn btn-delete" onclick="deleteDocType('Legal Document')">
                                <i class="bi bi-trash"></i> Delete
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Tags -->
                <div class="management-card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="bi bi-tags"></i>
                            Document Tags
                        </h3>
                        <button class="btn-primary-custom" onclick="openModal('addTag')">
                            <i class="bi bi-plus-circle"></i> Add Tag
                        </button>
                    </div>
                    
                    <div class="tag-item">
                        <div class="tag-info">
                            <div class="tag-color" style="background: #ef4444;"></div>
                            <span class="tag-name">Urgent</span>
                        </div>
                        <div>
                            <button class="action-btn btn-edit" onclick="editTag('Urgent')">
                                <i class="bi bi-pencil"></i> Edit
                            </button>
                            <button class="action-btn btn-delete" onclick="deleteTag('Urgent')">
                                <i class="bi bi-trash"></i> Delete
                            </button>
                        </div>
                    </div>

                    <div class="tag-item">
                        <div class="tag-info">
                            <div class="tag-color" style="background: #8b5cf6;"></div>
                            <span class="tag-name">Confidential</span>
                        </div>
                        <div>
                            <button class="action-btn btn-edit" onclick="editTag('Confidential')">
                                <i class="bi bi-pencil"></i> Edit
                            </button>
                            <button class="action-btn btn-delete" onclick="deleteTag('Confidential')">
                                <i class="bi bi-trash"></i> Delete
                            </button>
                        </div>
                    </div>

                    <div class="tag-item">
                        <div class="tag-info">
                            <div class="tag-color" style="background: #06b6d4;"></div>
                            <span class="tag-name">Internal</span>
                        </div>
                        <div>
                            <button class="action-btn btn-edit" onclick="editTag('Internal')">
                                <i class="bi bi-pencil"></i> Edit
                            </button>
                            <button class="action-btn btn-delete" onclick="deleteTag('Internal')">
                                <i class="bi bi-trash"></i> Delete
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Workflow Rules -->
                <div class="management-card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="bi bi-diagram-3"></i>
                            Workflow Rules
                        </h3>
                        <button class="btn-primary-custom" onclick="openModal('addWorkflow')">
                            <i class="bi bi-plus-circle"></i> Add Workflow Rule
                        </button>
                    </div>
                    
                    <table class="custom-table">
                        <thead>
                            <tr>
                                <th>Rule Name</th>
                                <th>Document Type</th>
                                <th>Approval Chain</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Financial Document Approval</td>
                                <td>Financial Report</td>
                                <td>User → Dept Head → Admin</td>
                                <td>
                                    <button class="action-btn btn-edit" onclick="editWorkflow('Financial Document Approval')">
                                        <i class="bi bi-pencil"></i> Edit
                                    </button>
                                    <button class="action-btn btn-delete" onclick="deleteWorkflow('Financial Document Approval')">
                                        <i class="bi bi-trash"></i> Delete
                                    </button>
                                </td>
                            </tr>
                            <tr>
                                <td>Standard Document Review</td>
                                <td>General</td>
                                <td>User → Dept Head</td>
                                <td>
                                    <button class="action-btn btn-edit" onclick="editWorkflow('Standard Document Review')">
                                        <i class="bi bi-pencil"></i> Edit
                                    </button>
                                    <button class="action-btn btn-delete" onclick="deleteWorkflow('Standard Document Review')">
                                        <i class="bi bi-trash"></i> Delete
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Document Management Tab -->
            <div id="documents-tab" class="tab-content">
                <div class="management-card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="bi bi-file-earmark-text"></i>
                            Document Management
                        </h3>
                        <button class="btn-primary-custom" onclick="openModal('uploadDoc')">
                            <i class="bi bi-cloud-upload"></i> Upload Document
                        </button>
                    </div>

                    <table class="custom-table">
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Type</th>
                                <th>Owner</th>
                                <th>Uploaded</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Annual Report 2024.pdf</td>
                                <td>Financial Report</td>
                                <td>John Doe</td>
                                <td>Dec 10, 2024</td>
                                <td><span class="badge bg-success">Approved</span></td>
                                <td>
                                    <button class="action-btn btn-edit" onclick="viewDoc('Annual Report 2024.pdf')"><i class="bi bi-eye"></i> View</button>
                                    <button class="action-btn btn-edit" onclick="downloadDoc('Annual Report 2024.pdf')"><i class="bi bi-download"></i> Download</button>
                                    <button class="action-btn btn-delete" onclick="deleteDoc('Annual Report 2024.pdf')"><i class="bi bi-trash"></i> Delete</button>
                                </td>
                            </tr>
                            <tr>
                                <td>Project Proposal.docx</td>
                                <td>Project Proposal</td>
                                <td>Sarah Williams</td>
                                <td>Dec 12, 2024</td>
                                <td><span class="badge bg-warning text-dark">Processing</span></td>
                                <td>
                                    <button class="action-btn btn-edit" onclick="viewDoc('Project Proposal.docx')"><i class="bi bi-eye"></i> View</button>
                                    <button class="action-btn btn-delete" onclick="deleteDoc('Project Proposal.docx')"><i class="bi bi-trash"></i> Delete</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Modals (simple lightweight implementations) -->
            <!-- Bootstrap Modal -->
            <!-- Bootstrap Modal: Add User (No JS for input boxes) -->
            <div class="modal fade" id="addUserModal" tabindex="-1" aria-labelledby="addUserModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="addUserModalLabel">Add New User</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form method="POST" action="{{ route('admin.users.store') }}">
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label for="userName" class="form-label">Name</label>
                                    <input type="text" class="form-control" id="userName" name="name" required>
                                </div>
                                <div class="mb-3">
                                    <label for="userEmail" class="form-label">Email</label>
                                    <input type="email" class="form-control" id="userEmail" name="email" required>
                                </div>
                                <div class="mb-3">
                                    <label for="userPassword" class="form-label">Password</label>
                                    <input type="password" class="form-control" id="userPassword" name="password" required>
                                </div>
                                <div class="mb-3">
                                    <label for="userPasswordConfirmation" class="form-label">Confirm Password</label>
                                    <input type="password" class="form-control" id="userPasswordConfirmation" name="password_confirmation" required>
                                </div>
                                <div class="mb-3">
                                    <label for="userRole" class="form-label">Role</label>
                                    <select class="form-select" id="userRole" name="role" required>
                                        <option value="user">User</option>
                                        <option value="dept-head">Dept Head</option>
                                        <option value="admin">Administrator</option>
                                    </select>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-primary">Save</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Tab switching
        function switchTab(tab) {
            document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
            document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
            const btn = document.querySelector(`.tab-btn[onclick="switchTab('${tab}')"]`);
            if(btn) btn.classList.add('active');
            const content = document.getElementById(tab + '-tab');
            if(content) content.classList.add('active');
        }

        // Modal helpers
        function openModal(type, payload) {
            const modal = document.getElementById('modal');
            const title = document.getElementById('modal-title');
            const body = document.getElementById('modal-body');
            const action = document.getElementById('modal-action');
            body.innerHTML = '';
            action.style.display = 'inline-flex';

            switch(type) {
                case 'addUser':
                    title.textContent = 'Add New User';
                    body.innerHTML = `
                        <div class=\"form-group\">\n                            <label class=\"form-label\">Name</label>\n                            <input class=\"form-control\" id=\"input-name\" />\n                        </div>\n                        <div class=\"form-group\">\n                            <label class=\"form-label\">Email</label>\n                            <input class=\"form-control\" id=\"input-email\" />\n                        </div>\n                        <div class=\"form-group\">\n                            <label class=\"form-label\">Role</label>\n                            <select class=\"form-select\" id=\"input-role\">\n                                <option>User</option>\n                                <option>Dept Head</option>\n                                <option>Administrator</option>\n                            </select>\n                        </div>`;
                    action.textContent = 'Create';
                    action.onclick = function(){ alert('User created (demo).'); closeModal(); };
                    break;
                case 'uploadDoc':
                    title.textContent = 'Upload Document';
                    body.innerHTML = `
                        <div class=\"form-group\">\n                            <label class=\"form-label\">Title</label>\n                            <input class=\"form-control\" id=\"doc-title\" />\n                        </div>\n                        <div class=\"form-group\">\n                            <label class=\"form-label\">Type</label>\n                            <select class=\"form-select\" id=\"doc-type\">\n                                <option>General</option>\n                                <option>Financial Report</option>\n                                <option>Project Proposal</option>\n                            </select>\n                        </div>\n                        <div class=\"form-group\">\n                            <label class=\"form-label\">File</label>\n                            <input type=\"file\" class=\"form-control\" />\n                        </div>`;
                    action.textContent = 'Upload';
                    action.onclick = function(){ alert('Uploaded (demo).'); closeModal(); };
                    break;
                case 'addDocType':
                    title.textContent = 'Add Document Type';
                    body.innerHTML = `<div class=\"form-group\"><label class=\"form-label\">Name</label><input class=\"form-control\" /></div>`;
                    action.textContent = 'Add';
                    action.onclick = function(){ alert('Doc type added (demo).'); closeModal(); };
                    break;
                case 'addTag':
                    title.textContent = 'Add Tag';
                    body.innerHTML = `<div class=\"form-group\"><label class=\"form-label\">Tag</label><input class=\"form-control\" /></div>`;
                    action.textContent = 'Add';
                    action.onclick = function(){ alert('Tag added (demo).'); closeModal(); };
                    break;
                case 'addWorkflow':
                    title.textContent = 'Add Workflow Rule';
                    body.innerHTML = `<div class=\"form-group\"><label class=\"form-label\">Rule Name</label><input class=\"form-control\" /></div>`;
                    action.textContent = 'Add';
                    action.onclick = function(){ alert('Workflow added (demo).'); closeModal(); };
                    break;
                default:
                    title.textContent = 'Info';
                    body.innerHTML = '<p>No content</p>';
                    action.style.display = 'none';
            }

            modal.classList.add('show');
            modal.setAttribute('aria-hidden', 'false');
        }

        function closeModal() {
            const modal = document.getElementById('modal');
            modal.classList.remove('show');
            modal.setAttribute('aria-hidden', 'true');
        }

        function modalAction() {
            // placeholder if needed
            closeModal();
        }

        // Demo handlers
        function editUser(name) { alert('Edit user: ' + name); }
        function deleteUser(name) { if(confirm('Delete user: ' + name + '?')) alert('Deleted (demo).'); }
        function editDocType(name) { alert('Edit doc type: ' + name); }
        function deleteDocType(name) { if(confirm('Delete doc type: ' + name + '?')) alert('Deleted (demo).'); }
        function editTag(name) { alert('Edit tag: ' + name); }
        function deleteTag(name) { if(confirm('Delete tag: ' + name + '?')) alert('Deleted (demo).'); }
        function editWorkflow(name) { alert('Edit workflow: ' + name); }
        function deleteWorkflow(name) { if(confirm('Delete workflow: ' + name + '?')) alert('Deleted (demo).'); }
        function viewDoc(name) { alert('Viewing: ' + name); }
        function downloadDoc(name) { alert('Downloading: ' + name); }
        function deleteDoc(name) { if(confirm('Delete document: ' + name + '?')) alert('Deleted (demo).'); }

        // Logout sidebar link handler (last link)
        document.querySelectorAll('.sidebar-menu a').forEach(a => {
            if(a.textContent.trim().toLowerCase().includes('logout')) {
                a.addEventListener('click', function(e){ e.preventDefault(); if(confirm('Are you sure you want to logout?')) alert('Logged out (demo).'); });
            }
        });
    </script>
</body>
</html>