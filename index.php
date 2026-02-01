<?php
require 'config.php';
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Deposit Tracker</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="style.css">
    <link rel="manifest" href="manifest.json">
    <link rel="icon" type="image/png" href="assets/glass_full.png">
</head>
<body>

<div class="container py-4" style="max-width: 800px;">
    <header class="text-center mb-4 position-relative">
        <div class="position-absolute top-0 start-0">
            <button class="lang-btn" id="lang-pl" onclick="setLanguage('pl')" title="Polski">🇵🇱</button>
            <button class="lang-btn" id="lang-en" onclick="setLanguage('en')" title="English">🇬🇧</button>
        </div>
        <h1 class="fw-bold text-primary"><i class="bi bi-recycle"></i> <span data-i18n="title">Deposit Tracker</span></h1>
        <div class="position-absolute top-0 end-0">
            <button class="btn btn-sm btn-outline-secondary me-1" data-bs-toggle="modal" data-bs-target="#historyModal" onclick="fetchHistory()">
                <i class="bi bi-clock-history"></i>
            </button>
            <a href="login.php?logout=1" class="btn btn-sm btn-outline-danger" title="Logout">
                <i class="bi bi-box-arrow-right"></i>
            </a>
        </div>
    </header>

    <!-- Financial Health Board -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <h5 class="card-title fw-bold text-muted mb-3" data-i18n="balance_check">Balance Check</h5>
            <div class="row g-3 text-center">
                <div class="col-4">
                    <div class="small text-danger fw-bold" data-i18n="total_outcome">TOTAL OUTCOME</div>
                    <div class="h4 text-danger mb-0" id="stat-paid">0.00</div>
                    <small class="text-muted" data-i18n="paid">Paid</small>
                </div>
                <div class="col-4 border-start border-end">
                    <div class="small text-success fw-bold" data-i18n="total_income">TOTAL INCOME</div>
                    <div class="h4 text-success mb-0" id="stat-returned">0.00</div>
                    <small class="text-muted" data-i18n="returned">Returned</small>
                </div>
                <div class="col-4">
                    <div class="small text-primary fw-bold" data-i18n="inventory">INVENTORY</div>
                    <div class="h4 text-primary mb-0" id="stat-inventory">0.00</div>
                    <div class="small text-muted" id="stat-count" style="font-size: 0.85em;">0 Full / 0 Empty</div>
                </div>
            </div>
            <hr>
            <div class="text-center">
                <div class="small fw-bold mb-1" data-i18n="balance">BALANCE</div>
                <h3 class="fw-bold mb-0" id="stat-balance">0.00 PLN</h3>
                <div id="balance-message" class="small mt-1"></div>
            </div>
            <div class="mt-3" style="height: 200px;">
                <canvas id="financeChart"></canvas>
            </div>
        </div>
    </div>

    <div class="d-grid mb-4">
        <button class="btn btn-primary btn-lg shadow-sm" data-bs-toggle="modal" data-bs-target="#addModal">
            <i class="bi bi-plus-circle me-2"></i> <span data-i18n="log_new_purchase">Log New Purchase</span>
        </button>
    </div>

    <!-- Pending List -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white fw-bold py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <span><i class="bi bi-list-task me-2 text-primary"></i> <span data-i18n="pending_returns">Pending Returns</span></span>
            <div class="d-flex align-items-center gap-2">
                <div class="dropdown">
                    <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-funnel"></i> <span data-i18n="filter">Filter</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="#" onclick="applyFilter('all')" data-i18n="filter_all">All</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="#" onclick="applyFilter('full')" data-i18n="filter_full">Full Only</a></li>
                        <li><a class="dropdown-item" href="#" onclick="applyFilter('empty')" data-i18n="filter_empty">Empty Only</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="#" onclick="applyFilter('glass')" data-i18n="filter_glass">Glass Only</a></li>
                        <li><a class="dropdown-item" href="#" onclick="applyFilter('plastic')" data-i18n="filter_plastic">Plastic Only</a></li>
                        <li><a class="dropdown-item" href="#" onclick="applyFilter('can')" data-i18n="filter_can">Cans Only</a></li>
                    </ul>
                </div>
                <button class="btn btn-sm btn-link text-decoration-none" onclick="toggleSelectAll()" data-i18n="select_all">Select All</button>
                <span class="badge bg-light text-dark border ms-2" id="pending-count">0 items</span>
            </div>
        </div>
        <div class="list-group list-group-flush" id="pending-list">
            <div class="p-4 text-center text-muted" data-i18n="loading">Loading...</div>
        </div>
    </div>
</div>

