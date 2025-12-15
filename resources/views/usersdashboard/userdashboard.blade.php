<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document Management System</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-blue: #0d6efd;
            --light-blue: #e7f1ff;
            --dark-blue: #0a58ca;
        }
        
        body {
            background: linear-gradient(135deg, var(--light-blue) 0%, #ffffff 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .navbar {
            background: linear-gradient(90deg, var(--primary-blue) 0%, var(--dark-blue) 100%);
            box-shadow: 0 2px 10px rgba(13, 110, 253, 0.3);
        }
        
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }
        
        .card:hover {
            transform: translateY(-5px);
        }
        
        .card-header {
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--dark-blue) 100%);
            color: white;
            border-radius: 15px 15px 0 0 !important;
            font-weight: 600;
        }
        
        .btn-primary {
            background: var(--primary-blue);
            border: none;
            border-radius: 8px;
            padding: 10px 25px;
            transition: all 0.3s ease;
        }
        
        .btn-primary:hover {
            background: var(--dark-blue);
            transform: scale(1.05);
        }
        
        .status-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 500;
        }
        
        .status-pending { background-color: #fff3cd; color: #856404; }
        .status-review { background-color: #cfe2ff; color: #084298; }
        .status-approved { background-color: #d1e7dd; color: #0f5132; }
        .status-rejected { background-color: #f8d7da; color: #842029; }
        
        .doc-item {
            background: white;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 10px;
            border-left: 4px solid var(--primary-blue);
            transition: all 0.3s ease;
        }
        
        .doc-item:hover {
            box-shadow: 0 3px 15px rgba(13, 110, 253, 0.2);
            transform: translateX(5px);
        }
        
        .upload-zone {
            border: 2px dashed var(--primary-blue);
            border-radius: 10px;
            padding: 40px;
            text-align: center;
            background: var(--light-blue);
            transition: all 0.3s ease;
            cursor: pointer;
        }
        
        .upload-zone:hover {
            background: #d0e5ff;
            border-color: var(--dark-blue);
        }
        
        .stat-card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            text-align: center;
            border-top: 4px solid var(--primary-blue);
        }
        
        .stat-number {
            font-size: 2rem;
            font-weight: bold;
            color: var(--primary-blue);
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">
                <i class="fas fa-file-alt me-2"></i>Document Management System
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#"><i class="fas fa-user me-1"></i>John Doe</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#"><i class="fas fa-sign-out-alt me-1"></i>Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-number">12</div>
                    <div class="text-muted">Total Documents</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-number">3</div>
                    <div class="text-muted">Pending</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-number">7</div>
                    <div class="text-muted">Approved</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-number">2</div>
                    <div class="text-muted">In Review</div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-4 mb-4">
                <div class="card">
                    <div class="card-header">
                        <i class="fas fa-cloud-upload-alt me-2"></i>Upload New Document
                    </div>
                    <div class="card-body">
                        <div class="upload-zone" onclick="document.getElementById('fileInput').click()">
                            <i class="fas fa-cloud-upload-alt fa-3x text-primary mb-3"></i>
                            <p class="mb-0">Click to upload or drag and drop</p>
                            <small class="text-muted">PDF, DOC, DOCX (Max 10MB)</small>
                            <input type="file" id="fileInput" style="display: none;" onchange="showMetadataForm()">
                        </div>
                        
                        <form id="metadataForm" style="display: none;" class="mt-3">
                            <div class="mb-3">
                                <label class="form-label">Document Title</label>
                                <input type="text" class="form-control" placeholder="Enter document title" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Department</label>
                                <select class="form-select" required>
                                    <option value="">Select Department</option>
                                    <option>Human Resources</option>
                                    <option>Finance</option>
                                    <option>IT</option>
                                    <option>Operations</option>
                                    <option>Marketing</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Document Type</label>
                                <select class="form-select" required>
                                    <option value="">Select Type</option>
                                    <option>Policy</option>
                                    <option>Report</option>
                                    <option>Memo</option>
                                    <option>Contract</option>
                                    <option>Invoice</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Description (Optional)</label>
                                <textarea class="form-control" rows="3" placeholder="Enter description"></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary w-100" onclick="uploadDocument(event)">
                                <i class="fas fa-upload me-2"></i>Upload Document
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-lg-8 mb-4">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <span><i class="fas fa-folder-open me-2"></i>My Documents</span>
                        <div class="btn-group btn-group-sm">
                            <button class="btn btn-light" onclick="filterDocs('all')">All</button>
                            <button class="btn btn-light" onclick="filterDocs('pending')">Pending</button>
                            <button class="btn btn-light" onclick="filterDocs('review')">In Review</button>
                            <button class="btn btn-light" onclick="filterDocs('approved')">Approved</button>
                        </div>
                    </div>
                    <div class="card-body" style="max-height: 600px; overflow-y: auto;">
                        <div class="doc-item">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <h6 class="mb-1"><i class="fas fa-file-pdf text-danger me-2"></i>Q4 Financial Report 2024</h6>
                                    <small class="text-muted">Finance • Report • Created: Dec 10, 2024</small>
                                </div>
                                <span class="status-badge status-approved">Approved</span>
                            </div>
                            <div class="mt-2">
                                <button class="btn btn-sm btn-outline-primary me-1" onclick="viewDocument()">
                                    <i class="fas fa-eye"></i> View
                                </button>
                                <button class="btn btn-sm btn-outline-primary me-1" onclick="forwardDocument()">
                                    <i class="fas fa-share"></i> Forward
                                </button>
                                <button class="btn btn-sm btn-outline-primary" onclick="trackDocument()">
                                    <i class="fas fa-route"></i> Track
                                </button>
                            </div>
                        </div>

                        <div class="doc-item">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <h6 class="mb-1"><i class="fas fa-file-word text-primary me-2"></i>Employee Handbook Update</h6>
                                    <small class="text-muted">Human Resources • Policy • Created: Dec 12, 2024</small>
                                </div>
                                <span class="status-badge status-review">In Review</span>
                            </div>
                            <div class="mt-2">
                                <button class="btn btn-sm btn-outline-primary me-1" onclick="viewDocument()">
                                    <i class="fas fa-eye"></i> View
                                </button>
                                <button class="btn btn-sm btn-outline-primary me-1" onclick="editMetadata()">
                                    <i class="fas fa-edit"></i> Edit
                                </button>
                                <button class="btn btn-sm btn-outline-primary me-1" onclick="forwardDocument()">
                                    <i class="fas fa-share"></i> Forward
                                </button>
                                <button class="btn btn-sm btn-outline-primary" onclick="trackDocument()">
                                    <i class="fas fa-route"></i> Track
                                </button>
                            </div>
                        </div>

                        <div class="doc-item">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <h6 class="mb-1"><i class="fas fa-file-alt text-secondary me-2"></i>Marketing Strategy 2025</h6>
                                    <small class="text-muted">Marketing • Report • Created: Dec 13, 2024</small>
                                </div>
                                <span class="status-badge status-pending">Pending</span>
                            </div>
                            <div class="mt-2">
                                <button class="btn btn-sm btn-outline-primary me-1" onclick="viewDocument()">
                                    <i class="fas fa-eye"></i> View
                                </button>
                                <button class="btn btn-sm btn-outline-primary me-1" onclick="editMetadata()">
                                    <i class="fas fa-edit"></i> Edit
                                </button>
                                <button class="btn btn-sm btn-outline-primary me-1" onclick="forwardDocument()">
                                    <i class="fas fa-share"></i> Forward
                                </button>
                                <button class="btn btn-sm btn-outline-primary" onclick="trackDocument()">
                                    <i class="fas fa-route"></i> Track
                                </button>
                            </div>
                        </div>

                        <div class="doc-item">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <h6 class="mb-1"><i class="fas fa-file-contract text-warning me-2"></i>Vendor Contract - ABC Corp</h6>
                                    <small class="text-muted">Operations • Contract • Created: Dec 8, 2024</small>
                                </div>
                                <span class="status-badge status-approved">Approved</span>
                            </div>
                            <div class="mt-2">
                                <button class="btn btn-sm btn-outline-primary me-1" onclick="viewDocument()">
                                    <i class="fas fa-eye"></i> View
                                </button>
                                <button class="btn btn-sm btn-outline-primary me-1" onclick="forwardDocument()">
                                    <i class="fas fa-share"></i> Forward
                                </button>
                                <button class="btn btn-sm btn-outline-primary" onclick="trackDocument()">
                                    <i class="fas fa-route"></i> Track
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Forward Document Modal -->
    <div class="modal fade" id="forwardModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title"><i class="fas fa-share me-2"></i>Forward Document</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form>
                        <div class="mb-3">
                            <label class="form-label">Forward To</label>
                            <select class="form-select">
                                <option>Select User or Department</option>
                                <option>Jane Smith - HR Manager</option>
                                <option>Mike Johnson - Finance Director</option>
                                <option>IT Department</option>
                                <option>Operations Team</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Message (Optional)</label>
                            <textarea class="form-control" rows="3" placeholder="Add a message"></textarea>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" onclick="confirmForward()">
                        <i class="fas fa-paper-plane me-1"></i>Send
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Track Document Modal -->
    <div class="modal fade" id="trackModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title"><i class="fas fa-route me-2"></i>Document Tracking</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="timeline">
                        <div class="mb-3 pb-3 border-bottom">
                            <div class="d-flex align-items-center">
                                <div class="badge bg-success rounded-circle p-2 me-3">
                                    <i class="fas fa-check"></i>
                                </div>
                                <div>
                                    <strong>Document Created</strong>
                                    <br><small class="text-muted">Dec 10, 2024 - 10:30 AM by John Doe</small>
                                </div>
                            </div>
                        </div>
                        <div class="mb-3 pb-3 border-bottom">
                            <div class="d-flex align-items-center">
                                <div class="badge bg-primary rounded-circle p-2 me-3">
                                    <i class="fas fa-eye"></i>
                                </div>
                                <div>
                                    <strong>Under Review</strong>
                                    <br><small class="text-muted">Dec 11, 2024 - 2:15 PM by Jane Smith</small>
                                </div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <div class="d-flex align-items-center">
                                <div class="badge bg-success rounded-circle p-2 me-3">
                                    <i class="fas fa-check-double"></i>
                                </div>
                                <div>
                                    <strong>Approved</strong>
                                    <br><small class="text-muted">Dec 12, 2024 - 9:00 AM by Mike Johnson</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
    <script>
        function showMetadataForm() {
            const fileName = document.getElementById('fileInput').files[0]?.name;
            if (fileName) {
                document.getElementById('metadataForm').style.display = 'block';
            }
        }

        function uploadDocument(event) {
            event.preventDefault();
            alert('Document uploaded successfully!');
            document.getElementById('metadataForm').reset();
            document.getElementById('metadataForm').style.display = 'none';
            document.getElementById('fileInput').value = '';
        }

        function viewDocument() {
            alert('Opening document viewer...');
        }

        function editMetadata() {
            alert('Edit metadata functionality would open here');
        }

        function forwardDocument() {
            const modal = new bootstrap.Modal(document.getElementById('forwardModal'));
            modal.show();
        }

        function confirmForward() {
            alert('Document forwarded successfully!');
            bootstrap.Modal.getInstance(document.getElementById('forwardModal')).hide();
        }

        function trackDocument() {
            const modal = new bootstrap.Modal(document.getElementById('trackModal'));
            modal.show();
        }

        function filterDocs(status) {
            alert('Filtering documents by: ' + status);
        }
    </script>
</body>
</html>