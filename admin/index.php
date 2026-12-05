<?php
/**
 * RedValley Fashion - Complete Store Management ERP & Admin Dashboard
 * Modules: Executive Dashboard, Sell & Enquiries, Product Inventory, Customer Details,
 *          Vendor Details, Purchase (Stock Inward), and Ledger (Khata Book).
 */
session_start();
if (empty($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

$adminName = $_SESSION['admin_name'] ?? 'Store Administrator';
$adminUser = $_SESSION['admin_user'] ?? 'admin';
$adminRole = $_SESSION['admin_role'] ?? 'Super Admin';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Store Management ERP & Admin Panel | RedValley Fashion</title>
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800;900&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Admin Panel CSS -->
    <link rel="stylesheet" href="assets/admin.css?v=8.0">
</head>
<body>

    <!-- LEFT SIDEBAR -->
    <aside class="admin-sidebar" id="adminSidebar">
        <div class="sidebar-header">
            <div class="sidebar-logo">
                <img src="../redvalley_logo.png" alt="RedValley" style="width:100%; height:100%; object-fit:contain; border-radius:12px;">
            </div>
            <div class="sidebar-brand">
                <h3>RedValley</h3>
                <span>ERP &bull; STORE HQ</span>
            </div>
        </div>

        <nav class="sidebar-nav">
            <!-- MAIN / OVERVIEW -->
            <div class="sidebar-section-title">
                <i class="fa-solid fa-gauge-high"></i>
                <span>Overview</span>
            </div>
            <button class="nav-item-btn active" id="nav-dashboard" onclick="switchAdminTab('dashboard')">
                <i class="fa-solid fa-chart-pie"></i>
                <span>Executive Dashboard</span>
            </button>

            <!-- SALES & ENQUIRIES -->
            <div class="sidebar-section-title">
                <i class="fa-solid fa-headset"></i>
                <span>Sales & Enquiries</span>
            </div>
            <button class="nav-item-btn" id="nav-sales" onclick="switchAdminTab('sales')">
                <i class="fa-solid fa-phone-volume"></i>
                <span>Sell & Enquiries</span>
                <span class="nav-badge-pill" id="navPendingBadge">0</span>
            </button>
            <button class="nav-item-btn" id="nav-customers" onclick="switchAdminTab('customers')">
                <i class="fa-solid fa-users"></i>
                <span>Customer Accounts</span>
            </button>

            <!-- INVENTORY & PROCUREMENT -->
            <div class="sidebar-section-title">
                <i class="fa-solid fa-boxes-stacked"></i>
                <span>Inventory & Supply</span>
            </div>
            <button class="nav-item-btn" id="nav-products" onclick="switchAdminTab('products')">
                <i class="fa-solid fa-shirt"></i>
                <span>Product Inventory</span>
            </button>
            <button class="nav-item-btn" id="nav-purchases" onclick="switchAdminTab('purchases')">
                <i class="fa-solid fa-cart-flatbed"></i>
                <span>Purchases (Stock In)</span>
            </button>
            <button class="nav-item-btn" id="nav-vendors" onclick="switchAdminTab('vendors')">
                <i class="fa-solid fa-industry"></i>
                <span>Vendor / Suppliers</span>
            </button>

            <!-- ACCOUNTS & FINANCE -->
            <div class="sidebar-section-title">
                <i class="fa-solid fa-file-invoice-dollar"></i>
                <span>Accounts & Finance</span>
            </div>
            <button class="nav-item-btn" id="nav-ledger" onclick="state.selectedLedgerPartyKey = null; switchAdminTab('ledger')">
                <i class="fa-solid fa-book-bookmark"></i>
                <span>Accounts Ledger</span>
            </button>

            <!-- WEBSITE MANAGEMENT (CMS) -->
            <div class="sidebar-section-title">
                <i class="fa-solid fa-globe"></i>
                <span>Website Management</span>
            </div>
            <button class="nav-item-btn" id="nav-settings" onclick="switchAdminTab('settings')">
                <i class="fa-solid fa-sliders"></i>
                <span>General & Banners</span>
            </button>
            <button class="nav-item-btn" id="nav-hero" onclick="switchAdminTab('hero')">
                <i class="fa-solid fa-images"></i>
                <span>Hero Slider</span>
            </button>
            <button class="nav-item-btn" id="nav-categories" onclick="switchAdminTab('categories')">
                <i class="fa-solid fa-layer-group"></i>
                <span>Categories</span>
            </button>
            <button class="nav-item-btn" id="nav-footer" onclick="switchAdminTab('footer')">
                <i class="fa-solid fa-shoe-prints"></i>
                <span>Footer & Socials</span>
            </button>

            <!-- LIVE STOREFRONT LINK -->
            <div style="margin-top:10px; padding-top:10px; border-top:1px dashed rgba(255,255,255,0.08);">
                <a href="../" target="_blank" class="nav-item-btn" style="text-decoration:none;">
                    <i class="fa-solid fa-store"></i>
                    <span>View Storefront</span>
                    <i class="fa-solid fa-arrow-up-right-from-square" style="margin-left:auto; font-size:0.75rem;"></i>
                </a>
            </div>
        </nav>

        <div class="sidebar-footer">
            <div class="user-profile-badge">
                <div class="avatar-circle"><?= strtoupper(substr($adminName, 0, 1)) ?></div>
                <div class="user-info">
                    <strong><?= htmlspecialchars($adminName) ?></strong>
                    <span><?= htmlspecialchars($adminRole) ?></span>
                </div>
            </div>
            <button class="btn-admin btn-secondary-admin" onclick="handleLogout()" style="width:100%; justify-content:center; color:#f43f5e; border-color:rgba(225,29,72,0.3);">
                <i class="fa-solid fa-arrow-right-from-bracket"></i> Logout
            </button>
        </div>
    </aside>

    <!-- MAIN DASHBOARD CONTENT -->
    <main class="admin-main-wrap">
        
        <!-- TOPBAR -->
        <header class="admin-topbar">
            <div class="topbar-left">
                <h1 id="pageTitleHeading">RedValley Command Center</h1>
                <p id="pageSubtitleHeading">Store overview, sales enquiries, inventory, vendors & financial ledger</p>
            </div>
            <div class="topbar-right">
                <button class="btn-admin btn-secondary-admin" onclick="loadAllERPData()" title="Refresh live data">
                    <i class="fa-solid fa-rotate"></i> Refresh Data
                </button>
                <button class="btn-admin btn-primary-admin" onclick="openAddProductModal()">
                    <i class="fa-solid fa-plus"></i> New Product
                </button>
                <button class="btn-admin" style="background:#25d366; color:#fff;" onclick="openAddEnquiryModal()">
                    <i class="fa-solid fa-receipt"></i> Direct Sale / Lead
                </button>
            </div>
        </header>

        <!-- ==================================================================== -->
        <!-- TAB 1: EXECUTIVE DASHBOARD (Replaces the old GPS Radar with Business Metrics) -->
        <!-- ==================================================================== -->
        <div class="admin-tab-pane" id="tab-dashboard">
            <!-- 6 FINANCIAL & INVENTORY KPI CARDS -->
            <section class="metrics-grid metrics-grid-6">
                <div class="stat-card" onclick="switchAdminTab('sales')" style="cursor:pointer;" title="View all sales">
                    <div class="stat-info">
                        <span>Total Sales</span>
                        <h2 id="metricRevenue">₹0</h2>
                        <div class="stat-subtext text-green"><i class="fa-solid fa-arrow-trend-up"></i> Gross Orders</div>
                    </div>
                    <div class="stat-icon-wrap icon-revenue">
                        <i class="fa-solid fa-indian-rupee-sign"></i>
                    </div>
                </div>

                <div class="stat-card" onclick="switchAdminTab('purchases')" style="cursor:pointer;" title="View all purchases">
                    <div class="stat-info">
                        <span>Total Purchases</span>
                        <h2 id="metricPurchases">₹0</h2>
                        <div class="stat-subtext" style="color:#60a5fa;"><i class="fa-solid fa-cart-flatbed"></i> Stock Inward</div>
                    </div>
                    <div class="stat-icon-wrap" style="background:rgba(59,130,246,0.15); color:#3b82f6;">
                        <i class="fa-solid fa-boxes-packing"></i>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-info">
                        <span>Gross Margin</span>
                        <h2 id="metricProfit">₹0</h2>
                        <div class="stat-subtext text-green"><i class="fa-solid fa-chart-line"></i> Est. Profit</div>
                    </div>
                    <div class="stat-icon-wrap" style="background:rgba(16,185,129,0.15); color:#10b981;">
                        <i class="fa-solid fa-sack-dollar"></i>
                    </div>
                </div>

                <div class="stat-card" onclick="switchAdminTab('sales')" style="cursor:pointer;" title="Pending customer enquiries to call">
                    <div class="stat-info">
                        <span>Pending Enquiries</span>
                        <h2 id="metricPendingEnquiries">0</h2>
                        <div class="stat-subtext" style="color:#f59e0b;"><i class="fa-solid fa-phone"></i> Require Calling</div>
                    </div>
                    <div class="stat-icon-wrap icon-orders" style="background:rgba(245,158,11,0.15); color:#f59e0b;">
                        <i class="fa-solid fa-headset"></i>
                    </div>
                </div>

                <div class="stat-card" onclick="switchAdminTab('customers')" style="cursor:pointer;" title="Customer balance due">
                    <div class="stat-info">
                        <span>Accounts Receivable</span>
                        <h2 id="metricCustomerDue">₹0</h2>
                        <div class="stat-subtext" style="color:#fbbf24;"><i class="fa-solid fa-hand-holding-dollar"></i> Receivables Due</div>
                    </div>
                    <div class="stat-icon-wrap" style="background:rgba(251,191,36,0.15); color:#fbbf24;">
                        <i class="fa-solid fa-user-clock"></i>
                    </div>
                </div>

                <div class="stat-card" onclick="switchAdminTab('vendors')" style="cursor:pointer;" title="Vendor balance due">
                    <div class="stat-info">
                        <span>Accounts Payable</span>
                        <h2 id="metricVendorDue">₹0</h2>
                        <div class="stat-subtext" style="color:#f43f5e;"><i class="fa-solid fa-building-columns"></i> Payable to Suppliers</div>
                    </div>
                    <div class="stat-icon-wrap" style="background:rgba(244,63,94,0.15); color:#f43f5e;">
                        <i class="fa-solid fa-money-bill-transfer"></i>
                    </div>
                </div>
            </section>

            <!-- DASHBOARD DUAL COLUMN (Urgent Enquiries + Low Stock Alert) -->
            <div class="dashboard-dual-grid">
                <!-- Urgent Customer Enquiries to Call -->
                <section class="content-card">
                    <div class="card-header-flex">
                        <div>
                            <h3><i class="fa-solid fa-bolt text-rose"></i> Urgent Order Enquiries (To Contact)</h3>
                            <p style="font-size:0.75rem; color:#94a3b8;">Direct website leads & WhatsApp orders</p>
                        </div>
                        <button class="btn-admin btn-secondary-admin" onclick="switchAdminTab('sales')" style="font-size:0.75rem;">
                            View All Enquiries &rarr;
                        </button>
                    </div>

                    <div class="table-responsive">
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th>Ref / Time</th>
                                    <th>Customer & Phone</th>
                                    <th>Requested Item</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody id="dashRecentEnquiriesBody">
                                <tr><td colspan="6" style="text-align:center; padding:20px; color:#64748b;">Loading recent enquiries...</td></tr>
                            </tbody>
                        </table>
                    </div>
                </section>

                <!-- Low Stock & Critical Inventory Alerts -->
                <section class="content-card">
                    <div class="card-header-flex">
                        <div>
                            <h3><i class="fa-solid fa-triangle-exclamation text-amber"></i> Inventory Alerts</h3>
                            <p style="font-size:0.75rem; color:#94a3b8;">Items with 5 or fewer units in stock</p>
                        </div>
                        <button class="btn-admin btn-secondary-admin" onclick="switchAdminTab('products')" style="font-size:0.75rem;">
                            Manage Inventory &rarr;
                        </button>
                    </div>

                    <div class="table-responsive">
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th>Style</th>
                                    <th>Category</th>
                                    <th>Stock Left</th>
                                    <th>Selling Price</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody id="dashLowStockBody">
                                <tr><td colspan="5" style="text-align:center; padding:20px; color:#64748b;">Checking inventory levels...</td></tr>
                            </tbody>
                        </table>
                    </div>
                </section>
            </div>
        </div>

        <!-- ==================================================================== -->
        <!-- TAB 2: SELL & ENQUIRIES MANAGEMENT -->
        <!-- ==================================================================== -->
        <div class="admin-tab-pane" id="tab-sales" style="display:none;">
            <section class="content-card">
                <div class="card-header-flex">
                    <div>
                        <h3>Customer Order Enquiries & Sales Pipeline</h3>
                        <p style="font-size:0.75rem; color:#94a3b8;">Click customer number to call or message directly on WhatsApp</p>
                    </div>
                    <div class="table-controls">
                        <input type="text" id="salesSearchInput" class="search-input-admin" placeholder="Search customer, phone, product, city...">
                        <select id="salesStatusFilter" class="select-admin">
                            <option value="all">All Enquiries & Sales</option>
                            <option value="New Enquiry">New Enquiry (Urgent)</option>
                            <option value="Contacted">Contacted</option>
                            <option value="Order Confirmed">Order Confirmed</option>
                            <option value="Dispatched">Dispatched</option>
                            <option value="Delivered">Delivered</option>
                            <option value="Cancelled">Cancelled</option>
                        </select>
                        <button class="btn-admin btn-primary-admin" onclick="openAddEnquiryModal()">
                            <i class="fa-solid fa-plus"></i> New Manual Sale
                        </button>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Enquiry Ref</th>
                                <th>Customer Details</th>
                                <th>Item & Size</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Payment</th>
                                <th>Direct Actions</th>
                            </tr>
                        </thead>
                        <tbody id="enquiriesTableBody">
                            <tr><td colspan="7" style="text-align:center; padding:24px;">Loading enquiries...</td></tr>
                        </tbody>
                    </table>
                </div>
            </section>
        </div>

        <!-- ==================================================================== -->
        <!-- TAB 3: PRODUCT INVENTORY & STOCK -->
        <!-- ==================================================================== -->
        <div class="admin-tab-pane" id="tab-products" style="display:none;">
            <section class="content-card">
                <div class="card-header-flex">
                    <div>
                        <h3>Product Inventory & Profit Tracking</h3>
                        <p style="font-size:0.75rem; color:#94a3b8;">Track Cost Price vs Selling Price, stock levels & vendor supplies</p>
                    </div>
                    <div class="table-controls">
                        <input type="text" id="productSearchInput" class="search-input-admin" placeholder="Search SKU, title, material, colour...">
                        <select id="productCategoryFilter" class="select-admin">
                            <option value="all">All Categories</option>
                            <option value="track-pants">Fleece &amp; Cotton Lowers</option>
                            <option value="lycra-lowers">Lycra &amp; Gym Tracks</option>
                            <option value="cargo">Cargo Track Pants</option>
                            <option value="shorts">Men's Sports Shorts</option>
                        </select>
                        <button class="btn-admin btn-primary-admin" onclick="openAddProductModal()">
                            <i class="fa-solid fa-plus"></i> Add New Product
                        </button>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Product Details</th>
                                <th>Category</th>
                                <th>Cost Price</th>
                                <th>Selling Price</th>
                                <th>Margin / Unit</th>
                                <th>Stock Available</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="productsTableBody">
                            <tr><td colspan="7" style="text-align:center; padding:24px;">Loading product inventory...</td></tr>
                        </tbody>
                    </table>
                </div>
            </section>
        </div>

        <!-- ==================================================================== -->
        <!-- TAB 4: CUSTOMER DETAILS DIRECTORY -->
        <!-- ==================================================================== -->
        <div class="admin-tab-pane" id="tab-customers" style="display:none;">
            <section class="content-card">
                <div class="card-header-flex">
                    <div>
                        <h3>Customer Directory & Khata Balances</h3>
                        <p style="font-size:0.75rem; color:#94a3b8;">All customer profiles, order counts, total spent & outstanding dues</p>
                    </div>
                    <div class="table-controls">
                        <input type="text" id="customerSearchInput" class="search-input-admin" placeholder="Search customer, mobile, city...">
                        <button class="btn-admin btn-primary-admin" onclick="openAddCustomerModal()">
                            <i class="fa-solid fa-user-plus"></i> Add Customer
                        </button>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Customer Name</th>
                                <th>Mobile & Contact</th>
                                <th>City / Address</th>
                                <th>Total Orders</th>
                                <th>Total Purchases</th>
                                <th>Balance Due (Udhaar)</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="customersTableBody">
                            <tr><td colspan="7" style="text-align:center; padding:24px;">Loading customers...</td></tr>
                        </tbody>
                    </table>
                </div>
            </section>
        </div>

        <!-- ==================================================================== -->
        <!-- TAB 5: VENDOR / SUPPLIER MANAGEMENT -->
        <!-- ==================================================================== -->
        <div class="admin-tab-pane" id="tab-vendors" style="display:none;">
            <section class="content-card">
                <div class="card-header-flex">
                    <div>
                        <h3>Vendor & Fabric Supplier Directory</h3>
                        <p style="font-size:0.75rem; color:#94a3b8;">Mills, wholesale suppliers, weavers, and balance to pay</p>
                    </div>
                    <div class="table-controls">
                        <input type="text" id="vendorSearchInput" class="search-input-admin" placeholder="Search vendor, mill, phone, city...">
                        <button class="btn-admin btn-primary-admin" onclick="openAddVendorModal()">
                            <i class="fa-solid fa-plus"></i> Add Vendor
                        </button>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Vendor / Company</th>
                                <th>Contact & Phone</th>
                                <th>City / Mandi</th>
                                <th>GSTIN</th>
                                <th>Total Purchased</th>
                                <th>Outstanding Payable</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="vendorsTableBody">
                            <tr><td colspan="7" style="text-align:center; padding:24px;">Loading vendors...</td></tr>
                        </tbody>
                    </table>
                </div>
            </section>
        </div>

        <!-- ==================================================================== -->
        <!-- TAB 6: PURCHASES (STOCK INWARD BILLS) -->
        <!-- ==================================================================== -->
        <div class="admin-tab-pane" id="tab-purchases" style="display:none;">
            <section class="content-card">
                <div class="card-header-flex">
                    <div>
                        <h3>Purchase Bills & Stock Inward Record</h3>
                        <p style="font-size:0.75rem; color:#94a3b8;">Record wholesale bills from Surat, Jaipur, Lucknow & update stock</p>
                    </div>
                    <div class="table-controls">
                        <input type="text" id="purchaseSearchInput" class="search-input-admin" placeholder="Search bill no, vendor, items...">
                        <select id="purchaseVendorFilter" class="select-admin">
                            <option value="0">All Vendors</option>
                        </select>
                        <button class="btn-admin btn-primary-admin" onclick="openAddPurchaseModal()">
                            <i class="fa-solid fa-cart-plus"></i> Record Purchase Bill
                        </button>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Invoice / Bill No</th>
                                <th>Vendor Name</th>
                                <th>Date</th>
                                <th>Items / Description</th>
                                <th>Total Bill</th>
                                <th>Paid</th>
                                <th>Balance Due</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="purchasesTableBody">
                            <tr><td colspan="9" style="text-align:center; padding:24px;">Loading purchase bills...</td></tr>
                        </tbody>
                    </table>
                </div>
            </section>
        </div>

        <!-- ==================================================================== -->
        <!-- TAB 7: FINANCIAL & GENERAL LEDGER (PARTY SUMMARY + CHRONOLOGICAL VIEW) -->
        <!-- ==================================================================== -->
        <div class="admin-tab-pane" id="tab-ledger" style="display:none;">
            <!-- VIEW A: MAIN PARTY SUMMARY (ONE LATEST TRANSACTION PER CUSTOMER/VENDOR) -->
            <section class="content-card" id="ledgerSummaryView">
                <div class="card-header-flex">
                    <div>
                        <h3>RedValley Accounts & General Ledger</h3>
                        <p style="font-size:0.75rem; color:#94a3b8;">Latest transaction summary per Customer &amp; Vendor &bull; Click <strong>View Ledger</strong> for full Old-to-New statement</p>
                    </div>
                    <div class="table-controls">
                        <input type="text" id="ledgerSearchInput" class="search-input-admin" placeholder="Search customer, vendor, phone, ref...">
                        <select id="ledgerPartyTypeFilter" class="select-admin">
                            <option value="all">All Parties (Customers & Vendors)</option>
                            <option value="customer">Customers Only</option>
                            <option value="vendor">Vendors Only</option>
                        </select>
                        <button class="btn-admin btn-primary-admin" onclick="openAddLedgerModal()">
                            <i class="fa-solid fa-money-bill-transfer"></i> Record Payment Transaction
                        </button>
                    </div>
                </div>

                <!-- Ledger Quick Totals Bar -->
                <div class="ledger-summary-strip">
                    <div class="ledger-metric-box">
                        <span>Total Debit (Receivable / Paid)</span>
                        <h4 id="ledgerTotalDebit" class="text-green">₹0</h4>
                    </div>
                    <div class="ledger-metric-box">
                        <span>Total Credit (Payable / Received)</span>
                        <h4 id="ledgerTotalCredit" class="text-rose">₹0</h4>
                    </div>
                    <div class="ledger-metric-box">
                        <span>Net Balance</span>
                        <h4 id="ledgerNetBalance">₹0</h4>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Latest Date</th>
                                <th>Party Name</th>
                                <th>Account Type</th>
                                <th>Latest Transaction</th>
                                <th>Current Balance</th>
                                <th>Latest Ref / Note</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="ledgerTableBody">
                            <tr><td colspan="7" style="text-align:center; padding:24px;">Loading ledger accounts...</td></tr>
                        </tbody>
                    </table>
                </div>
            </section>

            <!-- VIEW B: SPECIFIC CUSTOMER / VENDOR CHRONOLOGICAL LEDGER (OLDEST TO NEWEST) -->
            <section class="content-card" id="ledgerPartyDetailView" style="display:none;">
                <div class="card-header-flex" style="border-bottom:1px solid var(--border); padding-bottom:16px; margin-bottom:18px;">
                    <div style="display:flex; align-items:flex-start; gap:14px; flex-wrap:wrap;">
                        <button class="btn-admin btn-secondary-admin" onclick="closePartyLedger()" title="Back to All Parties Summary">
                            <i class="fa-solid fa-arrow-left"></i> Back to Ledger
                        </button>
                        <div>
                            <div style="display:flex; align-items:center; gap:10px; flex-wrap:wrap;">
                                <h3 id="partyLedgerNameHeading" style="margin:0;">Party Name</h3>
                                <span id="partyLedgerTypeBadge" style="font-size:0.72rem; padding:2px 8px; border-radius:4px; font-weight:700;">Account</span>
                            </div>
                            <p id="partyLedgerMetaInfo" style="font-size:0.76rem; color:#94a3b8; margin-top:4px;">
                                Complete chronological statement (Oldest to Newest)
                            </p>
                        </div>
                    </div>
                    <div class="table-controls">
                        <a id="partyLedgerWhatsAppBtn" href="#" target="_blank" class="btn-admin" style="background:#25d366; color:#fff;">
                            <i class="fa-brands fa-whatsapp"></i> WhatsApp Statement
                        </a>
                        <button class="btn-admin btn-secondary-admin" onclick="printPartyLedgerStatement()">
                            <i class="fa-solid fa-print"></i> Print Ledger
                        </button>
                        <button class="btn-admin btn-primary-admin" onclick="openRecordForSelectedParty()">
                            <i class="fa-solid fa-plus"></i> Record Entry
                        </button>
                    </div>
                </div>

                <!-- Party Quick Totals Bar -->
                <div class="ledger-summary-strip" style="grid-template-columns: repeat(auto-fit, minmax(170px, 1fr));">
                    <div class="ledger-metric-box">
                        <span>Total Debit (+)</span>
                        <h4 id="partyLedgerTotalDebit" class="text-green">₹0</h4>
                    </div>
                    <div class="ledger-metric-box">
                        <span>Total Credit (-)</span>
                        <h4 id="partyLedgerTotalCredit" class="text-rose">₹0</h4>
                    </div>
                    <div class="ledger-metric-box">
                        <span>Current Outstanding Balance</span>
                        <h4 id="partyLedgerNetBalance">₹0</h4>
                    </div>
                    <div class="ledger-metric-box">
                        <span>Total Entries</span>
                        <h4 id="partyLedgerTxCount" style="color:#fff;">0</h4>
                    </div>
                </div>

                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:10px; font-size:0.76rem; color:#94a3b8;">
                    <span><i class="fa-solid fa-arrow-down-short-wide" style="color:#10b981;"></i> Order: <strong>Oldest to Newest</strong> (Chronological Statement)</span>
                </div>

                <div class="table-responsive">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th style="width:48px;">#</th>
                                <th>Date</th>
                                <th>Transaction Type</th>
                                <th>Debit (+)</th>
                                <th>Credit (-)</th>
                                <th>Balance</th>
                                <th>Reference / Description</th>
                                <th>Voucher</th>
                            </tr>
                        </thead>
                        <tbody id="partyLedgerTableBody">
                            <tr><td colspan="8" style="text-align:center; padding:24px;">Loading statement...</td></tr>
                        </tbody>
                    </table>
                </div>

                <!-- Hidden Printable Area for Full Party Ledger Statement -->
                <div id="partyLedgerPrintArea" style="display:none;"></div>
            </section>
        </div>

        <!-- ==================================================================== -->
        <!-- TAB 8: CATEGORIES MANAGEMENT -->
        <!-- ==================================================================== -->
        <div class="admin-tab-pane" id="tab-categories" style="display:none;">
            <section class="content-card">
                <div class="card-header-flex">
                    <div>
                        <h3>Product Categories Management</h3>
                        <p style="font-size:0.75rem; color:#94a3b8;">Manage storefront category collections, circular highlights, badges, and sort orders</p>
                    </div>
                    <div class="table-controls">
                        <button class="btn-admin btn-primary-admin" onclick="openAddCategoryModal()">
                            <i class="fa-solid fa-plus"></i> Add New Category
                        </button>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Category Details</th>
                                <th>Slug / Filter Key</th>
                                <th>Offer Tag</th>
                                <th>Badge Pill</th>
                                <th>Sort Order</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="categoriesTableBody">
                            <tr><td colspan="7" style="text-align:center; padding:24px;">Loading categories...</td></tr>
                        </tbody>
                    </table>
                </div>
            </section>
        </div>

        <!-- ==================================================================== -->
        <!-- TAB 8B: HERO SECTION SLIDER MANAGEMENT -->
        <!-- ==================================================================== -->
        <div class="admin-tab-pane" id="tab-hero" style="display:none;">
            <section class="content-card">
                <div class="card-header-flex">
                    <div>
                        <h3>Hero Section & Carousel Management</h3>
                        <p style="font-size:0.75rem; color:#94a3b8;">Manage Slider 1, Slider 2, headlines, badges, background images, buttons & active toggles</p>
                    </div>
                    <div class="table-controls">
                        <button class="btn-admin btn-primary-admin" onclick="openAddHeroSlideModal()">
                            <i class="fa-solid fa-plus"></i> Add New Slide
                        </button>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Slide Preview</th>
                                <th>Badge & Headline</th>
                                <th>Description</th>
                                <th>CTA Buttons</th>
                                <th>Order</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="heroSlidesTableBody">
                            <tr><td colspan="7" style="text-align:center; padding:24px;">Loading hero slides...</td></tr>
                        </tbody>
                    </table>
                </div>
            </section>
        </div>

        <!-- ==================================================================== -->
        <!-- TAB 8C: FOOTER & SOCIAL MEDIA MANAGEMENT -->
        <!-- ==================================================================== -->
        <div class="admin-tab-pane" id="tab-footer" style="display:none;">
            <section class="content-card">
                <div class="card-header-flex">
                    <div>
                        <h3>Footer & Social Media Management</h3>
                        <p style="font-size:0.75rem; color:#94a3b8;">Manage footer brand description, customer support hours, social links, and copyright text</p>
                    </div>
                    <div>
                        <button type="button" class="btn-admin btn-primary-admin" onclick="document.getElementById('footerSettingsForm').requestSubmit()">
                            <i class="fa-solid fa-floppy-disk"></i> Save Footer Settings
                        </button>
                    </div>
                </div>

                <form id="footerSettingsForm" onsubmit="saveFooterSettings(event)">
                    <div class="settings-grid">
                        
                        <!-- CARD 1: FOOTER BIO & WORKING HOURS -->
                        <div class="settings-card">
                            <div class="settings-card-title">
                                <i class="fa-solid fa-shoe-prints text-rose"></i> 1. Brand Bio & Support Hours
                            </div>

                            <div class="form-control-admin">
                                <label>Footer Brand Bio / Description *</label>
                                <textarea id="setFootBio" name="footer_bio" rows="3" placeholder="RedValley Fashion brings you modern, trendsetting ethnic and contemporary fashion. Built with love in India, crafted for the global Indian." required></textarea>
                            </div>

                            <div class="form-control-admin">
                                <label>Customer Support Working Hours / Timing *</label>
                                <input type="text" id="setFootTiming" name="footer_timing" placeholder="Mon - Sat: 9:00 AM - 8:00 PM" required>
                            </div>
                        </div>

                        <!-- CARD 2: SOCIAL MEDIA PLATFORMS -->
                        <div class="settings-card">
                            <div class="settings-card-title">
                                <i class="fa-solid fa-share-nodes text-green"></i> 2. Social Media Icon Links
                            </div>

                            <div class="form-grid-2">
                                <div class="form-control-admin">
                                    <label><i class="fa-brands fa-instagram text-rose"></i> Instagram Profile URL</label>
                                    <input type="url" id="setFootInstagram" name="social_instagram" placeholder="https://instagram.com/redvalley_fashion">
                                </div>
                                <div class="form-control-admin">
                                    <label><i class="fa-brands fa-facebook" style="color:#1877f2;"></i> Facebook Page URL</label>
                                    <input type="url" id="setFootFacebook" name="social_facebook" placeholder="https://facebook.com/redvalleyfashion">
                                </div>
                            </div>

                            <div class="form-grid-2">
                                <div class="form-control-admin">
                                    <label><i class="fa-brands fa-pinterest text-rose"></i> Pinterest Profile URL</label>
                                    <input type="url" id="setFootPinterest" name="social_pinterest" placeholder="https://pinterest.com/redvalleyfashion">
                                </div>
                                <div class="form-control-admin">
                                    <label><i class="fa-brands fa-whatsapp text-green"></i> WhatsApp Direct Link</label>
                                    <input type="url" id="setFootWhatsApp" name="social_whatsapp" placeholder="https://wa.me/919935904494">
                                </div>
                            </div>

                            <div class="form-grid-2">
                                <div class="form-control-admin">
                                    <label><i class="fa-brands fa-youtube" style="color:#ff0000;"></i> YouTube Channel URL</label>
                                    <input type="url" id="setFootYouTube" name="social_youtube" placeholder="https://youtube.com/@redvalleyfashion">
                                </div>
                                <div class="form-control-admin">
                                    <label><i class="fa-brands fa-x-twitter"></i> Twitter / X Profile URL</label>
                                    <input type="url" id="setFootTwitter" name="social_twitter" placeholder="https://x.com/redvalley">
                                </div>
                            </div>
                        </div>

                        <!-- CARD 3: FOOTER COLLECTIONS LINKS -->
                        <div class="settings-card" style="grid-column: 1 / -1;">
                            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px; flex-wrap:wrap; gap:10px;">
                                <div class="settings-card-title" style="margin-bottom:0; padding-bottom:0; border-bottom:none;">
                                    <i class="fa-solid fa-list-check text-rose"></i> 3. Storefront Footer "Collections" Links
                                </div>
                                <button type="button" class="btn-admin btn-primary-admin" onclick="openAddFooterCollectionModal()" style="padding:6px 14px; font-size:0.78rem;">
                                    <i class="fa-solid fa-plus"></i> Add New Collection Link
                                </button>
                            </div>
                            <p style="font-size:0.75rem; color:#94a3b8; margin-bottom:14px;">Manage the category links shown under the "Collections" column in the storefront footer. You can link them directly to any product category or custom filter.</p>

                            <div class="table-responsive">
                                <table class="admin-table">
                                    <thead>
                                        <tr>
                                            <th>Collection Title</th>
                                            <th>Target Category Slug</th>
                                            <th>Link URL</th>
                                            <th>Sort Order</th>
                                            <th>Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody id="footerCollectionsTableBody">
                                        <tr><td colspan="6" style="text-align:center; padding:20px;">Loading collections...</td></tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- CARD 4: COPYRIGHT NOTICE -->
                        <div class="settings-card" style="grid-column: 1 / -1;">
                            <div class="settings-card-title">
                                <i class="fa-solid fa-copyright text-gold"></i> 4. Copyright Notice & Legal Line
                            </div>

                            <div class="form-control-admin">
                                <label>Copyright Text (Displayed at bottom of storefront)</label>
                                <textarea id="setFootCopyright" name="copyright_text" rows="2" placeholder="© 2026 RedValley Fashion. All Rights Reserved. Products proudly listed on RedValleyFashion.com, Amazon.in & Flipkart.com."></textarea>
                            </div>
                        </div>

                    </div>

                    <div style="display:flex; justify-content:flex-end; gap:12px; margin-top:24px;">
                        <button type="submit" class="btn-admin btn-primary-admin" style="padding:12px 24px; font-size:0.95rem;">
                            <i class="fa-solid fa-floppy-disk"></i> Save & Publish Footer Settings
                        </button>
                    </div>
                </form>
            </section>
        </div>

        <!-- ==================================================================== -->
        <!-- TAB 9: WEBSITE MANAGEMENT & SETTINGS (CMS) -->
        <!-- ==================================================================== -->
        <div class="admin-tab-pane" id="tab-settings" style="display:none;">
            <section class="content-card">
                <div class="card-header-flex">
                    <div>
                        <h3>Website Content & Store Configuration</h3>
                        <p style="font-size:0.75rem; color:#94a3b8;">Change Logo, Store Name, WhatsApp, Phone, Email, Address, Banners, and Coupons</p>
                    </div>
                    <div>
                        <button type="button" class="btn-admin btn-primary-admin" onclick="document.getElementById('siteSettingsForm').requestSubmit()">
                            <i class="fa-solid fa-floppy-disk"></i> Save & Publish Changes
                        </button>
                    </div>
                </div>

                <form id="siteSettingsForm" onsubmit="saveSettings(event)" enctype="multipart/form-data">
                    <div class="settings-grid">
                        
                        <!-- CARD 1: BRAND IDENTITY & LOGO -->
                        <div class="settings-card">
                            <div class="settings-card-title">
                                <i class="fa-solid fa-gem text-rose"></i> 1. Brand Identity & Official Logo
                            </div>

                            <div class="logo-upload-wrap">
                                <div class="logo-preview-box">
                                    <img id="settingsLogoPreview" src="../redvalley_logo.png" alt="Current Logo">
                                </div>
                                <div style="flex:1;">
                                    <label style="font-size:0.75rem; color:#94a3b8; display:block; margin-bottom:4px;">Upload New Logo (PNG, JPG, SVG, WebP):</label>
                                    <input type="file" id="setLogoFile" name="logo_file" accept="image/*" onchange="previewLogoFile(this)" style="font-size:0.78rem;">
                                    <input type="hidden" id="setLogoUrl" name="logo_url" value="redvalley_logo.png">
                                </div>
                            </div>

                            <div class="form-grid-2">
                                <div class="form-control-admin">
                                    <label>Store Brand Name *</label>
                                    <input type="text" id="setStoreName" name="store_name" placeholder="RedValley" required>
                                </div>
                                <div class="form-control-admin">
                                    <label>Tagline / Subtext</label>
                                    <input type="text" id="setTagline" name="tagline" placeholder="FASHION • INDIA">
                                </div>
                            </div>
                        </div>

                        <!-- CARD 2: DIRECT CONTACT & ADDRESS -->
                        <div class="settings-card">
                            <div class="settings-card-title">
                                <i class="fa-solid fa-phone-volume text-green"></i> 2. Direct Contact & Address
                            </div>

                            <div class="form-grid-2">
                                <div class="form-control-admin">
                                    <label>WhatsApp Number (For Orders & Chat) *</label>
                                    <input type="tel" id="setWhatsApp" name="whatsapp_number" placeholder="9935904494" required>
                                </div>
                                <div class="form-control-admin">
                                    <label>Customer Support Phone *</label>
                                    <input type="tel" id="setPhone" name="phone" placeholder="9935904494" required>
                                </div>
                            </div>

                            <div class="form-control-admin">
                                <label>Support Email Address *</label>
                                <input type="email" id="setEmail" name="email" placeholder="kpyadav755@gmail.com" required>
                            </div>

                            <div class="form-control-admin">
                                <label>Official Store / Warehouse Address *</label>
                                <textarea id="setAddress" name="address" rows="2" placeholder="Plot no 14, shagun vihar colony near Amrai gaon, takrohi bazar, indra nagar lucknow 226028" required></textarea>
                            </div>
                        </div>

                        <!-- CARD 3: TOP TICKER & PROMO OFFERS -->
                        <div class="settings-card">
                            <div class="settings-card-title">
                                <i class="fa-solid fa-ticket text-gold"></i> 3. Announcement Bar, Coupons & Toggles
                            </div>

                            <!-- ACTIVE / INACTIVE TOGGLES -->
                            <div style="background:#0f121d; border:1px solid #262c42; border-radius:10px; padding:14px; margin-bottom:16px;">
                                <div style="font-size:0.75rem; font-weight:700; color:#cbd5e1; text-transform:uppercase; margin-bottom:10px; letter-spacing:0.5px;">
                                    <i class="fa-solid fa-toggle-on text-green"></i> Active / Inactive Visibility Switches
                                </div>
                                
                                <div class="toggle-control">
                                    <label class="toggle-switch">
                                        <input type="checkbox" id="setAnnActive" name="announcement_active" value="1" checked>
                                        <span class="toggle-slider"></span>
                                    </label>
                                    <div>
                                        <strong style="font-size:0.85rem; color:#fff; display:block;">Top Announcement Bar</strong>
                                        <span style="font-size:0.72rem; color:#94a3b8;">Turn OFF to completely hide the top festive offer strip from storefront</span>
                                    </div>
                                </div>

                                <div class="toggle-control">
                                    <label class="toggle-switch">
                                        <input type="checkbox" id="setCouponActive" name="coupon_active" value="1" checked>
                                        <span class="toggle-slider"></span>
                                    </label>
                                    <div>
                                        <strong style="font-size:0.85rem; color:#fff; display:block;">Coupon Promo Pill</strong>
                                        <span style="font-size:0.72rem; color:#94a3b8;">Turn OFF to hide coupon code copy pill from top header</span>
                                    </div>
                                </div>

                                <div class="toggle-control">
                                    <label class="toggle-switch">
                                        <input type="checkbox" id="setFlashActive" name="flash_deal_active" value="1" checked>
                                        <span class="toggle-slider"></span>
                                    </label>
                                    <div>
                                        <strong style="font-size:0.85rem; color:#fff; display:block;">Flash Deal Timer Bar</strong>
                                        <span style="font-size:0.72rem; color:#94a3b8;">Turn OFF to hide the countdown flash deals strip across catalog</span>
                                    </div>
                                </div>
                            </div>

                            <div class="form-grid-2">
                                <div class="form-control-admin">
                                    <label>Top Announcement Badge</label>
                                    <input type="text" id="setAnnBadge" name="announcement_badge" placeholder="FESTIVE MEGA SALE">
                                </div>
                                <div class="form-control-admin">
                                    <label>Primary Coupon Code</label>
                                    <input type="text" id="setPrimaryCoupon" name="primary_coupon" placeholder="REDVALLEY20">
                                </div>
                            </div>

                            <div class="form-control-admin">
                                <label>Top Announcement Bar Message</label>
                                <input type="text" id="setAnnText" name="announcement_text" placeholder="Flat 40% OFF Festive Drops • Also on Amazon Prime & Flipkart Assured with 1-Day Delivery!">
                            </div>

                            <div class="form-control-admin">
                                <label>Coupon Discount Label</label>
                                <input type="text" id="setCouponDiscText" name="coupon_discount_text" placeholder="Flat 20% OFF">
                            </div>
                        </div>

                    </div>

                    <div style="display:flex; justify-content:flex-end; gap:12px; margin-top:24px;">
                        <button type="submit" class="btn-admin btn-primary-admin" id="saveSettingsBtn" style="padding:12px 24px; font-size:0.95rem;">
                            <i class="fa-solid fa-floppy-disk"></i> Save & Publish Changes to Website
                        </button>
                    </div>
                </form>
            </section>
        </div>

    </main>

    <!-- ==================================================================== -->
    <!-- MODALS -->
    <!-- ==================================================================== -->

    <!-- MODAL 1: VIEW & UPDATE ENQUIRY -->
    <div class="admin-modal-overlay" id="enquiryModal">
        <div class="admin-modal-card">
            <button class="modal-close-btn" onclick="closeAdminModal('enquiryModal')"><i class="fa-solid fa-xmark"></i></button>
            <h3 id="modalEnquiryTitle">Order Enquiry Details</h3>

            <div class="modal-details-box" id="enquiryModalInfo">
                <!-- Dynamically filled -->
            </div>

            <form id="enquiryUpdateForm" onsubmit="saveEnquiryUpdate(event)">
                <input type="hidden" id="updateEnquiryId">
                <div class="form-grid-2">
                    <div class="form-control-admin">
                        <label>Update Status</label>
                        <select id="updateEnquiryStatus">
                            <option value="New Enquiry">New Enquiry (Pending Call)</option>
                            <option value="Contacted">Contacted (Called/Messaged)</option>
                            <option value="Order Confirmed">Order Confirmed</option>
                            <option value="Dispatched">Dispatched (Courier/Handover)</option>
                            <option value="Delivered">Delivered</option>
                            <option value="Cancelled">Cancelled</option>
                        </select>
                    </div>
                    <div class="form-control-admin">
                        <label>Payment Status</label>
                        <select id="updateEnquiryPayment">
                            <option value="Unpaid">Unpaid (COD / Pending)</option>
                            <option value="Partial">Partial Advance Paid</option>
                            <option value="Paid">Fully Paid</option>
                        </select>
                    </div>
                </div>

                <div class="form-control-admin">
                    <label>Admin Follow-up Notes</label>
                    <textarea id="updateEnquiryNotes" rows="2" placeholder="Customer requirements, preferred delivery date, call notes..."></textarea>
                </div>

                <div style="display:flex; justify-content:space-between; align-items:center; margin-top:20px;">
                    <a id="enquiryWhatsAppBtn" href="#" target="_blank" class="btn-admin" style="background:#25d366; color:#fff;">
                        <i class="fa-brands fa-whatsapp"></i> Chat on WhatsApp
                    </a>
                    <div style="display:flex; gap:10px;">
                        <button type="button" class="btn-admin btn-secondary-admin" onclick="closeAdminModal('enquiryModal')">Cancel</button>
                        <button type="submit" class="btn-admin btn-primary-admin">Save Update</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL 2: ADD / EDIT PRODUCT -->
    <div class="admin-modal-overlay" id="productModal">
        <div class="admin-modal-card" style="max-width:720px;">
            <button class="modal-close-btn" onclick="closeAdminModal('productModal')"><i class="fa-solid fa-xmark"></i></button>
            <h3 id="productModalTitle">Add New Men's Product</h3>

            <form id="productForm" onsubmit="saveProduct(event)">
                <input type="hidden" id="productIdInput">

                <div class="form-grid-2">
                    <div class="form-control-admin">
                        <label for="prodTitle">Product Title *</label>
                        <input type="text" id="prodTitle" placeholder="e.g. RedValley Fleece Track Pant" required>
                    </div>
                    <div class="form-control-admin">
                        <label for="prodSku">SKU Code *</label>
                        <input type="text" id="prodSku" placeholder="e.g. RVTPH103F" required>
                    </div>
                </div>

                <div class="form-grid-2">
                    <div class="form-control-admin">
                        <label for="prodCategory">Category</label>
                        <select id="prodCategory" required>
                            <option value="track-pants">Fleece &amp; Cotton Lowers</option>
                            <option value="lycra-lowers">Lycra &amp; Gym Tracks</option>
                            <option value="cargo">Cargo Track Pants</option>
                            <option value="shorts">Men's Sports Shorts</option>
                        </select>
                    </div>
                    <div class="form-control-admin">
                        <label for="prodVendor">Supplier / Vendor</label>
                        <select id="prodVendor">
                            <option value="">-- Direct RedValley Workshop --</option>
                        </select>
                    </div>
                </div>

                <div class="form-grid-3">
                    <div class="form-control-admin">
                        <label for="prodCostPrice">Cost / Purchase Price (₹)</label>
                        <input type="number" id="prodCostPrice" placeholder="360" step="1" min="0">
                    </div>
                    <div class="form-control-admin">
                        <label for="prodPrice">Selling Price (₹) *</label>
                        <input type="number" id="prodPrice" placeholder="595" step="1" min="1" required>
                    </div>
                    <div class="form-control-admin">
                        <label for="prodMrp">MRP Price (₹)</label>
                        <input type="number" id="prodMrp" placeholder="1195" step="1" min="1">
                    </div>
                </div>

                <div class="form-grid-3">
                    <div class="form-control-admin">
                        <label for="prodStock">Available Stock *</label>
                        <input type="number" id="prodStock" value="50" min="0" required>
                    </div>
                    <div class="form-control-admin">
                        <label for="prodSizes">Sizes (Comma Separated)</label>
                        <input type="text" id="prodSizes" value="M, L, XL, XXL" placeholder="M, L, XL, XXL">
                    </div>
                    <div class="form-control-admin">
                        <label for="prodColors">Colour Variants (Comma Sep.)</label>
                        <input type="text" id="prodColors" value="Black, Blue" placeholder="Black, Blue, Light Grey">
                    </div>
                </div>

                <div class="form-grid-3">
                    <div class="form-control-admin">
                        <label for="prodFabric">Material / Fabric *</label>
                        <input type="text" id="prodFabric" placeholder="e.g. P.C Fleece 370 GSM">
                    </div>
                    <div class="form-control-admin">
                        <label for="prodWeight">Weight</label>
                        <input type="text" id="prodWeight" placeholder="e.g. 550 g">
                    </div>
                    <div class="form-control-admin">
                        <label for="prodDimensions">Packing Dimension</label>
                        <input type="text" id="prodDimensions" placeholder="e.g. 14 x 16 inch">
                    </div>
                </div>

                <div style="background:rgba(15, 23, 42, 0.55); border:1px solid #262c42; border-radius:10px; padding:14px; margin-bottom:16px;">
                    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:10px; flex-wrap:wrap; gap:8px;">
                        <label style="margin:0; color:#fff; font-weight:700; font-size:0.84rem;">
                            <i class="fa-solid fa-images" style="color:#ff758f;"></i> Product Gallery (Front, Side, Back, Catalog &amp; Extra Photos)
                        </label>
                        <span style="font-size:0.7rem; color:#94a3b8;">Upload 4+ angles &amp; catalog shots for the website modal</span>
                    </div>

                    <!-- 1. Front View (Primary) -->
                    <div class="form-control-admin" style="margin-bottom:10px;">
                        <label for="prodImage">1. Front / Main View Photo *</label>
                        <div style="display:flex; gap:10px; align-items:center; flex-wrap:wrap;">
                            <img id="prodImagePreview" src="../redvalley_logo.png" alt="Front Preview" style="width:46px; height:54px; border-radius:8px; object-fit:cover; border:1px solid #334155; background:#0f121d; flex-shrink:0;">
                            <input type="text" id="prodImage" placeholder="images/products/rvtph103f.jpg or https://..." required style="flex:1; min-width:190px;" oninput="previewAdminProductImg(this.value, 'prodImagePreview')">
                            <label class="btn-admin btn-secondary-admin" style="cursor:pointer; margin:0; padding:8px 11px; font-size:0.75rem; white-space:nowrap;">
                                <i class="fa-solid fa-camera"></i> Upload Front
                                <input type="file" id="prodImageFile" accept="image/*" style="display:none;" onchange="uploadProductPhoto(this, 'prodImage', 'prodImagePreview')">
                            </label>
                        </div>
                    </div>

                    <!-- 2. Side View -->
                    <div class="form-control-admin" style="margin-bottom:10px;">
                        <label for="prodSecondaryImage">2. Side View Photo (Also shows on Card Hover)</label>
                        <div style="display:flex; gap:10px; align-items:center; flex-wrap:wrap;">
                            <img id="prodSidePreview" src="../redvalley_logo.png" alt="Side Preview" style="width:46px; height:54px; border-radius:8px; object-fit:cover; border:1px solid #334155; background:#0f121d; flex-shrink:0;">
                            <input type="text" id="prodSecondaryImage" placeholder="Optional Side View photo path or URL" style="flex:1; min-width:190px;" oninput="previewAdminProductImg(this.value, 'prodSidePreview')">
                            <label class="btn-admin btn-secondary-admin" style="cursor:pointer; margin:0; padding:8px 11px; font-size:0.75rem; white-space:nowrap;">
                                <i class="fa-solid fa-camera"></i> Upload Side View
                                <input type="file" id="prodSecondaryImageFile" accept="image/*" style="display:none;" onchange="uploadProductPhoto(this, 'prodSecondaryImage', 'prodSidePreview')">
                            </label>
                        </div>
                    </div>

                    <!-- 3. Back View -->
                    <div class="form-control-admin" style="margin-bottom:10px;">
                        <label for="prodBackImage">3. Back View Photo</label>
                        <div style="display:flex; gap:10px; align-items:center; flex-wrap:wrap;">
                            <img id="prodBackPreview" src="../redvalley_logo.png" alt="Back Preview" style="width:46px; height:54px; border-radius:8px; object-fit:cover; border:1px solid #334155; background:#0f121d; flex-shrink:0;">
                            <input type="text" id="prodBackImage" placeholder="Optional Back View photo path or URL" style="flex:1; min-width:190px;" oninput="previewAdminProductImg(this.value, 'prodBackPreview')">
                            <label class="btn-admin btn-secondary-admin" style="cursor:pointer; margin:0; padding:8px 11px; font-size:0.75rem; white-space:nowrap;">
                                <i class="fa-solid fa-camera"></i> Upload Back View
                                <input type="file" id="prodBackImageFile" accept="image/*" style="display:none;" onchange="uploadProductPhoto(this, 'prodBackImage', 'prodBackPreview')">
                            </label>
                        </div>
                    </div>

                    <!-- 4. Catalog / Fabric Close-up View -->
                    <div class="form-control-admin" style="margin-bottom:12px;">
                        <label for="prodCatalogImage">4. Catalog / Fabric &amp; Detail Photo</label>
                        <div style="display:flex; gap:10px; align-items:center; flex-wrap:wrap;">
                            <img id="prodCatalogPreview" src="../redvalley_logo.png" alt="Catalog Preview" style="width:46px; height:54px; border-radius:8px; object-fit:cover; border:1px solid #334155; background:#0f121d; flex-shrink:0;">
                            <input type="text" id="prodCatalogImage" placeholder="Optional Catalog / Size Tag / Close-up URL" style="flex:1; min-width:190px;" oninput="previewAdminProductImg(this.value, 'prodCatalogPreview')">
                            <label class="btn-admin btn-secondary-admin" style="cursor:pointer; margin:0; padding:8px 11px; font-size:0.75rem; white-space:nowrap;">
                                <i class="fa-solid fa-camera"></i> Upload Catalog
                                <input type="file" id="prodCatalogImageFile" accept="image/*" style="display:none;" onchange="uploadProductPhoto(this, 'prodCatalogImage', 'prodCatalogPreview')">
                            </label>
                        </div>
                    </div>

                    <!-- 5. Extra Gallery Photos (Add 4+ More Photos) -->
                    <div class="form-control-admin" style="margin-bottom:0; border-top:1px dashed #262c42; padding-top:10px;">
                        <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:8px; margin-bottom:8px;">
                            <label style="margin:0;">5. Additional Catalog / Colour Photos (Add 4+ More Photos)</label>
                            <label class="btn-admin btn-primary-admin" style="cursor:pointer; margin:0; padding:6px 11px; font-size:0.74rem;">
                                <i class="fa-solid fa-cloud-arrow-up"></i> Upload Multiple Photos
                                <input type="file" id="prodExtraGalleryFiles" accept="image/*" multiple style="display:none;" onchange="uploadExtraGalleryPhotos(this)">
                            </label>
                        </div>
                        <div style="display:flex; gap:8px; margin-bottom:10px;">
                            <input type="text" id="prodExtraGalleryUrlInput" placeholder="Or paste extra image URL / path and click Add" style="flex:1;">
                            <button type="button" class="btn-admin btn-secondary-admin" onclick="addExtraGalleryUrl()" style="padding:7px 12px; font-size:0.76rem; white-space:nowrap;">
                                <i class="fa-solid fa-plus"></i> Add URL
                            </button>
                        </div>
                        <div id="prodExtraGalleryList" style="display:flex; gap:10px; flex-wrap:wrap;">
                            <!-- Dynamically rendered extra photos -->
                        </div>
                    </div>
                </div>

                <div class="form-control-admin">
                    <label for="prodDesc">Product Description</label>
                    <textarea id="prodDesc" rows="2" placeholder="Describe fit, GSM, pockets, drawstring, athletic use..."></textarea>
                </div>

                <div style="display:flex; justify-content:flex-end; gap:10px; margin-top:20px;">
                    <button type="button" class="btn-admin btn-secondary-admin" onclick="closeAdminModal('productModal')">Cancel</button>
                    <button type="submit" class="btn-admin btn-primary-admin" id="saveProductBtn">Save Product</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL 3: ADD / EDIT VENDOR -->
    <div class="admin-modal-overlay" id="vendorModal">
        <div class="admin-modal-card">
            <button class="modal-close-btn" onclick="closeAdminModal('vendorModal')"><i class="fa-solid fa-xmark"></i></button>
            <h3 id="vendorModalTitle">Add New Vendor / Supplier</h3>

            <form id="vendorForm" onsubmit="saveVendor(event)">
                <input type="hidden" id="vendorIdInput">

                <div class="form-grid-2">
                    <div class="form-control-admin">
                        <label>Contact Person / Name *</label>
                        <input type="text" id="venName" placeholder="e.g. Rajesh Agarwal" required>
                    </div>
                    <div class="form-control-admin">
                        <label>Company / Mill Name</label>
                        <input type="text" id="venCompany" placeholder="e.g. Surat Shahi Silk Mills">
                    </div>
                </div>

                <div class="form-grid-2">
                    <div class="form-control-admin">
                        <label>Mobile Number *</label>
                        <input type="tel" id="venPhone" placeholder="10-digit mobile" required>
                    </div>
                    <div class="form-control-admin">
                        <label>Email Address</label>
                        <input type="email" id="venEmail" placeholder="supplier@example.com">
                    </div>
                </div>

                <div class="form-grid-2">
                    <div class="form-control-admin">
                        <label>City / Mandi</label>
                        <input type="text" id="venCity" placeholder="e.g. Surat, Gujarat">
                    </div>
                    <div class="form-control-admin">
                        <label>GSTIN Number</label>
                        <input type="text" id="venGstin" placeholder="e.g. 24AABCS1429B1Z8">
                    </div>
                </div>

                <div class="form-control-admin">
                    <label>Opening Balance Payable (₹)</label>
                    <input type="number" id="venBalanceDue" value="0" min="0" step="1">
                </div>

                <div class="form-control-admin">
                    <label>Warehouse Address</label>
                    <input type="text" id="venAddress" placeholder="Market shop/factory address">
                </div>

                <div class="form-control-admin">
                    <label>Notes & Supplies</label>
                    <textarea id="venNotes" rows="2" placeholder="Supplies Banarasi Silk, Chiffon dupattas, pure cotton..."></textarea>
                </div>

                <div style="display:flex; justify-content:flex-end; gap:10px; margin-top:20px;">
                    <button type="button" class="btn-admin btn-secondary-admin" onclick="closeAdminModal('vendorModal')">Cancel</button>
                    <button type="submit" class="btn-admin btn-primary-admin">Save Vendor</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL 4: ADD / EDIT CUSTOMER -->
    <div class="admin-modal-overlay" id="customerModal">
        <div class="admin-modal-card">
            <button class="modal-close-btn" onclick="closeAdminModal('customerModal')"><i class="fa-solid fa-xmark"></i></button>
            <h3 id="customerModalTitle">Add New Customer</h3>

            <form id="customerForm" onsubmit="saveCustomer(event)">
                <input type="hidden" id="customerIdInput">

                <div class="form-grid-2">
                    <div class="form-control-admin">
                        <label>Customer Name *</label>
                        <input type="text" id="custName" placeholder="e.g. Sunita Kushwaha" required>
                    </div>
                    <div class="form-control-admin">
                        <label>Mobile Number *</label>
                        <input type="tel" id="custPhone" placeholder="10-digit mobile" required>
                    </div>
                </div>

                <div class="form-grid-2">
                    <div class="form-control-admin">
                        <label>Email Address</label>
                        <input type="email" id="custEmail" placeholder="customer@example.com">
                    </div>
                    <div class="form-control-admin">
                        <label>City & State</label>
                        <input type="text" id="custCity" placeholder="e.g. Lucknow, UP">
                    </div>
                </div>

                <div class="form-control-admin">
                    <label>Full Delivery Address</label>
                    <input type="text" id="custAddress" placeholder="Colony, Street, House No...">
                </div>

                <div class="form-control-admin">
                    <label>Customer Opening Balance / Receivable (₹)</label>
                    <input type="number" id="custBalanceDue" value="0" min="0" step="1">
                </div>

                <div class="form-control-admin">
                    <label>Customer Notes</label>
                    <textarea id="custNotes" rows="2" placeholder="Prefers Size M, likes Chikankari kurtis..."></textarea>
                </div>

                <div style="display:flex; justify-content:flex-end; gap:10px; margin-top:20px;">
                    <button type="button" class="btn-admin btn-secondary-admin" onclick="closeAdminModal('customerModal')">Cancel</button>
                    <button type="submit" class="btn-admin btn-primary-admin">Save Customer</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL 5: RECORD PURCHASE BILL -->
    <div class="admin-modal-overlay" id="purchaseModal">
        <div class="admin-modal-card">
            <button class="modal-close-btn" onclick="closeAdminModal('purchaseModal')"><i class="fa-solid fa-xmark"></i></button>
            <h3>Record Wholesale Purchase Bill</h3>

            <form id="purchaseForm" onsubmit="savePurchase(event)">
                <div class="form-grid-2">
                    <div class="form-control-admin">
                        <label>Select Vendor / Supplier *</label>
                        <select id="purVendorSelect" required>
                            <!-- Dynamically loaded -->
                        </select>
                    </div>
                    <div class="form-control-admin">
                        <label>Invoice / Bill Number</label>
                        <input type="text" id="purInvoiceNo" placeholder="e.g. PUR-2026-104">
                    </div>
                </div>

                <div class="form-grid-3">
                    <div class="form-control-admin">
                        <label>Total Bill Amount (₹) *</label>
                        <input type="number" id="purTotalAmount" placeholder="45000" step="1" min="1" required oninput="calcPurchaseDue()">
                    </div>
                    <div class="form-control-admin">
                        <label>Amount Paid Now (₹)</label>
                        <input type="number" id="purPaidAmount" placeholder="30000" step="1" min="0" value="0" oninput="calcPurchaseDue()">
                    </div>
                    <div class="form-control-admin">
                        <label>Balance Due (₹)</label>
                        <input type="number" id="purBalanceDue" value="0" readonly style="background:#131622; color:#f43f5e; font-weight:800;">
                    </div>
                </div>

                <div class="form-grid-2">
                    <div class="form-control-admin">
                        <label>Purchase Date *</label>
                        <input type="date" id="purDate" value="<?= date('Y-m-d') ?>" required>
                    </div>
                    <div class="form-control-admin">
                        <label>Link to Catalog Product (To Add Stock)</label>
                        <select id="purProductSelect">
                            <option value="0">-- Do not add to specific product --</option>
                        </select>
                    </div>
                </div>

                <div class="form-control-admin">
                    <label>Units / Quantity Added to Stock</label>
                    <input type="number" id="purQuantity" value="0" min="0" placeholder="Number of pcs added">
                </div>

                <div class="form-control-admin">
                    <label>Items Summary / Description *</label>
                    <input type="text" id="purSummary" placeholder="e.g. 50 Pcs Banarasi Sarees with zari border" required>
                </div>

                <div class="form-control-admin">
                    <label>Notes & Bill Remarks</label>
                    <textarea id="purNotes" rows="2" placeholder="Advance paid via UPI, remaining balance due in 30 days..."></textarea>
                </div>

                <div style="display:flex; justify-content:flex-end; gap:10px; margin-top:20px;">
                    <button type="button" class="btn-admin btn-secondary-admin" onclick="closeAdminModal('purchaseModal')">Cancel</button>
                    <button type="submit" class="btn-admin btn-primary-admin">Record Purchase & Update Ledger</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL 6: RECORD LEDGER TRANSACTION -->
    <div class="admin-modal-overlay" id="ledgerModal">
        <div class="admin-modal-card">
            <button class="modal-close-btn" onclick="closeAdminModal('ledgerModal')"><i class="fa-solid fa-xmark"></i></button>
            <h3>Record Payment / Ledger Transaction</h3>

            <form id="ledgerForm" onsubmit="saveLedgerEntry(event)">
                <div class="form-grid-2">
                    <div class="form-control-admin">
                        <label>Party Category</label>
                        <select id="ledPartyType" onchange="switchLedgerPartyOptions()">
                            <option value="customer">Customer Account</option>
                            <option value="vendor">Vendor Account</option>
                        </select>
                    </div>
                    <div class="form-control-admin">
                        <label>Select Party</label>
                        <select id="ledPartySelect" onchange="fillLedgerPartyDetails()">
                            <!-- Dynamically loaded -->
                        </select>
                    </div>
                </div>

                <div class="form-grid-2">
                    <div class="form-control-admin">
                        <label>Party Name *</label>
                        <input type="text" id="ledPartyName" placeholder="Name" required>
                    </div>
                    <div class="form-control-admin">
                        <label>Phone Number</label>
                        <input type="tel" id="ledPartyPhone" placeholder="Mobile">
                    </div>
                </div>

                <div class="form-grid-2">
                    <div class="form-control-admin">
                        <label>Transaction Type *</label>
                        <select id="ledEntryType" required>
                            <option value="Payment Received">Payment Received (Customer Receipt)</option>
                            <option value="Payment Paid">Payment Paid (Vendor Disbursement)</option>
                            <option value="Sale">Credit Sale (Receivable)</option>
                            <option value="Purchase">Credit Purchase (Payable)</option>
                            <option value="Adjustment">Adjustment / Discount</option>
                        </select>
                    </div>
                    <div class="form-control-admin">
                        <label>Amount (₹) *</label>
                        <input type="number" id="ledAmount" placeholder="1000" min="1" step="1" required>
                    </div>
                </div>

                <div class="form-grid-2">
                    <div class="form-control-admin">
                        <label>Reference No / Bill No</label>
                        <input type="text" id="ledRefNo" placeholder="UPI Ref, Cheque, Bill No">
                    </div>
                    <div class="form-control-admin">
                        <label>Transaction Date</label>
                        <input type="date" id="ledDate" value="<?= date('Y-m-d') ?>" required>
                    </div>
                </div>

                <div class="form-control-admin">
                    <label>Description / Remarks</label>
                    <textarea id="ledDesc" rows="2" placeholder="Payment received via PhonePe, settlement reference..."></textarea>
                </div>

                <div style="display:flex; justify-content:flex-end; gap:10px; margin-top:20px;">
                    <button type="button" class="btn-admin btn-secondary-admin" onclick="closeAdminModal('ledgerModal')">Cancel</button>
                    <button type="submit" class="btn-admin btn-primary-admin">Post Transaction to Ledger</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL 7: ADD / EDIT CATEGORY -->
    <div class="admin-modal-overlay" id="categoryModal">
        <div class="admin-modal-card">
            <button class="modal-close-btn" onclick="closeAdminModal('categoryModal')"><i class="fa-solid fa-xmark"></i></button>
            <h3 id="categoryModalTitle">Add New Category</h3>

            <form id="categoryForm" onsubmit="saveCategory(event)">
                <input type="hidden" id="categoryIdInput">

                <div class="form-grid-2">
                    <div class="form-control-admin">
                        <label>Category Name *</label>
                        <input type="text" id="catName" placeholder="e.g. Fleece & Cotton Lowers" required oninput="autoSlugCategory(this.value)">
                    </div>
                    <div class="form-control-admin">
                        <label>Slug / Filter Key *</label>
                        <input type="text" id="catSlug" placeholder="e.g. track-pants" required>
                    </div>
                </div>

                <div class="form-grid-2">
                    <div class="form-control-admin">
                        <label>Offer Text (e.g. Starting ₹275)</label>
                        <input type="text" id="catOffer" placeholder="e.g. Starting ₹275">
                    </div>
                    <div class="form-control-admin">
                        <label>Badge Pill (Tag on circle)</label>
                        <input type="text" id="catBadgePill" placeholder="e.g. 370 GSM & PC">
                    </div>
                </div>

                <div class="form-control-admin">
                    <label>Category Circle Image URL / Path *</label>
                    <input type="text" id="catImageUrl" placeholder="images/products/rvtph103f.jpg or https://..." required>
                </div>

                <div class="form-grid-2">
                    <div class="form-control-admin">
                        <label>Display Sort Order (0, 1, 2...)</label>
                        <input type="number" id="catSortOrder" value="0" min="0">
                    </div>
                    <div class="form-control-admin">
                        <label>Status</label>
                        <select id="catIsActive">
                            <option value="1">Active (Visible on website)</option>
                            <option value="0">Inactive (Hidden)</option>
                        </select>
                    </div>
                </div>

                <div style="display:flex; justify-content:flex-end; gap:10px; margin-top:20px;">
                    <button type="button" class="btn-admin btn-secondary-admin" onclick="closeAdminModal('categoryModal')">Cancel</button>
                    <button type="submit" class="btn-admin btn-primary-admin" id="saveCategoryBtn">Save Category</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL 8: ADD / EDIT HERO SLIDE -->
    <div class="admin-modal-overlay" id="heroSlideModal">
        <div class="admin-modal-card">
            <button class="modal-close-btn" onclick="closeAdminModal('heroSlideModal')"><i class="fa-solid fa-xmark"></i></button>
            <h3 id="heroSlideModalTitle">Add / Edit Hero Slide</h3>

            <form id="heroSlideForm" onsubmit="saveHeroSlide(event)">
                <input type="hidden" id="slideIdInput">

                <div class="form-control-admin">
                    <label>Badge / Tagline Pill *</label>
                    <input type="text" id="slideBadge" placeholder="e.g. Certified 100% Genuine Designer Fashion" required>
                </div>

                <div class="form-control-admin">
                    <label>Slide Headline (Title) * <small style="color:#f43f5e;">Tip: Use &lt;span class="gradient-text"&gt;Word&lt;/span&gt; for highlighted color</small></label>
                    <input type="text" id="slideTitle" placeholder="e.g. RedValley <span class='gradient-text'>Signature</span> Festive & Streetwear" required>
                </div>

                <div class="form-control-admin">
                    <label>Description Paragraph *</label>
                    <textarea id="slideDesc" rows="3" placeholder="Upgrade your everyday wardrobe with our trending Kurtis..." required></textarea>
                </div>

                <div class="form-control-admin">
                    <label>Background Image URL / Path *</label>
                    <input type="text" id="slideImage" placeholder="images/hero/hero_mens_joggers.jpg or https://..." required oninput="previewSlideImage(this.value)">
                    <div id="slideImagePreviewBox" style="margin-top:8px; height:100px; border-radius:8px; overflow:hidden; display:none; border:1px solid #262c42;">
                        <img id="slideImagePreview" src="" alt="Slide Preview" style="width:100%; height:100%; object-fit:cover;">
                    </div>
                </div>

                <div class="form-grid-2">
                    <div class="form-control-admin">
                        <label>Primary Button (CTA 1) Text</label>
                        <input type="text" id="slideBtn1Text" placeholder="e.g. Explore RedValley Collection">
                    </div>
                    <div class="form-control-admin">
                        <label>Primary Button (CTA 1) Link</label>
                        <input type="text" id="slideBtn1Link" placeholder="#products-section">
                    </div>
                </div>

                <div class="form-grid-2">
                    <div class="form-control-admin">
                        <label>Secondary Button (CTA 2) Text</label>
                        <input type="text" id="slideBtn2Text" placeholder="e.g. Buy on Amazon & Flipkart">
                    </div>
                    <div class="form-control-admin">
                        <label>Secondary Button (CTA 2) Link</label>
                        <input type="text" id="slideBtn2Link" placeholder="#marketplace-section">
                    </div>
                </div>

                <div class="form-grid-2">
                    <div class="form-control-admin">
                        <label>Sort / Display Order (0, 1, 2...)</label>
                        <input type="number" id="slideSort" value="0" min="0">
                    </div>
                    <div class="form-control-admin">
                        <label>Status</label>
                        <select id="slideIsActive">
                            <option value="1">Active (Visible in Carousel)</option>
                            <option value="0">Inactive (Hidden)</option>
                        </select>
                    </div>
                </div>

                <div style="display:flex; justify-content:flex-end; gap:10px; margin-top:20px;">
                    <button type="button" class="btn-admin btn-secondary-admin" onclick="closeAdminModal('heroSlideModal')">Cancel</button>
                    <button type="submit" class="btn-admin btn-primary-admin" id="saveHeroSlideBtn">Save Hero Slide</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL 9: ADD / EDIT FOOTER COLLECTION LINK -->
    <div class="admin-modal-overlay" id="footerCollectionModal">
        <div class="admin-modal-card">
            <button class="modal-close-btn" onclick="closeAdminModal('footerCollectionModal')"><i class="fa-solid fa-xmark"></i></button>
            <h3 id="footerCollectionModalTitle">Add / Edit Footer Collection</h3>

            <form id="footerCollectionForm" onsubmit="saveFooterCollection(event)">
                <input type="hidden" id="footColIdInput">

                <div class="form-control-admin">
                    <label>Collection Display Title *</label>
                    <input type="text" id="footColTitle" placeholder="e.g. Kurtis & Suit Sets" required>
                </div>

                <div class="form-grid-2">
                    <div class="form-control-admin">
                        <label>Linked Product Category *</label>
                        <select id="footColCategory">
                            <!-- Populated dynamically with store categories -->
                            <option value="all">All Styles (all)</option>
                            <option value="ethnic">Women Ethnic (ethnic)</option>
                            <option value="western">Western Dresses (western)</option>
                            <option value="coord">Co-ord Sets (coord)</option>
                            <option value="men">Men's Fashion (men)</option>
                            <option value="saree">Festive Sarees (saree)</option>
                            <option value="flash">Budget Deal Zone (flash)</option>
                        </select>
                    </div>
                    <div class="form-control-admin">
                        <label>Link Target URL</label>
                        <input type="text" id="footColLink" placeholder="#products-section" value="#products-section">
                    </div>
                </div>

                <div class="form-grid-2">
                    <div class="form-control-admin">
                        <label>Display Sort Order (0, 1, 2...)</label>
                        <input type="number" id="footColSort" value="0" min="0">
                    </div>
                    <div class="form-control-admin">
                        <label>Status</label>
                        <select id="footColIsActive">
                            <option value="1">Active (Visible in Footer)</option>
                            <option value="0">Inactive (Hidden)</option>
                        </select>
                    </div>
                </div>

                <div style="display:flex; justify-content:flex-end; gap:10px; margin-top:20px;">
                    <button type="button" class="btn-admin btn-secondary-admin" onclick="closeAdminModal('footerCollectionModal')">Cancel</button>
                    <button type="submit" class="btn-admin btn-primary-admin" id="saveFootColBtn">Save Collection Link</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL 10: PURCHASE INVOICE & INWARD BILL PRINT VIEW -->
    <div class="admin-modal-overlay" id="purchaseInvoiceModal">
        <div class="admin-modal-card" style="max-width: 800px; padding: 24px;">
            <button class="modal-close-btn no-print" onclick="closeAdminModal('purchaseInvoiceModal')"><i class="fa-solid fa-xmark"></i></button>
            
            <div id="purchaseInvoicePrintArea">
                <!-- Dynamically populated invoice template -->
            </div>

            <div class="no-print" style="display:flex; justify-content:space-between; align-items:center; margin-top:22px; padding-top:16px; border-top:1px solid var(--border);">
                <a id="purInvoiceWhatsAppBtn" href="#" target="_blank" class="btn-admin" style="background:#25d366; color:#fff;">
                    <i class="fa-brands fa-whatsapp"></i> Share Bill on WhatsApp
                </a>
                <div style="display:flex; gap:10px;">
                    <button type="button" class="btn-admin btn-secondary-admin" onclick="closeAdminModal('purchaseInvoiceModal')">Close</button>
                    <button type="button" class="btn-admin btn-primary-admin" onclick="printInvoiceDocument('purchaseInvoicePrintArea')">
                        <i class="fa-solid fa-print"></i> Print / Save PDF
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL 11: LEDGER PAYMENT RECEIPT / VOUCHER PRINT VIEW -->
    <div class="admin-modal-overlay" id="ledgerReceiptModal">
        <div class="admin-modal-card" style="max-width: 740px; padding: 24px;">
            <button class="modal-close-btn no-print" onclick="closeAdminModal('ledgerReceiptModal')"><i class="fa-solid fa-xmark"></i></button>
            
            <div id="ledgerReceiptPrintArea">
                <!-- Dynamically populated receipt voucher template -->
            </div>

            <div class="no-print" style="display:flex; justify-content:space-between; align-items:center; margin-top:22px; padding-top:16px; border-top:1px solid var(--border);">
                <a id="ledReceiptWhatsAppBtn" href="#" target="_blank" class="btn-admin" style="background:#25d366; color:#fff;">
                    <i class="fa-brands fa-whatsapp"></i> Share Receipt on WhatsApp
                </a>
                <div style="display:flex; gap:10px;">
                    <button type="button" class="btn-admin btn-secondary-admin" onclick="closeAdminModal('ledgerReceiptModal')">Close</button>
                    <button type="button" class="btn-admin btn-primary-admin" onclick="printInvoiceDocument('ledgerReceiptPrintArea')">
                        <i class="fa-solid fa-print"></i> Print / Save PDF
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Admin Panel JavaScript -->
    <script src="assets/admin.js?v=14.0"></script>
</body>
</html>
