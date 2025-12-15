<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Department Head Dashboard - Document Tracking System</title>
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

        /* Navbar */
        .navbar {
            background: linear-gradient(135deg, #2563eb, #1e40af);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            padding: 15px 0;
        }

        .navbar-brand {
            color: white !important;
            font-weight: 700;
            font-size: 22px;
            display: flex;
            align-items: center;
        }

        .navbar-brand i {
            font-size: 28px;
            margin-right: 10px;
        }

        .dept-head-info {
            display: flex;
            align-items: center;
            color: white;
        }

        .dept-head-avatar {
            width: 45px;
            height: 45px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #2563eb;
            font-weight: 700;
            margin-right: 12px;
        }

        .dept-head-details {
            margin-right: 20px;
        }

        .dept-head-name {
            font-weight: 600;
            font-size: 15px;
        }

        .dept-head-role {
            font-size: 12px;
            opacity: 0.9;
        }

        .btn-logout {
            background: rgba(255, 255, 255, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.3);
            color: white;
            padding: 8px 20px;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-logout:hover {
            background: rgba(255, 255, 255, 0.3);
            color: white;
        }

        /* Main Content */
        .main-container {
            padding: 30px 0;
        }

        .welcome-section {
            background: linear-gradient(135deg, #2563eb, #1e40af);
            border-radius: 15px;
            padding: 30px;
            color: white;
            margin-bottom: 30px;
            box-shadow: 0 4px 15px rgba(37, 99, 235, 0.3);
        }

        .welcome-title {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .welcome-subtitle {
            opacity: 0.9;
            font-size: 16px;
        }

        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            border-left: 4px solid;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.12);
        }

        .stat-card.pending {
            border-left-color: #ea580c;
        }

        .stat-card.approved {
            border-left-color: #059669;
        }

        .stat-card.rejected {
            border-left-color: #dc2626;
        }

        .stat-card.processing {
            border-left-color: #2563eb;
        }

        .stat-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            margin-bottom: 15px;
        }

        .stat-icon.blue {
            background: #dbeafe;
            color: #2563eb;
        }

        .stat-icon.green {
            background: #d1fae5;
            color: #059669;
        }

        .stat-icon.orange {
            background: #fed7aa;
            color: #ea580c;
        }

        .stat-icon.red {
            background: #fecaca;
            color: #dc2626;
        }

        .stat-number {
            font-size: 32px;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 5px;
        }

        .stat-label {
            color: #64748b;
            font-size: 14px;
        }

        /* Section Title */
        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .section-title {
            font-size: 22px;
            font-weight: 700;
            color: #1e293b;
        }

        .filter-buttons {
            display: flex;
            gap: 10px;
        }

        .filter-btn {
            padding: 8px 16px;
            border: 2px solid #e2e8f0;
            background: white;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            color: #64748b;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .filter-btn.active,
        .filter-btn:hover {
            background: #2563eb;
            color: white;
            border-color: #2563eb;
        }

        /* Documents Card */
        .documents-card {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            margin-bottom: 30px;
        }

        .document-item {
            padding: 20px;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            margin-bottom: 15px;
            transition: all 0.3s ease;
        }

        .document-item:hover {
            border-color: #2563eb;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.15);
        }

        .doc-header {
            display: flex;
            justify-content: space-between;
            align-items: start;
            margin-bottom: 15px;
        }

        .doc-info {
            flex: 1;
        }

        .doc-icon {
            width: 50px;
            height: 50px;
            background: #dbeafe;
            color: #2563eb;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            margin-right: 15px;
        }

        .doc-title-row {
            display: flex;
            align-items: center;
        }

        .doc-title {
            font-weight: 600;
            color: #1e293b;
            font-size: 16px;
            margin-bottom: 8px;
        }

        .doc-meta {
            font-size: 13px;
            color: #64748b;
            display: flex;
            gap: 20px;
            margin-bottom: 12px;
        }

        .doc-meta span {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .status-badge {
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
        }

        .status-pending {
            background: #fed7aa;
            color: #c2410c;
        }

        .status-approved {
            background: #d1fae5;
            color: #065f46;
        }

        .status-rejected {
            background: #fecaca;
            color: #991b1b;
        }

        .status-under-review {
            background: #dbeafe;
            color: #1e40af;
        }

        .status-in-progress {
            background: #e0e7ff;
            color: #4338ca;
        }

        /* Status Update Section */
        .status-update-section {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-top: 15px;
            padding-top: 15px;
            border-top: 1px solid #e2e8f0;
        }

        .status-select {
            padding: 8px 12px;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            color: #475569;
            min-width: 150px;
        }

        .status-select:focus {
            outline: none;
            border-color: #2563eb;
        }

        /* Action Buttons */
        .action-buttons {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .btn-action {
            padding: 10px 18px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            border: none;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 6px;
            cursor: pointer;
        }

        .btn-approve {
            background: #d1fae5;
            color: #059669;
        }

        .btn-approve:hover {
            background: #059669;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(5, 150, 105, 0.3);
        }

        .btn-reject {
            background: #fecaca;
            color: #dc2626;
        }

        .btn-reject:hover {
            background: #dc2626;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(220, 38, 38, 0.3);
        }

        .btn-update {
            background: #dbeafe;
            color: #2563eb;
        }

        .btn-update:hover {
            background: #2563eb;
            color: white;
            transform: translateY(-2px);
        }

        .btn-delete {
            background: #fee2e2;
            color: #dc2626;
        }

        .btn-delete:hover {
            background: #dc2626;
            color: white;
            transform: translateY(-2px);
        }

        .btn-view {
            background: #f1f5f9;
            color: #475569;
        }

        .btn-view:hover {
            background: #475569;
            color: white;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #94a3b8;
        }

        .empty-state i {
            font-size: 80px;
            margin-bottom: 20px;
            opacity: 0.5;
        }

        .empty-state h3 {
            font-size: 20px;
            color: #64748b;
            margin-bottom: 10px;
        }

        /* Modal Styles */
        .modal-content {
            border-radius: 15px;
            border: none;
        }

        .modal-header {
            background: linear-gradient(135deg, #2563eb, #1e40af);
            color: white;
            border-radius: 15px 15px 0 0;
            padding: 20px 25px;
        }

        .modal-title {
            font-weight: 700;
        }

        .btn-close {
            filter: brightness(0) invert(1);
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="bi bi-file-earmark-text"></i>
                Document Tracking System
            </a>
            <div class="dept-head-info">
                <div class="dept-head-avatar">DH</div>
                <div class="dept-head-details">
                    <div class="dept-head-name">{{ Auth::user()->name }}</div>
                    <div class="dept-head-role"><i class="bi bi-building"></i> Department Head</div>
                </div>
                <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                    @csrf
                    <button type="submit" class="btn btn-logout">
                        <i class="bi bi-box-arrow-right me-2"></i>Logout
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="main-container">
        <div class="container">
            <!-- Welcome Section -->
            <div class="welcome-section">
                <div class="welcome-title">{{ Auth::user()->name }}! 👋</div>
                <div class="welcome-subtitle">You have 8 documents awaiting your review</div>
            </div>

            <!-- Stats Grid -->
            <div class="stats-grid">
                <div class="stat-card pending">
                    <div class="stat-icon orange">
                        <i class="bi bi-hourglass-split"></i>
                    </div>
                    <div class="stat-number">8</div>
                    <div class="stat-label">Awaiting Approval</div>
                </div>

                <div class="stat-card processing">
                    <div class="stat-icon blue">
                        <i class="bi bi-arrow-repeat"></i>
                    </div>
                    <div class="stat-number">12</div>
                    <div class="stat-label">Under Review</div>
                </div>

                <div class="stat-card approved">
                    <div class="stat-icon green">
                        <i class="bi bi-check-circle"></i>
                    </div>
                    <div class="stat-number">45</div>
                    <div class="stat-label">Approved</div>
                </div>

                <div class="stat-card rejected">
                    <div class="stat-icon red">
                        <i class="bi bi-x-circle"></i>
                    </div>
                    <div class="stat-number">3</div>
                    <div class="stat-label">Rejected</div>
                </div>
            </div>

            <!-- Documents Section -->
            <div class="section-header">
                <h2 class="section-title">Documents Awaiting Approval</h2>
                <div class="filter-buttons">
                    <button class="filter-btn active" onclick="filterDocs('all')">All</button>
                    <button class="filter-btn" onclick="filterDocs('pending')">Pending</button>
                    <button class="filter-btn" onclick="filterDocs('review')">Under Review</button>
                </div>
            </div>

            <div class="documents-card">
                <!-- Document 1 -->
                <div class="document-item" data-status="pending">
                    <div class="doc-header">
                        <div class="doc-title-row">
                            <div class="doc-icon">
                                <i class="bi bi-file-pdf"></i>
                            </div>
                            <div class="doc-info">
                                <div class="doc-title">Annual Budget Report 2024.pdf</div>
                                <div class="doc-meta">
                                    <span><i class="bi bi-person"></i> Submitted by: John Doe</span>
                                    <span><i class="bi bi-calendar3"></i> Dec 12, 2024</span>
                                    <span><i class="bi bi-file-earmark"></i> 2.4 MB</span>
                                </div>
                            </div>
                        </div>
                        <span class="status-badge status-pending">Pending Approval</span>
                    </div>
                    
                    <div class="status-update-section">
                        <label style="font-weight: 600; color: #475569; font-size: 13px;">Update Status:</label>
                        <select class="status-select" id="status-1">
                            <option value="pending">Pending</option>
                            <option value="under-review">Under Review</option>
                            <option value="in-progress">In Progress</option>
                        </select>
                        <div class="action-buttons">
                            <button class="btn-action btn-update" onclick="updateStatus(1)">
                                <i class="bi bi-arrow-repeat"></i> Update
                            </button>
                            <button class="btn-action btn-approve" onclick="approveDoc('Annual Budget Report 2024.pdf')">
                                <i class="bi bi-check-lg"></i> Approve
                            </button>
                            <button class="btn-action btn-reject" onclick="rejectDoc('Annual Budget Report 2024.pdf')">
                                <i class="bi bi-x-lg"></i> Reject
                            </button>
                            <button class="btn-action btn-delete" onclick="deleteDoc('Annual Budget Report 2024.pdf')">
                                <i class="bi bi-trash"></i> Delete
                            </button>
                            <button class="btn-action btn-view" onclick="viewDoc('Annual Budget Report 2024.pdf')">
                                <i class="bi bi-eye"></i> View
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Document 2 -->
                <div class="document-item" data-status="pending">
                    <div class="doc-header">
                        <div class="doc-title-row">
                            <div class="doc-icon">
                                <i class="bi bi-file-word"></i>
                            </div>
                            <div class="doc-info">
                                <div class="doc-title">Marketing Strategy Q1 2025.docx</div>
                                <div class="doc-meta">
                                    <span><i class="bi bi-person"></i> Submitted by: Jane Smith</span>
                                    <span><i class="bi bi-calendar3"></i> Dec 13, 2024</span>
                                    <span><i class="bi bi-file-earmark"></i> 1.8 MB</span>
                                </div>
                            </div>
                        </div>
                        <span class="status-badge status-pending">Pending Approval</span>
                    </div>
                    
                    <div class="status-update-section">
                        <label style="font-weight: 600; color: #475569; font-size: 13px;">Update Status:</label>
                        <select class="status-select" id="status-2">
                            <option value="pending">Pending</option>
                            <option value="under-review">Under Review</option>
                            <option value="in-progress">In Progress</option>
                        </select>
                        <div class="action-buttons">
                            <button class="btn-action btn-update" onclick="updateStatus(2)">
                                <i class="bi bi-arrow-repeat"></i> Update
                            </button>
                            <button class="btn-action btn-approve" onclick="approveDoc('Marketing Strategy Q1 2025.docx')">
                                <i class="bi bi-check-lg"></i> Approve
                            </button>
                            <button class="btn-action btn-reject" onclick="rejectDoc('Marketing Strategy Q1 2025.docx')">
                                <i class="bi bi-x-lg"></i> Reject
                            </button>
                            <button class="btn-action btn-delete" onclick="deleteDoc('Marketing Strategy Q1 2025.docx')">
                                <i class="bi bi-trash"></i> Delete
                            </button>
                            <button class="btn-action btn-view" onclick="viewDoc('Marketing Strategy Q1 2025.docx')">
                                <i class="bi bi-eye"></i> View
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Document 3 -->
                <div class="document-item" data-status="review">
                    <div class="doc-header">
                        <div class="doc-title-row">
                            <div class="doc-icon">
                                <i class="bi bi-file-earmark-excel"></i>
                            </div>
                            <div class="doc-info">
                                <div class="doc-title">Sales Data Analysis.xlsx</div>
                                <div class="doc-meta">
                                    <span><i class="bi bi-person"></i> Submitted by: Mike Johnson</span>
                                    <span><i class="bi bi-calendar3"></i> Dec 14, 2024</span>
                                    <span><i class="bi bi-file-earmark"></i> 856 KB</span>
                                </div>
                            </div>
                        </div>
                        <span class="status-badge status-under-review">Under Review</span>
                    </div>
                    
                    <div class="status-update-section">
                        <label style="font-weight: 600; color: #475569; font-size: 13px;">Update Status:</label>
                        <select class="status-select" id="status-3">
                            <option value="pending">Pending</option>
                            <option value="under-review" selected>Under Review</option>
                            <option value="in-progress">In Progress</option>
                        </select>
                        <div class="action-buttons">
                            <button class="btn-action btn-update" onclick="updateStatus(3)">
                                <i class="bi bi-arrow-repeat"></i> Update
                            </button>
                            <button class="btn-action btn-approve" onclick="approveDoc('Sales Data Analysis.xlsx')">
                                <i class="bi bi-check-lg"></i> Approve
                            </button>
                            <button class="btn-action btn-reject" onclick="rejectDoc('Sales Data Analysis.xlsx')">
                                <i class="bi bi-x-lg"></i> Reject
                            </button>
                            <button class="btn-action btn-delete" onclick="deleteDoc('Sales Data Analysis.xlsx')">
                                <i class="bi bi-trash"></i> Delete
                            </button>
                            <button class="btn-action btn-view" onclick="viewDoc('Sales Data Analysis.xlsx')">
                                <i class="bi bi-eye"></i> View
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Document 4 -->
                <div class="document-item" data-status="pending">
                    <div class="doc-header">
                        <div class="doc-title-row">
                            <div class="doc-icon">
                                <i class="bi bi-file-pdf"></i>
                            </div>
                            <div class="doc-info">
                                <div class="doc-title">Project Proposal - New Initiative.pdf</div>
                                <div class="doc-meta">
                                    <span><i class="bi bi-person"></i> Submitted by: {{ Auth::user()->name }}</span>
                                    <span><i class="bi bi-calendar3"></i> Dec 14, 2024</span>
                                    <span><i class="bi bi-file-earmark"></i> 3.2 MB</span>
                                </div>
                            </div>
                        </div>
                        <span class="status-badge status-pending">Pending Approval</span>
                    </div>
                    
                    <div class="status-update-section">
                        <label style="font-weight: 600; color: #475569; font-size: 13px;">Update Status:</label>
                        <select class="status-select" id="status-4">
                            <option value="pending">Pending</option>
                            <option value="under-review">Under Review</option>
                            <option value="in-progress">In Progress</option>
                        </select>
                        <div class="action-buttons">
                            <button class="btn-action btn-update" onclick="updateStatus(4)">
                                <i class="bi bi-arrow-repeat"></i> Update
                            </button>
                            <button class="btn-action btn-approve" onclick="approveDoc('Project Proposal - New Initiative.pdf')">
                                <i class="bi bi-check-lg"></i> Approve
                            </button>
                            <button class="btn-action btn-reject" onclick="rejectDoc('Project Proposal - New Initiative.pdf')">
                                <i class="bi bi-x-lg"></i> Reject
                            </button>
                            <button class="btn-action btn-delete" onclick="deleteDoc('Project Proposal - New Initiative.pdf')">
                                <i class="bi bi-trash"></i> Delete
                            </button>
                            <button class="btn-action btn-view" onclick="viewDoc('Project Proposal - New Initiative.pdf')">
                                <i class="bi bi-eye"></i> View
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function approveDoc(docName) {
            if(confirm(`Are you sure you want to approve "${docName}"?`)) {
                alert(`✓ Document "${docName}" has been approved successfully!`);
                // Here you would update the document status in your backend
            }
        }

        function rejectDoc(docName) {
            const reason = prompt(`Please provide a reason for rejecting "${docName}":`);
            if(reason) {
                alert(`✗ Document "${docName}" has been rejected.\nReason: ${reason}`);
                // Here you would update the document status and save the reason
            }
        }

        function updateStatus(docId) {
            const statusSelect = document.getElementById(`status-${docId}`);
            const newStatus = statusSelect.value;
            const statusText = statusSelect.options[statusSelect.selectedIndex].text;
            
            if(confirm(`Update document status to "${statusText}"?`)) {
                alert(`✓ Document status has been updated to "${statusText}"`);
                // Here you would update the status in your backend
            }
        }

        function deleteDoc(docName) {
            const reason = prompt(`Are you sure you want to delete "${docName}"?\nPlease provide a reason (e.g., duplicate, created in error):`);
            if(reason) {
                if(confirm(`This action cannot be undone. Delete "${docName}"?`)) {
                    alert(`✓ Document "${docName}" has been deleted.\nReason: ${reason}`);
                    // Here you would delete the document from your backend
                }
            }
        }

        function viewDoc(docName) {
            alert(`Opening document: "${docName}"`);
            // Here you would open the document viewer
        }

        function filterDocs(filterType) {
            const documents = document.querySelectorAll('.document-item');
            const buttons = document.querySelectorAll('.filter-btn');
            
            // Update active button
            buttons.forEach(btn => btn.classList.remove('active'));
            event.target.classList.add('active');
            
            // Filter documents
            documents.forEach(doc => {
                if(filterType === 'all') {
                    doc.style.display = 'block';
                } else if(filterType === 'pending') {
                    doc.style.display = doc.dataset.status === 'pending' ? 'block' : 'none';
                } else if(filterType === 'review') {
                    doc.style.display = doc.dataset.status === 'review' ? 'block' : 'none';
                }
            });
        }
        </script>
</body>
</html>