<!-- Bulk Action Bar -->
<div class="bulk-bar" id="bulkBar">
    <div class="container" style="max-width: 800px;">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 px-3">
            <div class="fw-bold"><span id="selectedCount">0</span> <span data-i18n="items">items</span></div>
            <div class="d-flex flex-wrap gap-2">
                <div class="btn-group">
                    <button class="btn btn-success btn-sm" onclick="bulkUpdate({status:'returned'})" data-i18n="bulk_return">Return</button>
                    <button class="btn btn-danger btn-sm" onclick="bulkUpdate({status:'lost'})" data-i18n="bulk_lost">Lost</button>
                </div>
                <div class="btn-group">
                    <button class="btn btn-info btn-sm text-white" onclick="bulkUpdate({is_empty:1})" data-i18n="bulk_empty">Empty</button>
                    <button class="btn btn-warning btn-sm text-white" onclick="bulkUpdate({is_empty:0})" data-i18n="bulk_full">Full</button>
                </div>
                <button class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#bulkDateModal" data-i18n="bulk_date">Date</button>
                <button class="btn btn-outline-danger btn-sm" onclick="bulkDelete()"><i class="bi bi-trash"></i></button>
                <button class="btn btn-secondary btn-sm" onclick="clearSelection()">X</button>
            </div>
        </div>
    </div>
</div>

<!-- Bulk Date Modal -->
<div class="modal fade" id="bulkDateModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content">
            <div class="modal-header"><h5 class="modal-title" data-i18n="change_date">Change Date</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body"><input type="date" class="form-control" id="bulkInputDate"></div>
            <div class="modal-footer"><button class="btn btn-primary w-100" onclick="applyBulkDate()" data-i18n="apply_selected">Apply to Selected</button></div>
        </div>
    </div>
</div>

<!-- Add Modal -->
<div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header"><h5 class="modal-title" data-i18n="log_items">Log Items</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <ul class="nav nav-pills nav-fill mb-3">
                    <li class="nav-item">
                        <button class="nav-link active" id="tab-purchase" type="button" onclick="setOrigin('purchase')" data-i18n="purchase">Purchase</button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" id="tab-found" type="button" onclick="setOrigin('found')" data-i18n="found">Found</button>
                    </li>
                </ul>
                <input type="hidden" id="inputOrigin" value="purchase">
                <div class="mb-3"><label class="form-label" data-i18n="bulk_date">Date</label><input type="date" class="form-control" id="inputDate"></div>
                <div class="mb-3"><label class="form-label" data-i18n="type">Type</label><select class="form-select" id="inputType"></select></div>
                <div class="row">
                    <div class="col-6 mb-3"><label class="form-label" data-i18n="quantity">Quantity</label><input type="number" min="1" class="form-control" id="inputQuantity" value="1"></div>
                    <div class="col-6 mb-3"><label class="form-label" data-i18n="unit_value">Unit Value</label><div class="form-control bg-light" id="displayPrice">0.00 PLN</div></div>
                </div>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal" data-i18n="cancel">Cancel</button><button type="button" class="btn btn-primary" onclick="logTransaction()" data-i18n="save">Save</button></div>
        </div>
    </div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header"><h5 class="modal-title" data-i18n="edit_record">Edit Record</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <input type="hidden" id="editId">
                <div class="mb-3"><label class="form-label" data-i18n="bulk_date">Date</label><input type="date" class="form-control" id="editDate"></div>
                <div class="mb-3"><label class="form-label" data-i18n="purchase">Origin</label><select class="form-select" id="editOrigin"><option value="purchase" data-i18n="purchase">Purchase</option><option value="found" data-i18n="found">Found</option></select></div>
                <div class="mb-3"><label class="form-label" data-i18n="type">Type</label><select class="form-select" id="editType"></select></div>
                <div class="mb-3"><label class="form-label" data-i18n="amount">Amount</label><input type="number" step="0.01" class="form-control" id="editAmount"></div>
            </div>
            <div class="modal-footer d-flex justify-content-between"><button class="btn btn-outline-danger" onclick="deleteRecord()" data-i18n="delete">Delete</button><button class="btn btn-primary" onclick="saveEdit()" data-i18n="save">Save</button></div>
        </div>
    </div>
</div>

<!-- History Modal -->
<div class="modal fade" id="historyModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" data-i18n="history_title">History</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0"><div class="table-responsive"><table class="table table-striped mb-0"><thead class="table-light"><tr><th class="ps-3" data-i18n="type">Item</th><th data-i18n="status">Status</th><th data-i18n="bought">Bought</th><th data-i18n="bulk_return">Return</th><th class="text-end pe-3" data-i18n="amount">Amount</th></tr></thead><tbody id="history-list"></tbody></table></div></div>
            <div class="modal-footer justify-content-between">
                <a href="api.php?action=export" class="btn btn-outline-primary" target="_blank"><i class="bi bi-download"></i> <span data-i18n="export_csv">Export CSV</span></a>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" data-i18n="cancel">Close</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="app.js"></script>
</body>
</html>
