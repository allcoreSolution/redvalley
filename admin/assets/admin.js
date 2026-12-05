/**
 * RedValley Fashion - Complete Store Management ERP & Admin Panel Engine
 * Real-time business management: Enquiries, Products, Customers, Vendors, Purchases, and Khata Ledger
 */

function floatval(val) {
    const f = parseFloat(val);
    return isNaN(f) ? 0 : f;
}

function escapeHtml(str) {
    if (str === null || str === undefined) return '';
    return String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
}

function resolveAdminImg(url) {
    if (!url || typeof url !== 'string') return '../redvalley_logo.png';
    const u = url.trim();
    if (!u) return '../redvalley_logo.png';
    if (u.startsWith('http://') || u.startsWith('https://') || u.startsWith('data:') || u.startsWith('../')) {
        return u;
    }
    return '../' + u.replace(/^\/+/, '');
}

let state = {
    stats: {},
    enquiries: [],
    products: [],
    customers: [],
    vendors: [],
    purchases: [],
    ledger: [],
    categories: [],
    heroSlides: [],
    footerCollections: [],
    settings: {},
    currentTab: 'dashboard',
    // Filters & Searches
    salesSearch: '',
    salesFilter: 'all',
    productSearch: '',
    productCategory: 'all',
    customerSearch: '',
    vendorSearch: '',
    purchaseSearch: '',
    purchaseVendor: 0,
    ledgerSearch: '',
    ledgerPartyType: 'all',
    selectedLedgerPartyKey: null,
    ledgerPartyGroups: {},
    activeEnquiryId: null
};

document.addEventListener('DOMContentLoaded', () => {
    // 1. Determine active tab from URL hash or localStorage so refresh never redirects to dashboard
    const validTabs = ['dashboard', 'sales', 'products', 'customers', 'vendors', 'purchases', 'ledger', 'categories', 'hero', 'footer', 'settings'];
    const hashTab = window.location.hash.replace('#', '').trim().toLowerCase();
    const storedTab = (function() {
        try { return localStorage.getItem('redvalley_admin_tab'); } catch (e) { return null; }
    })();
    const initialTab = validTabs.includes(hashTab) ? hashTab : (validTabs.includes(storedTab) ? storedTab : 'dashboard');

    switchAdminTab(initialTab, false);

    // 2. Load all ERP dataset and bind UI events
    loadAllERPData();
    bindEvents();

    // 3. Listen to browser Back/Forward navigation
    window.addEventListener('hashchange', () => {
        const curHash = window.location.hash.replace('#', '').trim().toLowerCase();
        if (validTabs.includes(curHash) && state.currentTab !== curHash) {
            switchAdminTab(curHash, false);
        }
    });
});

// 1. Core Data Loader
async function loadAllERPData() {
    await Promise.all([
        fetchStats(),
        fetchEnquiries(),
        fetchProducts(),
        fetchCustomers(),
        fetchVendors(),
        fetchPurchases(),
        fetchLedger(),
        fetchCategories(),
        fetchHeroSlides(),
        fetchFooterCollections(),
        fetchSettings()
    ]);

    renderDashboard();
    renderEnquiries();
    renderProducts();
    renderCustomers();
    renderVendors();
    renderPurchases();
    renderLedger();
    renderCategories();
    renderHeroSlides();
    renderSettings();
    renderFooterSettings();
    renderFooterCollections();
    populateSelectDropdowns();
}

async function fetchFooterCollections() {
    try {
        const res = await fetch('../api/footer_collections.php?all=1');
        const data = await res.json();
        if (data.success) state.footerCollections = data.collections || [];
    } catch (e) {
        console.error('Footer collections load failed', e);
    }
}

async function fetchHeroSlides() {
    try {
        const res = await fetch('../api/hero_slides.php?all=1');
        const data = await res.json();
        if (data.success) state.heroSlides = data.slides || [];
    } catch (e) {
        console.error('Hero slides load failed', e);
    }
}

async function fetchStats() {
    try {
        const res = await fetch('../api/stats.php');
        const data = await res.json();
        if (data.success) state.stats = data;
    } catch (e) {
        console.error('Stats load failed', e);
    }
}

async function fetchEnquiries() {
    try {
        const res = await fetch('../api/enquiries.php');
        const data = await res.json();
        if (data.success) state.enquiries = data.enquiries || [];
    } catch (e) {
        console.error('Enquiries load failed', e);
    }
}

async function fetchProducts() {
    try {
        const res = await fetch('../api/products.php');
        const data = await res.json();
        if (data.success) state.products = data.products || [];
    } catch (e) {
        console.error('Products load failed', e);
    }
}

async function fetchCustomers() {
    try {
        const res = await fetch('../api/customers.php');
        const data = await res.json();
        if (data.success) state.customers = data.customers || [];
    } catch (e) {
        console.error('Customers load failed', e);
    }
}

async function fetchVendors() {
    try {
        const res = await fetch('../api/vendors.php');
        const data = await res.json();
        if (data.success) state.vendors = data.vendors || [];
    } catch (e) {
        console.error('Vendors load failed', e);
    }
}

async function fetchPurchases() {
    try {
        const res = await fetch('../api/purchases.php');
        const data = await res.json();
        if (data.success) state.purchases = data.purchases || [];
    } catch (e) {
        console.error('Purchases load failed', e);
    }
}

async function fetchLedger() {
    try {
        const res = await fetch('../api/ledger.php');
        const data = await res.json();
        if (data.success) state.ledger = data.entries || [];
    } catch (e) {
        console.error('Ledger load failed', e);
    }
}

async function fetchCategories() {
    try {
        const res = await fetch('../api/categories.php?all=1');
        const data = await res.json();
        if (data.success) state.categories = data.categories || [];
    } catch (e) {
        console.error('Categories load failed', e);
    }
}

async function fetchSettings() {
    try {
        const res = await fetch('../api/settings.php');
        const data = await res.json();
        if (data.success) state.settings = data.settings || {};
    } catch (e) {
        console.error('Settings load failed', e);
    }
}

// 2. Render Dashboard KPIs and Urgent Action Feeds
function renderDashboard() {
    const s = state.stats;
    const revEl = document.getElementById('metricRevenue');
    const purEl = document.getElementById('metricPurchases');
    const profEl = document.getElementById('metricProfit');
    const pendEl = document.getElementById('metricPendingEnquiries');
    const custDueEl = document.getElementById('metricCustomerDue');
    const venDueEl = document.getElementById('metricVendorDue');
    const navBadge = document.getElementById('navPendingBadge');

    const totalSales = s.sales ? s.sales.total_sales : 0;
    const totalPurchases = s.purchases ? s.purchases.total_purchases : 0;
    const grossProfit = s.gross_profit || Math.max(0, totalSales - (totalPurchases * 0.45));
    const pendingCount = s.sales ? s.sales.pending_enquiries : 0;
    const custReceivables = s.receivables || 0;
    const venPayables = s.payables || 0;

    if (revEl) revEl.textContent = '₹' + totalSales.toLocaleString('en-IN', { maximumFractionDigits: 0 });
    if (purEl) purEl.textContent = '₹' + totalPurchases.toLocaleString('en-IN', { maximumFractionDigits: 0 });
    if (profEl) profEl.textContent = '₹' + grossProfit.toLocaleString('en-IN', { maximumFractionDigits: 0 });
    if (pendEl) pendEl.textContent = pendingCount;
    if (custDueEl) custDueEl.textContent = '₹' + custReceivables.toLocaleString('en-IN', { maximumFractionDigits: 0 });
    if (venDueEl) venDueEl.textContent = '₹' + venPayables.toLocaleString('en-IN', { maximumFractionDigits: 0 });
    if (navBadge) navBadge.textContent = pendingCount;

    // Render Urgent Enquiries in Dashboard
    const enqBody = document.getElementById('dashRecentEnquiriesBody');
    if (enqBody) {
        const list = state.enquiries.slice(0, 6);
        if (list.length === 0) {
            enqBody.innerHTML = `<tr><td colspan="6" style="text-align:center; padding:20px; color:#64748b;">No active order enquiries yet.</td></tr>`;
        } else {
            enqBody.innerHTML = list.map(enq => {
                const statusClass = 'status-' + enq.status.replace(/\s+/g, '-');
                return `
                    <tr>
                        <td>
                            <strong style="color:#fff; font-size:0.82rem;">${enq.enquiry_number}</strong>
                            <div style="font-size:0.7rem; color:#64748b;">${new Date(enq.created_at).toLocaleDateString('en-IN', { day:'numeric', month:'short', hour:'2-digit', minute:'2-digit' })}</div>
                        </td>
                        <td>
                            <strong style="color:#e2e8f0; font-size:0.84rem;">${enq.customer_name}</strong>
                            <div style="font-size:0.72rem; color:#94a3b8;"><i class="fa-solid fa-phone"></i> ${enq.customer_phone}</div>
                        </td>
                        <td>
                            <div style="font-size:0.82rem; color:#fff; max-width:180px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">${enq.product_name}</div>
                            <div style="font-size:0.7rem; color:#64748b;">Size: <strong>${enq.selected_size}</strong> &bull; Qty: <strong>${enq.quantity}</strong></div>
                        </td>
                        <td>
                            <strong style="color:#ff758f; font-size:0.88rem;">₹${parseFloat(enq.total_amount).toFixed(0)}</strong>
                        </td>
                        <td>
                            <span class="badge-status ${statusClass}">${enq.status}</span>
                        </td>
                        <td>
                            <div style="display:flex; gap:6px;">
                                <a href="https://wa.me/91${enq.customer_phone}?text=Namaste%20${encodeURIComponent(enq.customer_name)}%20ji,%20RedValley%20Fashion%20se%20aapki%20order%20enquiry%20${enq.enquiry_number}%20ke%20sambandh%20me%20sampark%20kar%20rahe%20hain." target="_blank" class="btn-admin" style="background:#25d366; color:#fff; padding:5px 8px; font-size:0.72rem;" title="Chat on WhatsApp">
                                    <i class="fa-brands fa-whatsapp"></i>
                                </a>
                                <button class="btn-admin btn-secondary-admin" style="padding:5px 8px; font-size:0.72rem;" onclick="openEnquiryDetailsModal(${enq.id})" title="Update Status">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                `;
            }).join('');
        }
    }

    // Render Low Stock Items in Dashboard
    const stockBody = document.getElementById('dashLowStockBody');
    if (stockBody) {
        const lowList = state.products.filter(p => parseInt(p.stock_count) <= 8).slice(0, 5);
        if (lowList.length === 0) {
            stockBody.innerHTML = `<tr><td colspan="5" style="text-align:center; padding:20px; color:#10b981;"><i class="fa-solid fa-circle-check"></i> All items healthy in stock!</td></tr>`;
        } else {
            stockBody.innerHTML = lowList.map(p => `
                <tr>
                    <td>
                        <div style="display:flex; align-items:center; gap:8px;">
                            <img src="${resolveAdminImg(p.primary_image)}" style="width:30px; height:36px; border-radius:4px; object-fit:cover;">
                            <strong style="color:#fff; font-size:0.8rem; max-width:140px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">${p.title}</strong>
                        </div>
                    </td>
                    <td><span style="font-size:0.72rem; color:#94a3b8; text-transform:uppercase;">${p.category}</span></td>
                    <td>
                        <strong style="color:#f43f5e; font-size:0.82rem;">${p.stock_count} pcs</strong>
                    </td>
                    <td>
                        <span style="color:#fff; font-size:0.82rem;">₹${parseFloat(p.price).toFixed(0)}</span>
                    </td>
                    <td>
                        <button class="btn-admin btn-primary-admin" style="padding:4px 8px; font-size:0.7rem;" onclick="openAddPurchaseModal(${p.id})">
                            <i class="fa-solid fa-cart-plus"></i> Reorder
                        </button>
                    </td>
                </tr>
            `).join('');
        }
    }
}

// 3. Render Sell & Enquiries Table
function renderEnquiries() {
    const tbody = document.getElementById('enquiriesTableBody');
    if (!tbody) return;

    let list = [...state.enquiries];

    if (state.salesFilter !== 'all') {
        list = list.filter(e => e.status === state.salesFilter);
    }

    if (state.salesSearch) {
        const q = state.salesSearch.toLowerCase();
        list = list.filter(e => 
            e.enquiry_number.toLowerCase().includes(q) ||
            e.customer_name.toLowerCase().includes(q) ||
            e.customer_phone.includes(q) ||
            e.product_name.toLowerCase().includes(q) ||
            (e.city && e.city.toLowerCase().includes(q))
        );
    }

    if (list.length === 0) {
        tbody.innerHTML = `<tr><td colspan="7" style="text-align:center; padding:30px; color:#64748b;">No enquiries found matching this filter.</td></tr>`;
        return;
    }

    tbody.innerHTML = list.map(enq => {
        const statusClass = 'status-' + enq.status.replace(/\s+/g, '-');
        const payClass = 'status-' + (enq.payment_status || 'Unpaid');

        return `
            <tr>
                <td>
                    <strong style="color:#fff; font-size:0.86rem;">${enq.enquiry_number}</strong>
                    <div style="font-size:0.7rem; color:#64748b;">${new Date(enq.created_at).toLocaleDateString('en-IN', { day:'numeric', month:'short', hour:'2-digit', minute:'2-digit' })}</div>
                    <span style="font-size:0.68rem; color:#94a3b8;"><i class="fa-solid fa-globe"></i> ${enq.source}</span>
                </td>
                <td>
                    <strong style="color:#e2e8f0; font-size:0.85rem;">${enq.customer_name}</strong>
                    <div style="font-size:0.74rem; color:#94a3b8;"><i class="fa-solid fa-phone"></i> ${enq.customer_phone}</div>
                    <div style="font-size:0.72rem; color:#64748b;"><i class="fa-solid fa-location-dot"></i> ${enq.city || 'Location not specified'}</div>
                </td>
                <td>
                    <div style="display:flex; align-items:center; gap:8px;">
                        ${enq.product_image ? `<img src="${enq.product_image}" style="width:34px; height:42px; border-radius:4px; object-fit:cover;">` : ''}
                        <div>
                            <strong style="color:#fff; font-size:0.82rem; display:block; max-width:200px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">${enq.product_name}</strong>
                            <span style="font-size:0.72rem; color:#94a3b8;">Size: <strong>${enq.selected_size}</strong> &bull; Qty: <strong>${enq.quantity}</strong></span>
                        </div>
                    </div>
                </td>
                <td>
                    <strong style="color:#ff758f; font-size:0.92rem;">₹${parseFloat(enq.total_amount).toFixed(0)}</strong>
                </td>
                <td>
                    <span class="badge-status ${statusClass}">${enq.status}</span>
                    ${enq.contact_preference ? `<div style="font-size:0.68rem; color:#94a3b8; margin-top:2px;">Pref: ${enq.contact_preference}</div>` : ''}
                </td>
                <td>
                    <span class="badge-status ${payClass}">${enq.payment_status || 'Unpaid'}</span>
                </td>
                <td>
                    <div style="display:flex; gap:6px;">
                        <a href="https://wa.me/91${enq.customer_phone}?text=Namaste%20${encodeURIComponent(enq.customer_name)}%20ji,%20RedValley%20Fashion%20se%20aapki%20order%20enquiry%20${enq.enquiry_number}%20ke%20sambandh%20me%20sampark%20kar%20rahe%20hain." target="_blank" class="btn-admin" style="background:#25d366; color:#fff; padding:6px 9px; font-size:0.74rem;" title="Message on WhatsApp">
                            <i class="fa-brands fa-whatsapp"></i> Chat
                        </a>
                        <button class="btn-admin btn-secondary-admin" style="padding:6px 9px; font-size:0.74rem;" onclick="openEnquiryDetailsModal(${enq.id})" title="Update Status & Call Notes">
                            <i class="fa-solid fa-pen-to-square"></i>
                        </button>
                    </div>
                </td>
            </tr>
        `;
    }).join('');
}

// 4. Render Product Inventory Table
function renderProducts() {
    const tbody = document.getElementById('productsTableBody');
    if (!tbody) return;

    let list = [...state.products];

    if (state.productCategory !== 'all') {
        list = list.filter(p => p.category === state.productCategory);
    }

    if (state.productSearch) {
        const q = state.productSearch.toLowerCase();
        list = list.filter(p =>
            p.title.toLowerCase().includes(q) ||
            (p.sku && p.sku.toLowerCase().includes(q)) ||
            (p.colors && p.colors.toLowerCase().includes(q)) ||
            (p.fabric && p.fabric.toLowerCase().includes(q))
        );
    }

    if (list.length === 0) {
        tbody.innerHTML = `<tr><td colspan="7" style="text-align:center; padding:30px; color:#64748b;">No products found in inventory.</td></tr>`;
        return;
    }

    tbody.innerHTML = list.map(p => {
        const costPrice = parseFloat(p.cost_price || 0);
        const sellPrice = parseFloat(p.price || 0);
        const margin = Math.max(0, sellPrice - costPrice);
        const marginPercent = costPrice > 0 ? Math.round((margin / costPrice) * 100) : 100;
        const isLow = parseInt(p.stock_count) <= 5;

        return `
            <tr>
                <td>
                    <div style="display:flex; align-items:center; gap:12px;">
                        <img src="${resolveAdminImg(p.primary_image)}" onerror="this.src='../redvalley_logo.png'" style="width:44px; height:52px; border-radius:6px; object-fit:cover; background:#222;">
                        <div>
                            <strong style="color:#fff; font-size:0.84rem; display:block; max-width:250px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">${escapeHtml(p.title)}</strong>
                            <div style="font-size:0.7rem; color:#94a3b8; margin-top:2px;">
                                ${p.sku ? `<span style="background:rgba(201,24,74,0.18); color:#ff758f; padding:1px 6px; border-radius:4px; font-weight:700; margin-right:5px;">SKU: ${escapeHtml(p.sku)}</span>` : ''}
                                <span>Sizes: ${p.sizes ? (Array.isArray(p.sizes) ? p.sizes.join(', ') : p.sizes) : ''}</span>
                            </div>
                            <div style="font-size:0.69rem; color:#64748b; margin-top:2px;">
                                ${p.colors ? `Colours: <strong style="color:#cbd5e1;">${escapeHtml(p.colors)}</strong>` : ''}
                                ${p.fabric ? ` &bull; ${escapeHtml(p.fabric)}` : ''}
                                ${p.weight ? ` &bull; ${escapeHtml(p.weight)}` : ''}
                                ${p.dimensions ? ` (${escapeHtml(p.dimensions)})` : ''}
                            </div>
                        </div>
                    </div>
                </td>
                <td>
                    <span style="background:rgba(255,255,255,0.06); padding:3px 8px; border-radius:4px; font-size:0.72rem; text-transform:uppercase; font-weight:700;">${p.category}</span>
                </td>
                <td>
                    <span style="color:#94a3b8; font-size:0.85rem;">₹${costPrice.toFixed(0)}</span>
                </td>
                <td>
                    <strong style="color:#fff; font-size:0.88rem;">₹${sellPrice.toFixed(0)}</strong>
                    <span style="font-size:0.7rem; color:#64748b; text-decoration:line-through; margin-left:3px;">₹${parseFloat(p.mrp).toFixed(0)}</span>
                </td>
                <td>
                    <strong style="color:#10b981; font-size:0.82rem;">₹${margin.toFixed(0)}</strong>
                    <span style="font-size:0.68rem; color:#6ee7b7; display:block;">(+${marginPercent}%)</span>
                </td>
                <td>
                    <span style="font-weight:700; color:${isLow ? '#f43f5e' : '#10b981'}; font-size:0.82rem; background:${isLow ? 'rgba(244,63,94,0.1)' : 'rgba(16,185,129,0.1)'}; padding:2px 8px; border-radius:4px;">
                        ${p.stock_count} in stock
                    </span>
                </td>
                <td>
                    <div style="display:flex; gap:6px;">
                        <button class="btn-admin btn-secondary-admin" style="padding:5px 9px; font-size:0.72rem;" onclick="openEditProductModal(${p.id})" title="Edit Product">
                            <i class="fa-solid fa-pen"></i>
                        </button>
                        <button class="btn-admin" style="background:rgba(225,29,72,0.15); color:#f43f5e; padding:5px 9px; font-size:0.72rem; border:1px solid rgba(225,29,72,0.3);" onclick="deleteProduct(${p.id})" title="Delete">
                            <i class="fa-solid fa-trash"></i>
                        </button>
                    </div>
                </td>
            </tr>
        `;
    }).join('');
}

// 5. Render Customer Directory Table
function renderCustomers() {
    const tbody = document.getElementById('customersTableBody');
    if (!tbody) return;

    let list = [...state.customers];

    if (state.customerSearch) {
        const q = state.customerSearch.toLowerCase();
        list = list.filter(c => 
            c.name.toLowerCase().includes(q) || 
            c.phone.includes(q) || 
            (c.city && c.city.toLowerCase().includes(q))
        );
    }

    if (list.length === 0) {
        tbody.innerHTML = `<tr><td colspan="7" style="text-align:center; padding:30px; color:#64748b;">No customer records found.</td></tr>`;
        return;
    }

    tbody.innerHTML = list.map(c => {
        const due = floatval(c.balance_due || 0);
        return `
            <tr>
                <td>
                    <strong style="color:#fff; font-size:0.86rem;">${c.name}</strong>
                    ${c.notes ? `<div style="font-size:0.7rem; color:#94a3b8;">${c.notes}</div>` : ''}
                </td>
                <td>
                    <strong style="color:#e2e8f0; font-size:0.84rem;"><i class="fa-solid fa-phone"></i> ${c.phone}</strong>
                    ${c.email ? `<div style="font-size:0.7rem; color:#64748b;">${c.email}</div>` : ''}
                </td>
                <td>
                    <span style="font-size:0.82rem; color:#cbd5e1;">${c.city || 'India'}</span>
                    ${c.address ? `<div style="font-size:0.7rem; color:#64748b; max-width:200px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">${c.address}</div>` : ''}
                </td>
                <td>
                    <span style="font-weight:700; color:#fff;">${c.total_orders || 0}</span>
                </td>
                <td>
                    <strong style="color:#10b981;">₹${parseFloat(c.total_spent || 0).toFixed(0)}</strong>
                </td>
                <td>
                    <strong style="color:${due > 0 ? '#fbbf24' : '#64748b'}; font-size:0.88rem;">₹${due.toFixed(0)}</strong>
                    ${due > 0 ? `<span style="font-size:0.68rem; color:#fbbf24; display:block;">Receivable Due</span>` : ''}
                </td>
                <td>
                    <div style="display:flex; gap:6px; flex-wrap:wrap;">
                        <a href="https://wa.me/91${c.phone}?text=Hello%20${encodeURIComponent(c.name)},%20this%20is%20RedValley%20Fashion%20regarding%20your%20order%20and%20account." target="_blank" class="btn-admin" style="background:#25d366; color:#fff; padding:5px 8px; font-size:0.72rem;" title="WhatsApp">
                            <i class="fa-brands fa-whatsapp"></i> Chat
                        </a>
                        <button class="btn-admin btn-secondary-admin" style="padding:5px 8px; font-size:0.72rem;" onclick="viewDirectoryPartyLedger('customer', ${c.id}, '${encodeURIComponent(c.name)}', '${escapeHtml(c.phone || '')}')" title="View Chronological Ledger Statement">
                            <i class="fa-solid fa-book-open"></i> View Ledger
                        </button>
                        <button class="btn-admin btn-secondary-admin" style="padding:5px 8px; font-size:0.72rem;" onclick="openCustomerKhata(${c.id}, '${encodeURIComponent(c.name)}', '${c.phone}')" title="Post Payment / Account Entry">
                            <i class="fa-solid fa-receipt"></i> Receive
                        </button>
                    </div>
                </td>
            </tr>
        `;
    }).join('');
}

// 6. Render Vendor Directory Table
function renderVendors() {
    const tbody = document.getElementById('vendorsTableBody');
    if (!tbody) return;

    let list = [...state.vendors];

    if (state.vendorSearch) {
        const q = state.vendorSearch.toLowerCase();
        list = list.filter(v => 
            v.name.toLowerCase().includes(q) || 
            (v.company_name && v.company_name.toLowerCase().includes(q)) || 
            v.phone.includes(q) || 
            (v.city && v.city.toLowerCase().includes(q))
        );
    }

    if (list.length === 0) {
        tbody.innerHTML = `<tr><td colspan="7" style="text-align:center; padding:30px; color:#64748b;">No vendor records found.</td></tr>`;
        return;
    }

    tbody.innerHTML = list.map(v => {
        const due = floatval(v.balance_due || 0);
        return `
            <tr>
                <td>
                    <strong style="color:#fff; font-size:0.86rem;">${v.company_name || v.name}</strong>
                    <div style="font-size:0.72rem; color:#94a3b8;">Contact: ${v.name}</div>
                </td>
                <td>
                    <strong style="color:#e2e8f0; font-size:0.84rem;"><i class="fa-solid fa-phone"></i> ${v.phone}</strong>
                    ${v.email ? `<div style="font-size:0.7rem; color:#64748b;">${v.email}</div>` : ''}
                </td>
                <td>
                    <span style="font-size:0.82rem; color:#cbd5e1;">${v.city || 'Mandi'}</span>
                    ${v.address ? `<div style="font-size:0.7rem; color:#64748b; max-width:180px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">${v.address}</div>` : ''}
                </td>
                <td>
                    <span style="font-size:0.75rem; color:#94a3b8; font-family:monospace;">${v.gstin || 'Unregistered'}</span>
                </td>
                <td>
                    <strong style="color:#fff;">₹${parseFloat(v.total_purchases || 0).toFixed(0)}</strong>
                </td>
                <td>
                    <strong style="color:${due > 0 ? '#f43f5e' : '#10b981'}; font-size:0.9rem;">₹${due.toFixed(0)}</strong>
                    ${due > 0 ? `<span style="font-size:0.68rem; color:#f43f5e; display:block;">Payable Due</span>` : '<span style="font-size:0.68rem; color:#10b981; display:block;">Settled</span>'}
                </td>
                <td>
                    <div style="display:flex; gap:6px; flex-wrap:wrap;">
                        <a href="https://wa.me/91${v.phone}?text=Hello%20${encodeURIComponent(v.name)},%20this%20is%20RedValley%20Fashion%20regarding%20inventory%20supplies%20and%20billing." target="_blank" class="btn-admin" style="background:#25d366; color:#fff; padding:5px 8px; font-size:0.72rem;" title="WhatsApp">
                            <i class="fa-brands fa-whatsapp"></i> Chat
                        </a>
                        <button class="btn-admin btn-secondary-admin" style="padding:5px 8px; font-size:0.72rem;" onclick="viewDirectoryPartyLedger('vendor', ${v.id}, '${encodeURIComponent(v.company_name || v.name)}', '${escapeHtml(v.phone || '')}')" title="View Chronological Ledger Statement">
                            <i class="fa-solid fa-book-open"></i> View Ledger
                        </button>
                        <button class="btn-admin btn-secondary-admin" style="padding:5px 8px; font-size:0.72rem;" onclick="openVendorKhata(${v.id}, '${encodeURIComponent(v.name)}', '${v.phone}')" title="Disburse Payment / Record Entry">
                            <i class="fa-solid fa-receipt"></i> Pay
                        </button>
                        <button class="btn-admin btn-secondary-admin" style="padding:5px 8px; font-size:0.72rem;" onclick="openEditVendorModal(${v.id})" title="Edit Vendor Details">
                            <i class="fa-solid fa-pen"></i>
                        </button>
                    </div>
                </td>
            </tr>
        `;
    }).join('');
}

// 7. Render Purchases Table
function renderPurchases() {
    const tbody = document.getElementById('purchasesTableBody');
    if (!tbody) return;

    let list = [...state.purchases];

    if (state.purchaseVendor > 0) {
        list = list.filter(p => parseInt(p.vendor_id) === state.purchaseVendor);
    }

    if (state.purchaseSearch) {
        const q = state.purchaseSearch.toLowerCase();
        list = list.filter(p => 
            p.invoice_no.toLowerCase().includes(q) || 
            p.vendor_name.toLowerCase().includes(q) || 
            (p.items_summary && p.items_summary.toLowerCase().includes(q))
        );
    }

    if (list.length === 0) {
        tbody.innerHTML = `<tr><td colspan="8" style="text-align:center; padding:30px; color:#64748b;">No purchase bills recorded.</td></tr>`;
        return;
    }

    tbody.innerHTML = list.map(p => {
        const statusClass = 'status-' + (p.payment_status || 'Paid');
        return `
            <tr>
                <td>
                    <strong style="color:#fff; font-size:0.86rem;">${p.invoice_no}</strong>
                </td>
                <td>
                    <strong style="color:#e2e8f0; font-size:0.84rem;">${p.vendor_name}</strong>
                </td>
                <td>
                    <span style="font-size:0.78rem; color:#94a3b8;">${new Date(p.purchase_date).toLocaleDateString('en-IN', { day:'numeric', month:'short', year:'numeric' })}</span>
                </td>
                <td>
                    <span style="font-size:0.8rem; color:#cbd5e1; max-width:220px; display:block; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">${p.items_summary || 'General fabrics / dresses'}</span>
                    ${p.notes ? `<div style="font-size:0.7rem; color:#64748b;">${p.notes}</div>` : ''}
                </td>
                <td>
                    <strong style="color:#fff; font-size:0.88rem;">₹${parseFloat(p.total_amount).toFixed(0)}</strong>
                </td>
                <td>
                    <span style="color:#10b981; font-weight:700;">₹${parseFloat(p.paid_amount || 0).toFixed(0)}</span>
                </td>
                <td>
                    <strong style="color:${parseFloat(p.balance_due) > 0 ? '#f43f5e' : '#64748b'};">₹${parseFloat(p.balance_due || 0).toFixed(0)}</strong>
                </td>
                <td>
                    <span class="badge-status ${statusClass}">${p.payment_status}</span>
                </td>
                <td>
                    <button class="btn-admin btn-secondary-admin" style="padding:5px 9px; font-size:0.74rem;" onclick="viewPurchaseInvoice(${p.id})" title="View & Print Purchase Invoice">
                        <i class="fa-solid fa-file-invoice"></i> Bill / Invoice
                    </button>
                </td>
            </tr>
        `;
    }).join('');
}

// 8. Render Accounts Ledger (Grouped Latest Summary + Drill-Down Old-to-New Party Statement)
function getLedgerPartyKey(entry) {
    const pid = parseInt(entry.party_id || 0);
    const ptype = entry.party_type || 'customer';
    if (pid > 0) {
        return `id:${ptype}:${pid}`;
    }
    return `name:${ptype}:${(entry.party_name || 'unknown').trim().toLowerCase()}`;
}

function buildLedgerPartyGroups() {
    // Sort newest first so the first entry seen per party is guaranteed to be the latest transaction
    const sortedNewest = [...state.ledger].sort((a, b) => {
        const da = new Date(a.entry_date).getTime() || 0;
        const db = new Date(b.entry_date).getTime() || 0;
        if (db !== da) return db - da;
        return (parseInt(b.id) || 0) - (parseInt(a.id) || 0);
    });

    const groups = {};
    sortedNewest.forEach(entry => {
        const key = getLedgerPartyKey(entry);
        const pid = parseInt(entry.party_id || 0);
        const deb = parseFloat(entry.debit || 0);
        const cred = parseFloat(entry.credit || 0);

        if (!groups[key]) {
            let liveParty = null;
            if (pid > 0) {
                liveParty = entry.party_type === 'customer'
                    ? state.customers.find(c => parseInt(c.id) === pid)
                    : state.vendors.find(v => parseInt(v.id) === pid);
            }

            groups[key] = {
                key,
                party_type: entry.party_type || 'customer',
                party_id: pid,
                party_name: (liveParty && (liveParty.company_name || liveParty.name)) || entry.party_name || 'Unknown Party',
                contact_name: (liveParty && liveParty.name) || entry.party_name || '',
                party_phone: (liveParty && liveParty.phone) || entry.party_phone || '',
                city: liveParty ? (liveParty.city || '') : '',
                gstin: liveParty ? (liveParty.gstin || '') : '',
                currentBalance: liveParty ? parseFloat(liveParty.balance_due || 0) : parseFloat(entry.balance || 0),
                latestEntry: entry,
                entries: [],
                totalDebit: 0,
                totalCredit: 0
            };
        }

        groups[key].entries.push(entry);
        groups[key].totalDebit += deb;
        groups[key].totalCredit += cred;
    });

    state.ledgerPartyGroups = groups;
    return groups;
}

function renderLedger() {
    const summaryView = document.getElementById('ledgerSummaryView');
    const detailView = document.getElementById('ledgerPartyDetailView');
    const tbody = document.getElementById('ledgerTableBody');
    if (!tbody) return;

    const groups = buildLedgerPartyGroups();

    // If a specific customer/vendor ledger is open, render their Old-to-New statement
    if (state.selectedLedgerPartyKey && groups[state.selectedLedgerPartyKey]) {
        if (summaryView) summaryView.style.display = 'none';
        if (detailView) detailView.style.display = 'block';
        renderPartyLedgerDetail(state.selectedLedgerPartyKey);
        return;
    }

    // Otherwise show main summary view (one latest transaction per party)
    state.selectedLedgerPartyKey = null;
    if (summaryView) summaryView.style.display = 'block';
    if (detailView) detailView.style.display = 'none';

    let partyList = Object.values(groups);

    if (state.ledgerPartyType !== 'all') {
        partyList = partyList.filter(g => g.party_type === state.ledgerPartyType);
    }

    if (state.ledgerSearch) {
        const q = state.ledgerSearch.toLowerCase();
        partyList = partyList.filter(g =>
            g.party_name.toLowerCase().includes(q) ||
            (g.contact_name && g.contact_name.toLowerCase().includes(q)) ||
            (g.party_phone && g.party_phone.toLowerCase().includes(q)) ||
            g.entries.some(e =>
                (e.reference_no && e.reference_no.toLowerCase().includes(q)) ||
                (e.description && e.description.toLowerCase().includes(q))
            )
        );
    }

    // Sort parties by latest transaction date descending
    partyList.sort((a, b) => {
        const da = new Date(a.latestEntry.entry_date).getTime() || 0;
        const db = new Date(b.latestEntry.entry_date).getTime() || 0;
        if (db !== da) return db - da;
        return (parseInt(b.latestEntry.id) || 0) - (parseInt(a.latestEntry.id) || 0);
    });

    let totDebit = 0;
    let totCredit = 0;
    partyList.forEach(g => {
        totDebit += g.totalDebit;
        totCredit += g.totalCredit;
    });

    const debEl = document.getElementById('ledgerTotalDebit');
    const credEl = document.getElementById('ledgerTotalCredit');
    const balEl = document.getElementById('ledgerNetBalance');

    if (debEl) debEl.textContent = '₹' + totDebit.toLocaleString('en-IN', { maximumFractionDigits: 0 });
    if (credEl) credEl.textContent = '₹' + totCredit.toLocaleString('en-IN', { maximumFractionDigits: 0 });
    if (balEl) {
        const net = totDebit - totCredit;
        balEl.textContent = (net >= 0 ? '+' : '') + '₹' + net.toLocaleString('en-IN', { maximumFractionDigits: 0 });
        balEl.style.color = net >= 0 ? '#10b981' : '#f43f5e';
    }

    if (partyList.length === 0) {
        tbody.innerHTML = `<tr><td colspan="7" style="text-align:center; padding:30px; color:#64748b;">No customer or vendor ledger accounts found.</td></tr>`;
        return;
    }

    tbody.innerHTML = partyList.map(group => {
        const entry = group.latestEntry;
        const deb = parseFloat(entry.debit || 0);
        const cred = parseFloat(entry.credit || 0);
        const isCustomer = group.party_type === 'customer';
        const txAmount = deb > 0 ? deb : cred;
        const bal = parseFloat(group.currentBalance || 0);
        const encKey = encodeURIComponent(group.key).replace(/'/g, '%27');
        const formattedDate = new Date(entry.entry_date).toLocaleDateString('en-IN', { day: 'numeric', month: 'short', year: 'numeric' });

        return `
            <tr>
                <td>
                    <span style="font-size:0.78rem; color:#e2e8f0; font-weight:600; display:block;">${formattedDate}</span>
                    <span style="font-size:0.68rem; color:#94a3b8; background:rgba(255,255,255,0.06); padding:1px 6px; border-radius:4px; display:inline-block; margin-top:3px;">
                        ${group.entries.length} ${group.entries.length === 1 ? 'Entry' : 'Entries'} Total
                    </span>
                </td>
                <td>
                    <strong style="color:#fff; font-size:0.86rem;">${escapeHtml(group.party_name)}</strong>
                    ${group.party_phone ? `<div style="font-size:0.7rem; color:#64748b;"><i class="fa-solid fa-phone"></i> ${escapeHtml(group.party_phone)}</div>` : ''}
                </td>
                <td>
                    <span style="font-size:0.72rem; padding:2px 7px; border-radius:4px; font-weight:700; background:${isCustomer ? 'rgba(59,130,246,0.15)' : 'rgba(245,158,11,0.15)'}; color:${isCustomer ? '#60a5fa' : '#fbbf24'};">
                        ${isCustomer ? 'Customer' : 'Vendor'}
                    </span>
                </td>
                <td>
                    <strong style="color:#e2e8f0; font-size:0.8rem; display:block;">${escapeHtml(entry.entry_type)}</strong>
                    ${deb > 0
                        ? `<span style="color:#10b981; font-weight:800; font-size:0.86rem;">+ ₹${txAmount.toFixed(0)} <small style="font-weight:500;">(Dr)</small></span>`
                        : `<span style="color:#f43f5e; font-weight:800; font-size:0.86rem;">- ₹${txAmount.toFixed(0)} <small style="font-weight:500;">(Cr)</small></span>`
                    }
                </td>
                <td>
                    <strong style="color:${bal > 0 ? (isCustomer ? '#fbbf24' : '#f43f5e') : '#10b981'}; font-size:0.9rem;">₹${bal.toFixed(0)}</strong>
                    <div style="font-size:0.68rem; color:${bal > 0 ? '#94a3b8' : '#10b981'};">
                        ${bal > 0 ? (isCustomer ? 'Receivable Due' : 'Payable Due') : 'Settled'}
                    </div>
                </td>
                <td>
                    <span style="font-size:0.78rem; color:#cbd5e1; max-width:210px; display:block; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">${escapeHtml(entry.description || '-')}</span>
                    ${entry.reference_no ? `<span style="font-size:0.7rem; color:#94a3b8; display:block;">Ref: ${escapeHtml(entry.reference_no)}</span>` : ''}
                </td>
                <td>
                    <div style="display:flex; gap:6px; flex-wrap:wrap;">
                        <button class="btn-admin btn-primary-admin" style="padding:5px 10px; font-size:0.74rem;" onclick="openPartyLedger('${encKey}')" title="View Complete Chronological Ledger (Old to New)">
                            <i class="fa-solid fa-book-open"></i> View Ledger
                        </button>
                        <button class="btn-admin btn-secondary-admin" style="padding:5px 9px; font-size:0.74rem;" onclick="viewLedgerReceipt(${entry.id})" title="View Latest Payment Receipt">
                            <i class="fa-solid fa-receipt"></i> Receipt
                        </button>
                    </div>
                </td>
            </tr>
        `;
    }).join('');
}

function openPartyLedger(encodedKey) {
    state.selectedLedgerPartyKey = decodeURIComponent(encodedKey);
    renderLedger();
    const tab = document.getElementById('tab-ledger');
    if (tab) tab.scrollIntoView({ behavior: 'smooth', block: 'start' });
}

function closePartyLedger() {
    state.selectedLedgerPartyKey = null;
    renderLedger();
}

function renderPartyLedgerDetail(partyKey) {
    const group = state.ledgerPartyGroups[partyKey];
    if (!group) {
        closePartyLedger();
        return;
    }

    const isCustomer = group.party_type === 'customer';
    const nameEl = document.getElementById('partyLedgerNameHeading');
    const badgeEl = document.getElementById('partyLedgerTypeBadge');
    const metaEl = document.getElementById('partyLedgerMetaInfo');
    const debEl = document.getElementById('partyLedgerTotalDebit');
    const credEl = document.getElementById('partyLedgerTotalCredit');
    const balEl = document.getElementById('partyLedgerNetBalance');
    const countEl = document.getElementById('partyLedgerTxCount');
    const waEl = document.getElementById('partyLedgerWhatsAppBtn');
    const tbody = document.getElementById('partyLedgerTableBody');

    if (nameEl) nameEl.textContent = group.party_name;
    if (badgeEl) {
        badgeEl.textContent = isCustomer ? 'Customer Account' : 'Vendor Account';
        badgeEl.style.background = isCustomer ? 'rgba(59,130,246,0.18)' : 'rgba(245,158,11,0.18)';
        badgeEl.style.color = isCustomer ? '#60a5fa' : '#fbbf24';
    }

    const metaParts = [];
    if (group.party_phone) metaParts.push(`Phone: ${group.party_phone}`);
    if (group.city) metaParts.push(`City: ${group.city}`);
    if (group.gstin) metaParts.push(`GSTIN: ${group.gstin}`);
    if (metaEl) metaEl.textContent = metaParts.length ? metaParts.join('  •  ') : 'Complete Chronological Account Statement (Oldest to Newest)';

    const curBal = parseFloat(group.currentBalance || 0);
    if (debEl) debEl.textContent = '₹' + group.totalDebit.toLocaleString('en-IN', { maximumFractionDigits: 0 });
    if (credEl) credEl.textContent = '₹' + group.totalCredit.toLocaleString('en-IN', { maximumFractionDigits: 0 });
    if (balEl) {
        balEl.textContent = '₹' + curBal.toLocaleString('en-IN', { maximumFractionDigits: 0 });
        balEl.style.color = curBal > 0 ? (isCustomer ? '#fbbf24' : '#f43f5e') : '#10b981';
    }
    if (countEl) countEl.textContent = group.entries.length;

    if (waEl) {
        const s = state.settings || {};
        const storeName = s.store_name || 'RedValley Fashion';
        const msg = encodeURIComponent(`Dear ${group.party_name},\nAccount Statement Summary from ${storeName}:\n\nTotal Transactions: ${group.entries.length}\nTotal Debit: Rs. ${group.totalDebit.toFixed(0)}\nTotal Credit: Rs. ${group.totalCredit.toFixed(0)}\nCurrent Outstanding Balance: Rs. ${curBal.toFixed(0)}\n\nRegards,\n${storeName}`);
        waEl.href = group.party_phone ? `https://wa.me/91${group.party_phone}?text=${msg}` : `https://wa.me/?text=${msg}`;
    }

    // Sort Oldest to Newest ("old se leke new tak")
    const chronological = [...group.entries].sort((a, b) => {
        const da = new Date(a.entry_date).getTime() || 0;
        const db = new Date(b.entry_date).getTime() || 0;
        if (da !== db) return da - db;
        return (parseInt(a.id) || 0) - (parseInt(b.id) || 0);
    });

    if (!tbody) return;
    if (chronological.length === 0) {
        tbody.innerHTML = `<tr><td colspan="8" style="text-align:center; padding:30px; color:#64748b;">No transactions found for this account.</td></tr>`;
        return;
    }

    tbody.innerHTML = chronological.map((entry, idx) => {
        const deb = parseFloat(entry.debit || 0);
        const cred = parseFloat(entry.credit || 0);
        const formattedDate = new Date(entry.entry_date).toLocaleDateString('en-IN', { day: 'numeric', month: 'short', year: 'numeric' });
        return `
            <tr>
                <td style="color:#64748b; font-weight:700; font-size:0.78rem;">${idx + 1}</td>
                <td>
                    <span style="font-size:0.8rem; color:#e2e8f0; font-weight:600;">${formattedDate}</span>
                </td>
                <td>
                    <strong style="color:#e2e8f0; font-size:0.82rem;">${escapeHtml(entry.entry_type)}</strong>
                </td>
                <td>
                    ${deb > 0 ? `<strong style="color:#10b981; font-size:0.88rem;">₹${deb.toFixed(0)}</strong>` : '<span style="color:#64748b;">-</span>'}
                </td>
                <td>
                    ${cred > 0 ? `<strong style="color:#f43f5e; font-size:0.88rem;">₹${cred.toFixed(0)}</strong>` : '<span style="color:#64748b;">-</span>'}
                </td>
                <td>
                    <strong style="color:#fff; font-size:0.86rem;">₹${parseFloat(entry.balance || 0).toFixed(0)}</strong>
                </td>
                <td>
                    <span style="font-size:0.78rem; color:#cbd5e1;">${escapeHtml(entry.description || '-')}</span>
                    ${entry.reference_no ? `<span style="font-size:0.7rem; color:#94a3b8; display:block;">Ref: ${escapeHtml(entry.reference_no)}</span>` : ''}
                </td>
                <td>
                    <button class="btn-admin btn-secondary-admin" style="padding:5px 9px; font-size:0.74rem;" onclick="viewLedgerReceipt(${entry.id})" title="View & Print Payment Receipt">
                        <i class="fa-solid fa-receipt"></i> Receipt
                    </button>
                </td>
            </tr>
        `;
    }).join('');
}

function openRecordForSelectedParty() {
    const group = state.ledgerPartyGroups[state.selectedLedgerPartyKey];
    if (!group) {
        openAddLedgerModal();
        return;
    }
    if (group.party_id > 0) {
        if (group.party_type === 'customer') {
            openCustomerKhata(group.party_id, encodeURIComponent(group.contact_name || group.party_name), group.party_phone || '');
        } else {
            openVendorKhata(group.party_id, encodeURIComponent(group.contact_name || group.party_name), group.party_phone || '');
        }
    } else {
        openAddLedgerModal();
        document.getElementById('ledPartyType').value = group.party_type;
        switchLedgerPartyOptions();
        document.getElementById('ledPartyName').value = group.party_name;
        document.getElementById('ledPartyPhone').value = group.party_phone || '';
        document.getElementById('ledEntryType').value = group.party_type === 'customer' ? 'Payment Received' : 'Payment Paid';
    }
}

function viewDirectoryPartyLedger(partyType, partyId, encName, phone) {
    const partyKey = `id:${partyType}:${parseInt(partyId)}`;
    const groups = buildLedgerPartyGroups();
    if (!groups[partyKey]) {
        // Fallback: if this customer/vendor has no transactions yet, open the modal to record first entry
        const name = decodeURIComponent(encName);
        if (confirm(`No ledger transactions exist yet for ${name}. Do you want to record an opening payment / entry now?`)) {
            if (partyType === 'customer') {
                openCustomerKhata(partyId, encName, phone);
            } else {
                openVendorKhata(partyId, encName, phone);
            }
        }
        return;
    }
    state.selectedLedgerPartyKey = partyKey;
    switchAdminTab('ledger');
    renderLedger();
}

function printPartyLedgerStatement() {
    const group = state.ledgerPartyGroups[state.selectedLedgerPartyKey];
    if (!group) return;

    const s = state.settings || {};
    const storeName = s.store_name || 'RedValley Fashion';
    const storePhone = s.phone || '9935904494';
    const storeAddress = s.address || 'Plot no 14, shagun vihar colony near Amrai gaon, takrohi bazar, indra nagar lucknow 226028';
    const logoUrl = s.logo_url ? (s.logo_url.startsWith('http') || s.logo_url.startsWith('data:') ? s.logo_url : '../' + s.logo_url) : '../redvalley_logo.png';

    const chronological = [...group.entries].sort((a, b) => {
        const da = new Date(a.entry_date).getTime() || 0;
        const db = new Date(b.entry_date).getTime() || 0;
        if (da !== db) return da - db;
        return (parseInt(a.id) || 0) - (parseInt(b.id) || 0);
    });

    const isCustomer = group.party_type === 'customer';
    const curBal = parseFloat(group.currentBalance || 0);
    const todayStr = new Date().toLocaleDateString('en-IN', { day: 'numeric', month: 'short', year: 'numeric' });

    const rowsHtml = chronological.map((entry, i) => {
        const deb = parseFloat(entry.debit || 0);
        const cred = parseFloat(entry.credit || 0);
        const dt = new Date(entry.entry_date).toLocaleDateString('en-IN', { day: 'numeric', month: 'short', year: 'numeric' });
        return `
            <tr>
                <td>${i + 1}</td>
                <td>${dt}</td>
                <td><strong>${escapeHtml(entry.entry_type)}</strong></td>
                <td>${escapeHtml(entry.description || '-')}${entry.reference_no ? `<br><small style="color:#64748b;">Ref: ${escapeHtml(entry.reference_no)}</small>` : ''}</td>
                <td style="text-align:right; color:#16a34a; font-weight:700;">${deb > 0 ? '₹' + deb.toFixed(2) : '-'}</td>
                <td style="text-align:right; color:#dc2626; font-weight:700;">${cred > 0 ? '₹' + cred.toFixed(2) : '-'}</td>
                <td style="text-align:right; font-weight:700;">₹${parseFloat(entry.balance || 0).toFixed(2)}</td>
            </tr>
        `;
    }).join('');

    const html = `
        <div class="printable-document">
            <div class="inv-header">
                <div class="inv-brand-box">
                    <img src="${logoUrl}" alt="${escapeHtml(storeName)}" class="inv-logo-img">
                    <div>
                        <div class="inv-store-name">${escapeHtml(storeName)}</div>
                        <div class="inv-store-tag">Official Chronological Account Ledger Statement</div>
                        <div style="font-size:0.75rem; color:#64748b; margin-top:3px; max-width:320px;">
                            ${escapeHtml(storeAddress)} &bull; Ph: ${escapeHtml(storePhone)}
                        </div>
                    </div>
                </div>
                <div class="inv-title-badge">
                    <h2>Account Statement</h2>
                    <div class="inv-no">${isCustomer ? 'Customer Ledger' : 'Vendor Ledger'}</div>
                    <div style="font-size:0.75rem; color:#64748b; margin-top:4px;">Generated: <strong>${todayStr}</strong></div>
                </div>
            </div>

            <div class="inv-meta-grid">
                <div class="inv-card-box">
                    <strong class="box-title">Account Holder Details</strong>
                    <h4>${escapeHtml(group.party_name)}</h4>
                    <div>Account Type: <strong>${isCustomer ? 'Customer Account' : 'Vendor Account'}</strong></div>
                    ${group.party_phone ? `<div>Mobile: <strong>${escapeHtml(group.party_phone)}</strong></div>` : ''}
                    ${group.gstin ? `<div>GSTIN: <strong>${escapeHtml(group.gstin)}</strong></div>` : ''}
                </div>
                <div class="inv-card-box">
                    <strong class="box-title">Statement Summary (Oldest to Newest)</strong>
                    <div>Total Transactions: <strong>${chronological.length}</strong></div>
                    <div>Total Debit: <strong style="color:#16a34a;">₹${group.totalDebit.toFixed(2)}</strong></div>
                    <div>Total Credit: <strong style="color:#dc2626;">₹${group.totalCredit.toFixed(2)}</strong></div>
                    <div>Outstanding Balance: <strong style="color:${curBal > 0 ? '#dc2626' : '#16a34a'};">₹${curBal.toFixed(2)}</strong></div>
                </div>
            </div>

            <table class="inv-table">
                <thead>
                    <tr>
                        <th style="width:36px;">#</th>
                        <th style="width:95px;">Date</th>
                        <th>Type</th>
                        <th>Particulars / Reference</th>
                        <th style="text-align:right;">Debit (+)</th>
                        <th style="text-align:right;">Credit (-)</th>
                        <th style="text-align:right;">Balance</th>
                    </tr>
                </thead>
                <tbody>
                    ${rowsHtml}
                </tbody>
            </table>

            <div class="inv-footer-signatures">
                <div style="font-size:0.75rem; color:#64748b; max-width:320px;">
                    <div>&bull; Chronological ledger statement ordered Oldest to Newest.</div>
                    <div>&bull; Official ERP account record of ${escapeHtml(storeName)}.</div>
                </div>
                <div class="inv-sign-box">
                    <div class="inv-sign-line"></div>
                    <div class="inv-sign-label">Authorized Signatory<br><strong>${escapeHtml(storeName)}</strong></div>
                </div>
            </div>
        </div>
    `;

    const printContainer = document.getElementById('partyLedgerPrintArea');
    if (printContainer) {
        printContainer.innerHTML = html;
        printInvoiceDocument('partyLedgerPrintArea');
    }
}

// 8. Render Categories Table
function renderCategories() {
    const tbody = document.getElementById('categoriesTableBody');
    if (!tbody) return;

    if (!state.categories || state.categories.length === 0) {
        tbody.innerHTML = `<tr><td colspan="7" style="text-align:center; padding:30px; color:#64748b;">No categories defined yet. Click "Add New Category" above.</td></tr>`;
        return;
    }

    tbody.innerHTML = state.categories.map(c => `
        <tr>
            <td>
                <div style="display:flex; align-items:center; gap:12px;">
                    <img src="${resolveAdminImg(c.image_url)}" onerror="this.src='../redvalley_logo.png'" style="width:42px; height:42px; border-radius:50%; object-fit:cover; border:2px solid #fff; box-shadow:0 2px 8px rgba(0,0,0,0.2);">
                    <div>
                        <strong style="color:#fff; font-size:0.86rem; display:block;">${c.name}</strong>
                        <span style="font-size:0.7rem; color:#64748b;">ID: #${c.id}</span>
                    </div>
                </div>
            </td>
            <td>
                <code style="background:#0f121d; color:#60a5fa; padding:3px 7px; border-radius:4px; font-size:0.76rem;">${c.slug}</code>
            </td>
            <td>
                <span style="color:#10b981; font-weight:700; font-size:0.8rem;">${c.offer_text || '-'}</span>
            </td>
            <td>
                <span style="background:rgba(255,255,255,0.06); padding:2px 8px; border-radius:12px; font-size:0.72rem; color:#cbd5e1;">${c.badge_pill || '-'}</span>
            </td>
            <td>
                <span style="color:#94a3b8; font-size:0.82rem;">${c.sort_order || 0}</span>
            </td>
            <td>
                <span style="padding:2px 8px; border-radius:4px; font-size:0.72rem; font-weight:700; background:${c.is_active == 1 ? 'rgba(16,185,129,0.15)' : 'rgba(244,63,94,0.15)'}; color:${c.is_active == 1 ? '#10b981' : '#f43f5e'};">
                    ${c.is_active == 1 ? 'Active' : 'Inactive'}
                </span>
            </td>
            <td>
                <div style="display:flex; gap:6px;">
                    <button class="btn-admin btn-secondary-admin" style="padding:5px 9px; font-size:0.72rem;" onclick="openEditCategoryModal(${c.id})" title="Edit Category">
                        <i class="fa-solid fa-pen"></i>
                    </button>
                    <button class="btn-admin" style="background:rgba(225,29,72,0.15); color:#f43f5e; padding:5px 9px; font-size:0.72rem; border:1px solid rgba(225,29,72,0.3);" onclick="deleteCategory(${c.id})" title="Delete">
                        <i class="fa-solid fa-trash"></i>
                    </button>
                </div>
            </td>
        </tr>
    `).join('');
}

// Category modal actions
function openAddCategoryModal() {
    document.getElementById('categoryModalTitle').textContent = 'Add New Category';
    document.getElementById('categoryIdInput').value = '';
    document.getElementById('categoryForm').reset();
    document.getElementById('catIsActive').value = '1';
    openAdminModal('categoryModal');
}

function openEditCategoryModal(id) {
    const cat = state.categories.find(c => c.id === id);
    if (!cat) return;

    document.getElementById('categoryModalTitle').textContent = 'Edit Category #' + id;
    document.getElementById('categoryIdInput').value = cat.id;
    document.getElementById('catName').value = cat.name;
    document.getElementById('catSlug').value = cat.slug;
    document.getElementById('catOffer').value = cat.offer_text || '';
    document.getElementById('catBadgePill').value = cat.badge_pill || '';
    document.getElementById('catImageUrl').value = cat.image_url;
    document.getElementById('catSortOrder').value = cat.sort_order || 0;
    document.getElementById('catIsActive').value = cat.is_active !== undefined ? cat.is_active : 1;

    openAdminModal('categoryModal');
}

function autoSlugCategory(name) {
    const slugInput = document.getElementById('catSlug');
    if (slugInput && !document.getElementById('categoryIdInput').value) {
        slugInput.value = name.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/(^-|-$)/g, '');
    }
}

async function saveCategory(e) {
    e.preventDefault();
    const id = document.getElementById('categoryIdInput').value;
    const isEdit = id && parseInt(id) > 0;

    const payload = {
        name: document.getElementById('catName').value.trim(),
        slug: document.getElementById('catSlug').value.trim(),
        offer_text: document.getElementById('catOffer').value.trim(),
        badge_pill: document.getElementById('catBadgePill').value.trim(),
        image_url: document.getElementById('catImageUrl').value.trim(),
        sort_order: parseInt(document.getElementById('catSortOrder').value) || 0,
        is_active: parseInt(document.getElementById('catIsActive').value) || 1
    };

    if (isEdit) payload.id = parseInt(id);

    try {
        const res = await fetch('../api/categories.php', {
            method: isEdit ? 'PUT' : 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload)
        });
        const data = await res.json();
        if (data.success) {
            closeAdminModal('categoryModal');
            await fetchCategories();
            renderCategories();
            populateSelectDropdowns();
            alert('Category saved successfully!');
        } else {
            alert(data.message || 'Operation failed');
        }
    } catch (err) {
        alert('Server communication error.');
    }
}



async function deleteCategory(id) {
    if (!confirm('Are you sure you want to delete category #' + id + '?')) return;
    try {
        const res = await fetch('../api/categories.php?id=' + id, { method: 'DELETE' });
        const data = await res.json();
        if (data.success) {
            await fetchCategories();
            renderCategories();
            populateSelectDropdowns();
        } else {
            alert(data.message || 'Failed to delete');
        }
    } catch (err) {
        alert('Server error.');
    }
}

// Render Website Management / Settings Form
function renderSettings() {
    const s = state.settings;
    if (!s || !s.store_name) return;

    const setStoreName = document.getElementById('setStoreName');
    if (setStoreName) setStoreName.value = s.store_name || 'RedValley';
    const setTagline = document.getElementById('setTagline');
    if (setTagline) setTagline.value = s.tagline || '';
    const setPhone = document.getElementById('setPhone');
    if (setPhone) setPhone.value = s.phone || '';
    const setWhatsApp = document.getElementById('setWhatsApp');
    if (setWhatsApp) setWhatsApp.value = s.whatsapp_number || s.phone || '';
    const setEmail = document.getElementById('setEmail');
    if (setEmail) setEmail.value = s.email || '';
    const setAddress = document.getElementById('setAddress');
    if (setAddress) setAddress.value = s.address || '';
    const setAnnBadge = document.getElementById('setAnnBadge');
    if (setAnnBadge) setAnnBadge.value = s.announcement_badge || '';
    const setAnnText = document.getElementById('setAnnText');
    if (setAnnText) setAnnText.value = s.announcement_text || '';
    const setPrimaryCoupon = document.getElementById('setPrimaryCoupon');
    if (setPrimaryCoupon) setPrimaryCoupon.value = s.primary_coupon || '';
    const setCouponDiscText = document.getElementById('setCouponDiscText');
    if (setCouponDiscText) setCouponDiscText.value = s.coupon_discount_text || '';

    // Active / Inactive Visibility Toggles
    const setAnnActive = document.getElementById('setAnnActive');
    if (setAnnActive) setAnnActive.checked = s.announcement_active !== undefined ? (parseInt(s.announcement_active) === 1) : true;
    const setCouponActive = document.getElementById('setCouponActive');
    if (setCouponActive) setCouponActive.checked = s.coupon_active !== undefined ? (parseInt(s.coupon_active) === 1) : true;
    const setFlashActive = document.getElementById('setFlashActive');
    if (setFlashActive) setFlashActive.checked = s.flash_deal_active !== undefined ? (parseInt(s.flash_deal_active) === 1) : true;

    const previewImg = document.getElementById('settingsLogoPreview');
    if (previewImg && s.logo_url) {
        previewImg.src = s.logo_url.startsWith('http') || s.logo_url.startsWith('data:') ? s.logo_url : '../' + s.logo_url;
    }
}

// Render Hero Section Slides in Admin Panel
function renderHeroSlides() {
    const tbody = document.getElementById('heroSlidesTableBody');
    if (!tbody) return;

    if (!state.heroSlides || state.heroSlides.length === 0) {
        tbody.innerHTML = `<tr><td colspan="7" style="text-align:center; padding:30px; color:#64748b;">No hero slides found. Click "Add New Slide" to create one.</td></tr>`;
        return;
    }

    tbody.innerHTML = state.heroSlides.map(s => `
        <tr>
            <td>
                <img src="${resolveAdminImg(s.image_url || s.bg_image)}" alt="Slide Preview" class="hero-slide-preview-thumb" onerror="this.src='../redvalley_logo.png'">
            </td>
            <td>
                <span class="hero-badge-pill">${s.badge_text || 'Featured'}</span>
                <div style="font-weight:700; color:#fff; font-size:0.88rem; margin-top:2px;">${s.title}</div>
            </td>
            <td>
                <div style="font-size:0.75rem; color:#94a3b8; max-width:260px; line-height:1.4;">${s.description}</div>
            </td>
            <td>
                <span class="hero-cta-pill"><i class="fa-solid fa-arrow-pointer"></i> ${s.btn1_text || 'Button 1'}</span>
                ${s.btn2_text ? `<span class="hero-cta-pill"><i class="fa-solid fa-arrow-pointer"></i> ${s.btn2_text}</span>` : ''}
            </td>
            <td>
                <span style="color:#94a3b8; font-weight:700;">${s.sort_order !== undefined ? s.sort_order : (s.slide_order || 0)}</span>
            </td>
            <td>
                <span style="padding:2px 8px; border-radius:4px; font-size:0.72rem; font-weight:700; background:${s.is_active == 1 ? 'rgba(16,185,129,0.15)' : 'rgba(244,63,94,0.15)'}; color:${s.is_active == 1 ? '#10b981' : '#f43f5e'};">
                    ${s.is_active == 1 ? 'Active' : 'Inactive'}
                </span>
            </td>
            <td>
                <div style="display:flex; gap:6px;">
                    <button class="btn-admin btn-secondary-admin" style="padding:5px 9px; font-size:0.72rem;" onclick="openEditHeroSlideModal(${s.id})" title="Edit Slide">
                        <i class="fa-solid fa-pen"></i> Edit
                    </button>
                    <button class="btn-admin" style="background:rgba(225,29,72,0.15); color:#f43f5e; padding:5px 9px; font-size:0.72rem; border:1px solid rgba(225,29,72,0.3);" onclick="deleteHeroSlide(${s.id})" title="Delete Slide">
                        <i class="fa-solid fa-trash"></i>
                    </button>
                </div>
            </td>
        </tr>
    `).join('');
}

function openAddHeroSlideModal() {
    document.getElementById('heroSlideModalTitle').textContent = 'Add New Hero Slide';
    document.getElementById('slideIdInput').value = '';
    document.getElementById('heroSlideForm').reset();
    document.getElementById('slideIsActive').value = '1';
    document.getElementById('slideSort').value = '0';
    document.getElementById('slideImagePreviewBox').style.display = 'none';
    openAdminModal('heroSlideModal');
}

function openEditHeroSlideModal(id) {
    const slide = state.heroSlides.find(s => s.id == id);
    if (!slide) return;

    document.getElementById('heroSlideModalTitle').textContent = 'Edit Hero Slide #' + id;
    document.getElementById('slideIdInput').value = slide.id;
    document.getElementById('slideBadge').value = slide.badge_text || '';
    document.getElementById('slideTitle').value = slide.title || '';
    document.getElementById('slideDesc').value = slide.description || '';
    document.getElementById('slideImage').value = slide.image_url || slide.bg_image || '';
    document.getElementById('slideBtn1Text').value = slide.btn1_text || '';
    document.getElementById('slideBtn1Link').value = slide.btn1_link || '';
    document.getElementById('slideBtn2Text').value = slide.btn2_text || '';
    document.getElementById('slideBtn2Link').value = slide.btn2_link || '';
    document.getElementById('slideSort').value = slide.sort_order !== undefined ? slide.sort_order : (slide.slide_order || 0);
    document.getElementById('slideIsActive').value = slide.is_active !== undefined ? slide.is_active : 1;

    previewSlideImage(slide.image_url || slide.bg_image);
    openAdminModal('heroSlideModal');
}

function previewSlideImage(url) {
    const box = document.getElementById('slideImagePreviewBox');
    const img = document.getElementById('slideImagePreview');
    if (box && img) {
        if (url && url.trim().length > 5) {
            img.src = resolveAdminImg(url.trim());
            box.style.display = 'block';
        } else {
            box.style.display = 'none';
        }
    }
}

async function saveHeroSlide(e) {
    e.preventDefault();
    const id = document.getElementById('slideIdInput').value;
    const isEdit = id && parseInt(id) > 0;

    const payload = {
        badge_text: document.getElementById('slideBadge').value.trim(),
        title: document.getElementById('slideTitle').value.trim(),
        description: document.getElementById('slideDesc').value.trim(),
        image_url: document.getElementById('slideImage').value.trim(),
        btn1_text: document.getElementById('slideBtn1Text').value.trim(),
        btn1_link: document.getElementById('slideBtn1Link').value.trim(),
        btn2_text: document.getElementById('slideBtn2Text').value.trim(),
        btn2_link: document.getElementById('slideBtn2Link').value.trim(),
        sort_order: parseInt(document.getElementById('slideSort').value) || 0,
        is_active: parseInt(document.getElementById('slideIsActive').value) || 1
    };

    if (isEdit) payload.id = parseInt(id);

    try {
        const res = await fetch('../api/hero_slides.php', {
            method: isEdit ? 'PUT' : 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload)
        });
        const data = await res.json();
        if (data.success) {
            closeAdminModal('heroSlideModal');
            await fetchHeroSlides();
            renderHeroSlides();
            alert('Hero slide saved successfully!');
        } else {
            alert(data.message || 'Operation failed');
        }
    } catch (err) {
        alert('Server communication error.');
    }
}



async function deleteHeroSlide(id) {
    if (!confirm('Are you sure you want to delete Hero Slide #' + id + '?')) return;
    try {
        const res = await fetch('../api/hero_slides.php?id=' + id, { method: 'DELETE' });
        const data = await res.json();
        if (data.success) {
            await fetchHeroSlides();
            renderHeroSlides();
        } else {
            alert(data.message || 'Failed to delete slide');
        }
    } catch (err) {
        alert('Server error.');
    }
}

// Render Footer & Social Settings
function renderFooterSettings() {
    const s = state.settings;
    if (!s) return;

    const setFootBio = document.getElementById('setFootBio');
    if (setFootBio) setFootBio.value = s.footer_bio || '';
    const setFootTiming = document.getElementById('setFootTiming');
    if (setFootTiming) setFootTiming.value = s.footer_timing || '';
    const setFootInstagram = document.getElementById('setFootInstagram');
    if (setFootInstagram) setFootInstagram.value = s.social_instagram || '';
    const setFootFacebook = document.getElementById('setFootFacebook');
    if (setFootFacebook) setFootFacebook.value = s.social_facebook || '';
    const setFootPinterest = document.getElementById('setFootPinterest');
    if (setFootPinterest) setFootPinterest.value = s.social_pinterest || '';
    const setFootWhatsApp = document.getElementById('setFootWhatsApp');
    if (setFootWhatsApp) setFootWhatsApp.value = s.social_whatsapp || '';
    const setFootYouTube = document.getElementById('setFootYouTube');
    if (setFootYouTube) setFootYouTube.value = s.social_youtube || '';
    const setFootTwitter = document.getElementById('setFootTwitter');
    if (setFootTwitter) setFootTwitter.value = s.social_twitter || '';
    const setFootCopyright = document.getElementById('setFootCopyright');
    if (setFootCopyright) setFootCopyright.value = s.copyright_text || '';
}

async function saveFooterSettings(e) {
    e.preventDefault();
    const form = document.getElementById('footerSettingsForm');
    const formData = new FormData(form);

    try {
        const res = await fetch('../api/settings.php', {
            method: 'POST',
            body: formData
        });
        const data = await res.json();
        if (data.success) {
            alert('🎉 Footer bio, timings, social media links & copyright updated successfully!');
            await fetchSettings();
            renderSettings();
            renderFooterSettings();
        } else {
            alert(data.message || 'Failed to update footer settings');
        }
    } catch (err) {
        alert('Server communication error.');
    }
}

// -------------------------------------------------------------------------
// FOOTER COLLECTIONS MANAGEMENT
// -------------------------------------------------------------------------
function renderFooterCollections() {
    const tbody = document.getElementById('footerCollectionsTableBody');
    if (!tbody) return;

    if (!state.footerCollections || state.footerCollections.length === 0) {
        tbody.innerHTML = `<tr><td colspan="6" style="text-align:center; padding:24px; color:#64748b;">No footer collection links yet. Click "Add New Collection Link" above.</td></tr>`;
        return;
    }

    tbody.innerHTML = state.footerCollections.map(c => `
        <tr>
            <td>
                <strong style="color:#fff; font-size:0.86rem;">${c.title}</strong>
            </td>
            <td>
                <span style="background:rgba(255,255,255,0.06); padding:2px 8px; border-radius:12px; font-size:0.75rem; color:#cbd5e1; font-weight:600;">
                    ${c.category_slug || 'all'}
                </span>
            </td>
            <td>
                <span style="color:#94a3b8; font-size:0.75rem;">${c.link_url || '#products-section'}</span>
            </td>
            <td>
                <span style="color:#94a3b8; font-weight:700;">${c.sort_order || 0}</span>
            </td>
            <td>
                <span style="padding:2px 8px; border-radius:4px; font-size:0.72rem; font-weight:700; background:${c.is_active == 1 ? 'rgba(16,185,129,0.15)' : 'rgba(244,63,94,0.15)'}; color:${c.is_active == 1 ? '#10b981' : '#f43f5e'};">
                    ${c.is_active == 1 ? 'Active' : 'Inactive'}
                </span>
            </td>
            <td>
                <div style="display:flex; gap:6px;">
                    <button class="btn-admin btn-secondary-admin" style="padding:5px 9px; font-size:0.72rem;" onclick="openEditFooterCollectionModal(${c.id})" title="Edit Link">
                        <i class="fa-solid fa-pen"></i> Edit
                    </button>
                    <button class="btn-admin" style="background:rgba(225,29,72,0.15); color:#f43f5e; padding:5px 9px; font-size:0.72rem; border:1px solid rgba(225,29,72,0.3);" onclick="deleteFooterCollection(${c.id})" title="Delete Link">
                        <i class="fa-solid fa-trash"></i>
                    </button>
                </div>
            </td>
        </tr>
    `).join('');
}

function openAddFooterCollectionModal() {
    document.getElementById('footerCollectionModalTitle').textContent = 'Add New Footer Collection';
    document.getElementById('footColIdInput').value = '';
    document.getElementById('footerCollectionForm').reset();
    document.getElementById('footColLink').value = '#products-section';
    document.getElementById('footColSort').value = '0';
    document.getElementById('footColIsActive').value = '1';
    populateFootColCategoryDropdown();
    openAdminModal('footerCollectionModal');
}

function openEditFooterCollectionModal(id) {
    const item = state.footerCollections.find(c => c.id === id);
    if (!item) return;

    populateFootColCategoryDropdown();
    document.getElementById('footerCollectionModalTitle').textContent = 'Edit Footer Collection #' + id;
    document.getElementById('footColIdInput').value = item.id;
    document.getElementById('footColTitle').value = item.title;
    document.getElementById('footColCategory').value = item.category_slug || 'all';
    document.getElementById('footColLink').value = item.link_url || '#products-section';
    document.getElementById('footColSort').value = item.sort_order || 0;
    document.getElementById('footColIsActive').value = item.is_active !== undefined ? item.is_active : 1;

    openAdminModal('footerCollectionModal');
}

function populateFootColCategoryDropdown() {
    const select = document.getElementById('footColCategory');
    if (!select) return;

    let optionsHtml = `<option value="all">All Styles (all)</option>`;
    if (state.categories && state.categories.length > 0) {
        optionsHtml += state.categories.map(cat => 
            `<option value="${cat.slug}">${cat.name} (${cat.slug})</option>`
        ).join('');
    }
    const fallbacks = [
        { slug: 'track-pants', name: 'Fleece & Cotton Lowers' },
        { slug: 'lycra-lowers', name: 'Lycra & Gym Tracks' },
        { slug: 'cargo', name: 'Cargo Track Pants' },
        { slug: 'shorts', name: 'Men\'s Sports Shorts' },
        { slug: 'flash', name: 'Budget Under ₹350' },
        { slug: 'bestseller', name: 'Top Bestsellers' }
    ];
    fallbacks.forEach(f => {
        if (!optionsHtml.includes(`value="${f.slug}"`)) {
            optionsHtml += `<option value="${f.slug}">${f.name} (${f.slug})</option>`;
        }
    });

    select.innerHTML = optionsHtml;
}

async function saveFooterCollection(e) {
    e.preventDefault();
    const id = document.getElementById('footColIdInput').value;
    const isEdit = id && parseInt(id) > 0;

    const payload = {
        title: document.getElementById('footColTitle').value.trim(),
        category_slug: document.getElementById('footColCategory').value,
        link_url: document.getElementById('footColLink').value.trim() || '#products-section',
        sort_order: parseInt(document.getElementById('footColSort').value) || 0,
        is_active: parseInt(document.getElementById('footColIsActive').value) || 1
    };

    if (isEdit) payload.id = parseInt(id);

    try {
        const res = await fetch('../api/footer_collections.php', {
            method: isEdit ? 'PUT' : 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload)
        });
        const data = await res.json();
        if (data.success) {
            closeAdminModal('footerCollectionModal');
            await fetchFooterCollections();
            renderFooterCollections();
            alert('Footer collection link saved successfully!');
        } else {
            alert(data.message || 'Operation failed');
        }
    } catch (err) {
        alert('Server communication error.');
    }
}

async function deleteFooterCollection(id) {
    if (!confirm('Are you sure you want to delete this footer collection link #' + id + '?')) return;
    try {
        const res = await fetch('../api/footer_collections.php?id=' + id, { method: 'DELETE' });
        const data = await res.json();
        if (data.success) {
            await fetchFooterCollections();
            renderFooterCollections();
        } else {
            alert(data.message || 'Failed to delete collection link');
        }
    } catch (err) {
        alert('Server error.');
    }
}

function previewLogoFile(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const preview = document.getElementById('settingsLogoPreview');
            if (preview) preview.src = e.target.result;
        };
        reader.readAsDataURL(input.files[0]);
    }
}

async function saveSettings(e) {
    e.preventDefault();
    const btn = document.getElementById('saveSettingsBtn');
    if (btn) {
        btn.disabled = true;
        btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Saving & Publishing...';
    }

    const form = document.getElementById('siteSettingsForm');
    const formData = new FormData(form);

    const setAnnActive = document.getElementById('setAnnActive');
    if (setAnnActive) formData.set('announcement_active', setAnnActive.checked ? '1' : '0');
    const setCouponActive = document.getElementById('setCouponActive');
    if (setCouponActive) formData.set('coupon_active', setCouponActive.checked ? '1' : '0');
    const setFlashActive = document.getElementById('setFlashActive');
    if (setFlashActive) formData.set('flash_deal_active', setFlashActive.checked ? '1' : '0');

    try {
        const res = await fetch('../api/settings.php', {
            method: 'POST',
            body: formData
        });
        const data = await res.json();
        if (data.success) {
            alert('🎉 Website Settings & Content updated successfully! Changes are live on the storefront.');
            await fetchSettings();
            renderSettings();
        } else {
            alert(data.message || 'Failed to save settings');
        }
    } catch (err) {
        alert('Server communication error.');
    } finally {
        if (btn) {
            btn.disabled = false;
            btn.innerHTML = '<i class="fa-solid fa-floppy-disk"></i> Save & Publish Changes to Website';
        }
    }
}

// 9. Populating Dropdown Selects across Modals
function populateSelectDropdowns() {
    // 1. Vendor select in Purchase modal
    const purVenSelect = document.getElementById('purVendorSelect');
    if (purVenSelect) {
        purVenSelect.innerHTML = `<option value="">-- Choose Vendor / Supplier --</option>` +
            state.vendors.map(v => `<option value="${v.id}">${v.company_name || v.name} (${v.city || 'Mandi'}) - Due: ₹${parseFloat(v.balance_due || 0).toFixed(0)}</option>`).join('');
    }

    // 2. Vendor filter in Purchases tab
    const purVenFilter = document.getElementById('purchaseVendorFilter');
    if (purVenFilter) {
        purVenFilter.innerHTML = `<option value="0">All Vendors</option>` +
            state.vendors.map(v => `<option value="${v.id}">${v.company_name || v.name}</option>`).join('');
    }

    // 3. Products select in Purchase modal (to add stock)
    const purProdSelect = document.getElementById('purProductSelect');
    if (purProdSelect) {
        purProdSelect.innerHTML = `<option value="0">-- Do not link to catalog product --</option>` +
            state.products.map(p => `<option value="${p.id}">${p.title} (Current: ${p.stock_count} pcs)</option>`).join('');
    }

    // 4. Vendor select in Product modal
    const prodVenSelect = document.getElementById('prodVendor');
    if (prodVenSelect) {
        prodVenSelect.innerHTML = `<option value="">-- Direct RedValley Workshop --</option>` +
            state.vendors.map(v => `<option value="${v.id}">${v.company_name || v.name} (${v.city || ''})</option>`).join('');
    }

    // 5. Dynamic Categories dropdown in Product modal
    const prodCatSelect = document.getElementById('prodCategory');
    if (prodCatSelect && state.categories && state.categories.length > 0) {
        prodCatSelect.innerHTML = state.categories.map(c => 
            `<option value="${c.slug}">${c.name}</option>`
        ).join('');
    }

    // 6. Dynamic Categories filter in Products tab
    const prodCatFilter = document.getElementById('productCategoryFilter');
    if (prodCatFilter && state.categories && state.categories.length > 0) {
        prodCatFilter.innerHTML = `<option value="all">All Categories</option>` +
            state.categories.map(c => `<option value="${c.slug}">${c.name}</option>`).join('');
    }

    // 7. Footer Collections linked category dropdown
    populateFootColCategoryDropdown();
}

// 10. Modal Openers & Actions
function openAdminModal(id) {
    const modal = document.getElementById(id);
    if (modal) modal.classList.add('active');
}

function closeAdminModal(id) {
    const modal = document.getElementById(id);
    if (modal) modal.classList.remove('active');
}

// Enquiry Details Modal
function openEnquiryDetailsModal(id) {
    const enq = state.enquiries.find(e => e.id === id);
    if (!enq) return;

    state.activeEnquiryId = id;
    document.getElementById('updateEnquiryId').value = enq.id;
    document.getElementById('modalEnquiryTitle').textContent = `Order Enquiry #${enq.enquiry_number}`;
    document.getElementById('updateEnquiryStatus').value = enq.status;
    document.getElementById('updateEnquiryPayment').value = enq.payment_status || 'Unpaid';
    document.getElementById('updateEnquiryNotes').value = enq.admin_notes || '';

    const waBtn = document.getElementById('enquiryWhatsAppBtn');
    if (waBtn) {
        waBtn.href = `https://wa.me/91${enq.customer_phone}?text=Namaste%20${encodeURIComponent(enq.customer_name)}%20ji,%20RedValley%20Fashion%20se%20aapki%20order%20enquiry%20${enq.enquiry_number}%20ke%20sambandh%20me%20sampark%20kar%20rahe%20hain.`;
    }

    document.getElementById('enquiryModalInfo').innerHTML = `
        <div style="display:flex; justify-content:space-between; margin-bottom:10px;">
            <div>
                <strong style="color:#fff; font-size:1.05rem;">${enq.customer_name}</strong>
                <div style="font-size:0.82rem; color:#94a3b8;"><i class="fa-solid fa-phone"></i> ${enq.customer_phone}</div>
                <div style="font-size:0.78rem; color:#64748b;"><i class="fa-solid fa-location-dot"></i> ${enq.delivery_address || enq.city || 'India'}</div>
            </div>
            <div style="text-align:right;">
                <span style="font-size:0.75rem; color:#94a3b8;">Order Value</span>
                <strong style="color:#ff758f; display:block; font-size:1.25rem;">₹${parseFloat(enq.total_amount).toFixed(0)}</strong>
                <span style="font-size:0.7rem; color:#60a5fa;">Pref: ${enq.contact_preference || 'Call / WhatsApp'}</span>
            </div>
        </div>
        <div style="border-top:1px solid #262c42; padding-top:10px; margin-top:8px; display:flex; align-items:center; gap:12px;">
            ${enq.product_image ? `<img src="${enq.product_image}" style="width:40px; height:48px; border-radius:6px; object-fit:cover;">` : ''}
            <div>
                <strong style="color:#e2e8f0; font-size:0.85rem;">${enq.product_name}</strong>
                <div style="font-size:0.75rem; color:#94a3b8;">Requested Size: <strong style="color:#fff;">${enq.selected_size}</strong> &bull; Quantity: <strong style="color:#fff;">${enq.quantity}</strong></div>
            </div>
        </div>
    `;

    openAdminModal('enquiryModal');
}

async function saveEnquiryUpdate(e) {
    e.preventDefault();
    const id = document.getElementById('updateEnquiryId').value;
    const status = document.getElementById('updateEnquiryStatus').value;
    const payment = document.getElementById('updateEnquiryPayment').value;
    const notes = document.getElementById('updateEnquiryNotes').value.trim();

    try {
        const res = await fetch('../api/enquiries.php', {
            method: 'PUT',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ id: id, status: status, payment_status: payment, admin_notes: notes })
        });
        const data = await res.json();
        if (data.success) {
            closeAdminModal('enquiryModal');
            await loadAllERPData();
        } else {
            alert(data.message || 'Update failed');
        }
    } catch (err) {
        alert('Server communication error.');
    }
}



// Product Modal
let adminExtraGallery = [];

function renderAdminExtraGallery() {
    const container = document.getElementById('prodExtraGalleryList');
    if (!container) return;
    if (!adminExtraGallery || adminExtraGallery.length === 0) {
        container.innerHTML = `<span style="font-size:0.74rem; color:#64748b;">No extra photos added yet. You can upload 4+ more catalog / colour shots above.</span>`;
        return;
    }
    container.innerHTML = adminExtraGallery.map((url, idx) => `
        <div style="position:relative; width:64px; text-align:center;">
            <img src="${resolveAdminImg(url)}" onerror="this.src='../redvalley_logo.png'" style="width:64px; height:74px; border-radius:8px; object-fit:cover; border:1px solid #334155; background:#0f121d; display:block;">
            <button type="button" onclick="removeExtraGalleryPhoto(${idx})" title="Remove photo" style="position:absolute; top:-6px; right:-6px; width:20px; height:20px; border-radius:50%; background:#e11d48; color:#fff; border:none; font-size:0.68rem; font-weight:800; cursor:pointer; display:flex; align-items:center; justify-content:center;">&times;</button>
            <span style="font-size:0.64rem; color:#94a3b8; display:block; margin-top:2px;">Extra ${idx + 1}</span>
        </div>
    `).join('');
}

function addExtraGalleryUrl() {
    const inp = document.getElementById('prodExtraGalleryUrlInput');
    if (!inp) return;
    const val = inp.value.trim();
    if (!val) return;
    adminExtraGallery.push(val);
    inp.value = '';
    renderAdminExtraGallery();
}

function removeExtraGalleryPhoto(idx) {
    adminExtraGallery.splice(idx, 1);
    renderAdminExtraGallery();
}

async function uploadExtraGalleryPhotos(input) {
    if (!input.files || input.files.length === 0) return;
    let uploadedCount = 0;
    for (let i = 0; i < input.files.length; i++) {
        const fd = new FormData();
        fd.append('action', 'upload_image');
        fd.append('image_file', input.files[i]);
        try {
            const res = await fetch('../api/products.php', { method: 'POST', body: fd });
            const data = await res.json();
            if (data.success && data.image_url) {
                adminExtraGallery.push(data.image_url);
                uploadedCount++;
            }
        } catch (e) {}
    }
    input.value = '';
    renderAdminExtraGallery();
    if (uploadedCount > 0) {
        alert(`${uploadedCount} photo(s) uploaded! Click "Save Product" to publish them.`);
    } else {
        alert('Could not upload selected photo(s).');
    }
}

function openAddProductModal() {
    document.getElementById('productModalTitle').textContent = 'Add New Men\'s Product';
    document.getElementById('productIdInput').value = '';
    document.getElementById('productForm').reset();
    document.getElementById('prodSizes').value = 'M, L, XL, XXL';
    document.getElementById('prodColors').value = 'Black, Blue';
    adminExtraGallery = [];
    previewAdminProductImg('', 'prodImagePreview');
    previewAdminProductImg('', 'prodSidePreview');
    previewAdminProductImg('', 'prodBackPreview');
    previewAdminProductImg('', 'prodCatalogPreview');
    renderAdminExtraGallery();
    openAdminModal('productModal');
}

function openEditProductModal(id) {
    const prod = state.products.find(p => p.id === id);
    if (!prod) return;

    document.getElementById('productModalTitle').textContent = 'Edit Product #' + id + (prod.sku ? ` (${prod.sku})` : '');
    document.getElementById('productIdInput').value = prod.id;
    document.getElementById('prodTitle').value = prod.title || '';
    document.getElementById('prodSku').value = prod.sku || '';
    document.getElementById('prodCategory').value = prod.category || 'track-pants';
    document.getElementById('prodCostPrice').value = prod.cost_price || 0;
    document.getElementById('prodPrice').value = prod.price || 0;
    document.getElementById('prodMrp').value = prod.mrp || 0;
    document.getElementById('prodVendor').value = prod.vendor_id || '';
    document.getElementById('prodStock').value = prod.stock_count || 0;
    document.getElementById('prodSizes').value = Array.isArray(prod.sizes) ? prod.sizes.join(', ') : (prod.sizes || 'M, L, XL');
    document.getElementById('prodColors').value = prod.colors || 'Black, Blue';
    document.getElementById('prodImage').value = prod.primary_image || '';
    document.getElementById('prodSecondaryImage').value = (prod.secondary_image && prod.secondary_image !== prod.primary_image) ? prod.secondary_image : '';
    document.getElementById('prodBackImage').value = prod.back_image || '';
    document.getElementById('prodCatalogImage').value = prod.catalog_image || '';
    document.getElementById('prodFabric').value = prod.fabric || '';
    document.getElementById('prodWeight').value = prod.weight || '';
    document.getElementById('prodDimensions').value = prod.dimensions || '';
    document.getElementById('prodDesc').value = prod.description || '';

    if (Array.isArray(prod.gallery_images_list)) {
        adminExtraGallery = [...prod.gallery_images_list];
    } else if (typeof prod.gallery_images === 'string' && prod.gallery_images.trim()) {
        try {
            const parsed = JSON.parse(prod.gallery_images);
            adminExtraGallery = Array.isArray(parsed) ? parsed : [];
        } catch (e) {
            adminExtraGallery = [];
        }
    } else {
        adminExtraGallery = [];
    }

    previewAdminProductImg(prod.primary_image || '', 'prodImagePreview');
    previewAdminProductImg(document.getElementById('prodSecondaryImage').value, 'prodSidePreview');
    previewAdminProductImg(prod.back_image || '', 'prodBackPreview');
    previewAdminProductImg(prod.catalog_image || '', 'prodCatalogPreview');
    renderAdminExtraGallery();
    openAdminModal('productModal');
}

function previewAdminProductImg(url, previewId = 'prodImagePreview') {
    const prev = document.getElementById(previewId);
    if (prev) prev.src = resolveAdminImg(url);
}

async function uploadProductPhoto(input, targetInputId, previewImgId) {
    if (!input.files || !input.files[0]) return;
    const fd = new FormData();
    fd.append('action', 'upload_image');
    fd.append('image_file', input.files[0]);

    try {
        const res = await fetch('../api/products.php', {
            method: 'POST',
            body: fd
        });
        const data = await res.json();
        if (data.success && data.image_url) {
            const targetEl = document.getElementById(targetInputId);
            if (targetEl) targetEl.value = data.image_url;
            if (previewImgId) previewAdminProductImg(data.image_url, previewImgId);
            alert('Photo uploaded successfully! Click Save Product to publish.');
        } else {
            alert(data.message || 'Image upload failed');
        }
    } catch (err) {
        alert('Error uploading photo.');
    } finally {
        input.value = '';
    }
}

async function saveProduct(e) {
    e.preventDefault();
    const id = document.getElementById('productIdInput').value;
    const isEdit = id && parseInt(id) > 0;

    const primaryImg = document.getElementById('prodImage').value.trim();
    const secondaryImg = (document.getElementById('prodSecondaryImage')?.value.trim()) || primaryImg;
    const backImg = (document.getElementById('prodBackImage')?.value.trim()) || '';
    const catalogImg = (document.getElementById('prodCatalogImage')?.value.trim()) || '';

    const payload = {
        title: document.getElementById('prodTitle').value.trim(),
        sku: document.getElementById('prodSku').value.trim(),
        category: document.getElementById('prodCategory').value,
        cost_price: parseFloat(document.getElementById('prodCostPrice').value) || 0,
        price: parseFloat(document.getElementById('prodPrice').value),
        mrp: parseFloat(document.getElementById('prodMrp').value) || 0,
        vendor_id: parseInt(document.getElementById('prodVendor').value) || null,
        stock_count: parseInt(document.getElementById('prodStock').value),
        sizes: document.getElementById('prodSizes').value.trim(),
        colors: document.getElementById('prodColors').value.trim(),
        primary_image: primaryImg,
        secondary_image: secondaryImg,
        back_image: backImg,
        catalog_image: catalogImg,
        gallery_images: adminExtraGallery,
        fabric: document.getElementById('prodFabric').value.trim(),
        weight: document.getElementById('prodWeight').value.trim(),
        dimensions: document.getElementById('prodDimensions').value.trim(),
        description: document.getElementById('prodDesc').value.trim()
    };

    if (isEdit) payload.id = parseInt(id);

    try {
        const res = await fetch('../api/products.php', {
            method: isEdit ? 'PUT' : 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload)
        });
        const data = await res.json();
        if (data.success) {
            closeAdminModal('productModal');
            await loadAllERPData();
        } else {
            alert(data.message || 'Operation failed');
        }
    } catch (err) {
        alert('Server communication error.');
    }
}



async function deleteProduct(id) {
    if (!confirm('Are you sure you want to deactivate/delete product #' + id + '?')) return;
    try {
        const res = await fetch('../api/products.php?id=' + id, { method: 'DELETE' });
        const data = await res.json();
        if (data.success) await loadAllERPData();
    } catch (err) {
        alert('Error communicating with server.');
    }
}

// Vendor Modal
function openAddVendorModal() {
    document.getElementById('vendorModalTitle').textContent = 'Add New Vendor / Supplier';
    document.getElementById('vendorIdInput').value = '';
    document.getElementById('vendorForm').reset();
    openAdminModal('vendorModal');
}

function openEditVendorModal(id) {
    const v = state.vendors.find(item => item.id == id);
    if (!v) return;

    document.getElementById('vendorModalTitle').textContent = 'Edit Vendor #' + id;
    document.getElementById('vendorIdInput').value = v.id;
    document.getElementById('venName').value = v.name || '';
    document.getElementById('venCompany').value = v.company_name || '';
    document.getElementById('venPhone').value = v.phone || '';
    document.getElementById('venEmail').value = v.email || '';
    document.getElementById('venCity').value = v.city || '';
    document.getElementById('venGstin').value = v.gstin || '';
    document.getElementById('venBalanceDue').value = v.balance_due || 0;
    document.getElementById('venAddress').value = v.address || '';
    document.getElementById('venNotes').value = v.notes || '';

    openAdminModal('vendorModal');
}

async function saveVendor(e) {
    e.preventDefault();
    const id = document.getElementById('vendorIdInput').value;
    const isEdit = id && parseInt(id) > 0;

    const payload = {
        name: document.getElementById('venName').value.trim(),
        company_name: document.getElementById('venCompany').value.trim(),
        phone: document.getElementById('venPhone').value.trim(),
        email: document.getElementById('venEmail').value.trim(),
        city: document.getElementById('venCity').value.trim(),
        address: document.getElementById('venAddress').value.trim(),
        gstin: document.getElementById('venGstin').value.trim(),
        balance_due: parseFloat(document.getElementById('venBalanceDue').value) || 0,
        notes: document.getElementById('venNotes').value.trim()
    };

    if (isEdit) payload.id = parseInt(id);

    try {
        const res = await fetch('../api/vendors.php', {
            method: isEdit ? 'PUT' : 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload)
        });
        const data = await res.json();
        if (data.success) {
            closeAdminModal('vendorModal');
            await loadAllERPData();
            alert(isEdit ? 'Vendor details updated successfully!' : 'Vendor added successfully!');
        } else {
            alert(data.message || 'Save failed: ' + (data.db_error || ''));
        }
    } catch (err) {
        console.error('Vendor save error:', err);
        alert('Communication Error: ' + (err.message || 'Server did not return valid response.'));
    }
}

// Customer Modal
function openAddCustomerModal() {
    document.getElementById('customerModalTitle').textContent = 'Add New Customer';
    document.getElementById('customerIdInput').value = '';
    document.getElementById('customerForm').reset();
    openAdminModal('customerModal');
}

async function saveCustomer(e) {
    e.preventDefault();
    const id = document.getElementById('customerIdInput').value;
    const isEdit = id && parseInt(id) > 0;

    const payload = {
        name: document.getElementById('custName').value.trim(),
        phone: document.getElementById('custPhone').value.trim(),
        email: document.getElementById('custEmail').value.trim(),
        city: document.getElementById('custCity').value.trim(),
        address: document.getElementById('custAddress').value.trim(),
        balance_due: parseFloat(document.getElementById('custBalanceDue').value) || 0,
        notes: document.getElementById('custNotes').value.trim()
    };

    if (isEdit) payload.id = parseInt(id);

    try {
        const res = await fetch('../api/customers.php', {
            method: isEdit ? 'PUT' : 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload)
        });
        const data = await res.json();
        if (data.success) {
            closeAdminModal('customerModal');
            await loadAllERPData();
            alert(isEdit ? 'Customer updated successfully!' : 'Customer added successfully!');
        } else {
            alert(data.message || 'Customer already exists or invalid input');
        }
    } catch (err) {
        console.error('Customer save error:', err);
        alert('Communication Error: ' + (err.message || 'Server did not return valid response.'));
    }
}

// Purchase Modal
function openAddPurchaseModal(linkedProductId = 0) {
    document.getElementById('purchaseForm').reset();
    document.getElementById('purInvoiceNo').value = 'PUR-' + new Date().getFullYear() + '-' + Math.floor(1000 + Math.random() * 9000);
    if (linkedProductId > 0) {
        document.getElementById('purProductSelect').value = linkedProductId;
    }
    calcPurchaseDue();
    openAdminModal('purchaseModal');
}

function calcPurchaseDue() {
    const tot = parseFloat(document.getElementById('purTotalAmount').value) || 0;
    const paid = parseFloat(document.getElementById('purPaidAmount').value) || 0;
    document.getElementById('purBalanceDue').value = Math.max(0, tot - paid);
}

async function savePurchase(e) {
    e.preventDefault();
    const payload = {
        vendor_id: parseInt(document.getElementById('purVendorSelect').value),
        invoice_no: document.getElementById('purInvoiceNo').value.trim(),
        total_amount: parseFloat(document.getElementById('purTotalAmount').value),
        paid_amount: parseFloat(document.getElementById('purPaidAmount').value) || 0,
        purchase_date: document.getElementById('purDate').value,
        product_id: parseInt(document.getElementById('purProductSelect').value) || 0,
        quantity: parseInt(document.getElementById('purQuantity').value) || 0,
        items_summary: document.getElementById('purSummary').value.trim(),
        notes: document.getElementById('purNotes').value.trim()
    };

    try {
        const res = await fetch('../api/purchases.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload)
        });
        const data = await res.json();
        if (data.success) {
            closeAdminModal('purchaseModal');
            await loadAllERPData();
            if (data.purchase_id) {
                viewPurchaseInvoice(data.purchase_id);
            } else {
                alert('Purchase bill recorded! Vendor ledger and product inventory have been updated.');
            }
        } else {
            alert(data.message || 'Failed to save purchase bill.');
        }
    } catch (err) {
        alert('Server communication error.');
    }
}



// Ledger Modal
function openAddLedgerModal() {
    document.getElementById('ledgerForm').reset();
    document.getElementById('ledDate').value = new Date().toISOString().split('T')[0];
    switchLedgerPartyOptions();
    openAdminModal('ledgerModal');
}

function openCustomerKhata(id, encName, phone) {
    const name = decodeURIComponent(encName);
    openAddLedgerModal();
    document.getElementById('ledPartyType').value = 'customer';
    switchLedgerPartyOptions();
    document.getElementById('ledPartySelect').value = id;
    document.getElementById('ledPartyName').value = name;
    document.getElementById('ledPartyPhone').value = phone;
    document.getElementById('ledEntryType').value = 'Payment Received';
}

function openVendorKhata(id, encName, phone) {
    const name = decodeURIComponent(encName);
    openAddLedgerModal();
    document.getElementById('ledPartyType').value = 'vendor';
    switchLedgerPartyOptions();
    document.getElementById('ledPartySelect').value = id;
    document.getElementById('ledPartyName').value = name;
    document.getElementById('ledPartyPhone').value = phone;
    document.getElementById('ledEntryType').value = 'Payment Paid';
}

function switchLedgerPartyOptions() {
    const type = document.getElementById('ledPartyType').value;
    const select = document.getElementById('ledPartySelect');
    if (!select) return;

    if (type === 'customer') {
        select.innerHTML = `<option value="0">-- Select Customer (or enter name manually) --</option>` +
            state.customers.map(c => `<option value="${c.id}" data-phone="${c.phone}">${c.name} (${c.phone}) - Due: ₹${parseFloat(c.balance_due || 0).toFixed(0)}</option>`).join('');
    } else {
        select.innerHTML = `<option value="0">-- Select Vendor (or enter name manually) --</option>` +
            state.vendors.map(v => `<option value="${v.id}" data-phone="${v.phone}">${v.company_name || v.name} (${v.phone}) - Due: ₹${parseFloat(v.balance_due || 0).toFixed(0)}</option>`).join('');
    }
}

function fillLedgerPartyDetails() {
    const select = document.getElementById('ledPartySelect');
    const opt = select.options[select.selectedIndex];
    if (opt && opt.value !== '0') {
        const text = opt.text.split('(')[0].trim();
        document.getElementById('ledPartyName').value = text;
        document.getElementById('ledPartyPhone').value = opt.getAttribute('data-phone') || '';
    }
}

async function saveLedgerEntry(e) {
    e.preventDefault();
    const payload = {
        party_type: document.getElementById('ledPartyType').value,
        party_id: parseInt(document.getElementById('ledPartySelect').value) || 0,
        party_name: document.getElementById('ledPartyName').value.trim(),
        party_phone: document.getElementById('ledPartyPhone').value.trim(),
        entry_type: document.getElementById('ledEntryType').value,
        amount: parseFloat(document.getElementById('ledAmount').value),
        reference_no: document.getElementById('ledRefNo').value.trim(),
        description: document.getElementById('ledDesc').value.trim(),
        entry_date: document.getElementById('ledDate').value
    };

    try {
        const res = await fetch('../api/ledger.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload)
        });
        const data = await res.json();
        if (data.success) {
            closeAdminModal('ledgerModal');
            await loadAllERPData();
            if (data.entry_id) {
                viewLedgerReceipt(data.entry_id);
            } else {
                alert('Ledger transaction recorded and account balance updated!');
            }
        } else {
            alert(data.message || 'Failed to record entry.');
        }
    } catch (err) {
        alert('Server communication error.');
    }
}

// -----------------------------------------------------------------------------
// PURCHASE INVOICE & INWARD BILL GENERATION & PRINT
// -----------------------------------------------------------------------------
function viewPurchaseInvoice(id) {
    const p = state.purchases.find(item => item.id == id);
    if (!p) {
        alert('Purchase record not found.');
        return;
    }

    const v = state.vendors.find(item => item.id == p.vendor_id) || {};
    const s = state.settings || {};
    const storeName = s.store_name || 'RedValley Fashion';
    const storePhone = s.phone || '9935904494';
    const storeEmail = s.email || 'kpyadav755@gmail.com';
    const storeAddress = s.address || 'Plot no 14, shagun vihar colony near Amrai gaon, takrohi bazar, indra nagar lucknow 226028';
    const logoUrl = s.logo_url ? (s.logo_url.startsWith('http') || s.logo_url.startsWith('data:') ? s.logo_url : '../' + s.logo_url) : '../redvalley_logo.png';

    const tot = parseFloat(p.total_amount || 0);
    const paid = parseFloat(p.paid_amount || 0);
    const due = parseFloat(p.balance_due || 0);
    const formattedDate = new Date(p.purchase_date).toLocaleDateString('en-IN', { day:'numeric', month:'short', year:'numeric' });

    const html = `
        <div class="printable-document">
            <div class="inv-header">
                <div class="inv-brand-box">
                    <img src="${logoUrl}" alt="${storeName}" class="inv-logo-img">
                    <div>
                        <div class="inv-store-name">${storeName}</div>
                        <div class="inv-store-tag">Official Stock Inward & Purchase Memo</div>
                        <div style="font-size:0.75rem; color:#64748b; margin-top:3px; max-width:320px;">
                            ${storeAddress} &bull; Ph: ${storePhone}
                        </div>
                    </div>
                </div>
                <div class="inv-title-badge">
                    <h2>Purchase Invoice</h2>
                    <div class="inv-no">Invoice #${p.invoice_no}</div>
                    <div style="font-size:0.75rem; color:#64748b; margin-top:4px;">Date: <strong>${formattedDate}</strong></div>
                    <div style="margin-top:4px;">
                        <span style="font-size:0.72rem; font-weight:800; padding:2px 8px; border-radius:4px; text-transform:uppercase; background:${due <= 0 ? '#dcfce7' : '#fee2e2'}; color:${due <= 0 ? '#166534' : '#991b1b'};">
                            Status: ${p.payment_status}
                        </span>
                    </div>
                </div>
            </div>

            <div class="inv-meta-grid">
                <div class="inv-card-box">
                    <strong class="box-title">Vendor / Supplier Details (Billed From)</strong>
                    <h4>${p.vendor_name} ${v.company_name ? `(${v.company_name})` : ''}</h4>
                    <div><i class="fa-solid fa-phone"></i> Mobile: <strong>${v.phone || p.vendor_phone || 'N/A'}</strong></div>
                    ${v.city ? `<div><i class="fa-solid fa-location-dot"></i> City/Mandi: ${v.city}</div>` : ''}
                    ${v.gstin ? `<div><i class="fa-solid fa-id-card"></i> GSTIN: <strong>${v.gstin}</strong></div>` : ''}
                    ${v.address ? `<div><i class="fa-solid fa-building"></i> Address: ${v.address}</div>` : ''}
                </div>
                <div class="inv-card-box">
                    <strong class="box-title">Consignee & Warehouse (Billed To)</strong>
                    <h4>${storeName} Warehouse</h4>
                    <div><i class="fa-solid fa-location-dot"></i> ${storeAddress}</div>
                    <div><i class="fa-solid fa-phone"></i> Support: ${storePhone}</div>
                    <div><i class="fa-solid fa-envelope"></i> Email: ${storeEmail}</div>
                </div>
            </div>

            <table class="inv-table">
                <thead>
                    <tr>
                        <th style="width:50px;">#</th>
                        <th>Item Description / Particulars</th>
                        <th style="text-align:right; width:140px;">Amount (₹)</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1</td>
                        <td>
                            <strong>${p.items_summary || 'Fabrics & Garment Lot'}</strong>
                            ${p.notes ? `<div style="font-size:0.75rem; color:#64748b; margin-top:4px;">Remarks: ${p.notes}</div>` : ''}
                        </td>
                        <td style="text-align:right; font-weight:700;">₹${tot.toFixed(2)}</td>
                    </tr>
                </tbody>
            </table>

            <div class="inv-totals-box">
                <div class="inv-total-row">
                    <span>Subtotal</span>
                    <strong>₹${tot.toFixed(2)}</strong>
                </div>
                <div class="inv-total-row">
                    <span>Amount Paid</span>
                    <strong style="color:#16a34a;">₹${paid.toFixed(2)}</strong>
                </div>
                <div class="inv-total-row grand">
                    <span>Outstanding Balance Due</span>
                    <span style="color:${due > 0 ? '#dc2626' : '#16a34a'};">₹${due.toFixed(2)}</span>
                </div>
            </div>

            <div class="inv-footer-signatures">
                <div style="font-size:0.75rem; color:#64748b; max-width:300px;">
                    <div>• Goods received in verified condition at warehouse.</div>
                    <div>• Computer-generated official ERP purchase invoice.</div>
                </div>
                <div class="inv-sign-box">
                    <div class="inv-sign-line"></div>
                    <div class="inv-sign-label">Authorized Signatory<br><strong>${storeName}</strong></div>
                </div>
            </div>
        </div>
    `;

    document.getElementById('purchaseInvoicePrintArea').innerHTML = html;

    const vendorPhone = v.phone || p.vendor_phone || '';
    const waBtn = document.getElementById('purInvoiceWhatsAppBtn');
    if (waBtn) {
        const msg = encodeURIComponent(`Greetings ${p.vendor_name},\nThis is an official confirmation from ${storeName} regarding Purchase Bill #${p.invoice_no}.\n\nDate: ${formattedDate}\nTotal Bill: Rs. ${tot.toFixed(2)}\nAmount Paid: Rs. ${paid.toFixed(2)}\nOutstanding Balance: Rs. ${due.toFixed(2)}\nStatus: ${p.payment_status}\n\nRegards,\n${storeName}`);
        waBtn.href = vendorPhone ? `https://wa.me/91${vendorPhone}?text=${msg}` : `https://wa.me/?text=${msg}`;
    }

    openAdminModal('purchaseInvoiceModal');
}

// -----------------------------------------------------------------------------
// LEDGER PAYMENT RECEIPT & VOUCHER PRINT
// -----------------------------------------------------------------------------
function viewLedgerReceipt(id) {
    const entry = state.ledger.find(item => item.id == id);
    if (!entry) {
        alert('Ledger entry not found.');
        return;
    }

    const s = state.settings || {};
    const storeName = s.store_name || 'RedValley Fashion';
    const storePhone = s.phone || '9935904494';
    const storeAddress = s.address || 'Plot no 14, shagun vihar colony near Amrai gaon, takrohi bazar, indra nagar lucknow 226028';
    const logoUrl = s.logo_url ? (s.logo_url.startsWith('http') || s.logo_url.startsWith('data:') ? s.logo_url : '../' + s.logo_url) : '../redvalley_logo.png';

    const deb = parseFloat(entry.debit || 0);
    const cred = parseFloat(entry.credit || 0);
    const amount = deb > 0 ? deb : cred;
    const isCustomer = entry.party_type === 'customer';
    const voucherNo = entry.reference_no || ('VCH-' + entry.id.toString().padStart(5, '0'));
    const formattedDate = new Date(entry.entry_date).toLocaleDateString('en-IN', { day:'numeric', month:'short', year:'numeric' });

    let voucherTitle = 'Payment Receipt & Ledger Voucher';
    let directionText = isCustomer ? (entry.entry_type === 'Payment Received' ? 'Payment Received with thanks from' : 'Account Debited for') : (entry.entry_type === 'Payment Paid' ? 'Payment Disbursed with thanks to' : 'Account Credited for');

    const html = `
        <div class="printable-document">
            <div class="inv-header">
                <div class="inv-brand-box">
                    <img src="${logoUrl}" alt="${storeName}" class="inv-logo-img">
                    <div>
                        <div class="inv-store-name">${storeName}</div>
                        <div class="inv-store-tag">Official ERP Payment Receipt & Account Voucher</div>
                        <div style="font-size:0.75rem; color:#64748b; margin-top:3px; max-width:320px;">
                            ${storeAddress} &bull; Ph: ${storePhone}
                        </div>
                    </div>
                </div>
                <div class="inv-title-badge">
                    <h2>${voucherTitle}</h2>
                    <div class="inv-no">Receipt #${voucherNo}</div>
                    <div style="font-size:0.75rem; color:#64748b; margin-top:4px;">Date: <strong>${formattedDate}</strong></div>
                </div>
            </div>

            <div class="inv-meta-grid">
                <div class="inv-card-box">
                    <strong class="box-title">${directionText}</strong>
                    <h4>${entry.party_name}</h4>
                    <div><i class="fa-solid fa-user-tag"></i> Account Type: <strong>${isCustomer ? 'Customer Account' : 'Vendor Account'}</strong></div>
                    ${entry.party_phone ? `<div><i class="fa-solid fa-phone"></i> Mobile: <strong>${entry.party_phone}</strong></div>` : ''}
                </div>
                <div class="inv-card-box">
                    <strong class="box-title">Transaction & Settlement Details</strong>
                    <div>Transaction Type: <strong>${entry.entry_type}</strong></div>
                    ${entry.reference_no ? `<div>Reference / Instrument No: <strong>${entry.reference_no}</strong></div>` : ''}
                    <div>Transaction Date: <strong>${formattedDate}</strong></div>
                    <div>Recorded by: <strong>Authorized Store Admin</strong></div>
                </div>
            </div>

            <div style="background:#f8fafc; border:2px solid #e2e8f0; border-radius:10px; padding:20px; text-align:center; margin-bottom:20px;">
                <div style="font-size:0.8rem; text-transform:uppercase; color:#64748b; font-weight:700; letter-spacing:0.5px;">Transaction Settlement Amount</div>
                <div style="font-size:2.2rem; font-weight:900; color:#0f172a; margin:4px 0;">₹${amount.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}</div>
                <div style="font-size:0.85rem; color:#475569; font-style:italic;">"${entry.description || (entry.entry_type + ' posted to ledger')}"</div>
            </div>

            <div class="inv-card-box" style="margin-bottom:20px; display:flex; justify-content:space-between; align-items:center;">
                <div>
                    <strong class="box-title">Account Status & Balance Statement</strong>
                    <div style="font-size:0.85rem; color:#1e293b;">Current outstanding balance as of ${formattedDate}</div>
                </div>
                <div style="text-align:right;">
                    <div style="font-size:1.25rem; font-weight:800; color:${parseFloat(entry.balance || 0) > 0 ? '#d97706' : '#16a34a'};">
                        ₹${parseFloat(entry.balance || 0).toLocaleString('en-IN', { minimumFractionDigits: 2 })}
                    </div>
                    <div style="font-size:0.72rem; color:#64748b;">${isCustomer ? 'Accounts Receivable (Due from Customer)' : 'Accounts Payable (Due to Vendor)'}</div>
                </div>
            </div>

            <div class="inv-footer-signatures">
                <div style="font-size:0.75rem; color:#64748b; max-width:320px;">
                    <div>• Official digital payment voucher issued by ${storeName}.</div>
                    <div>• Verified and permanently posted to financial ledger.</div>
                </div>
                <div class="inv-sign-box">
                    <div class="inv-sign-line"></div>
                    <div class="inv-sign-label">Authorized Stamp & Signature<br><strong>${storeName}</strong></div>
                </div>
            </div>
        </div>
    `;

    document.getElementById('ledgerReceiptPrintArea').innerHTML = html;

    const partyPhone = entry.party_phone || '';
    const waBtn = document.getElementById('ledReceiptWhatsAppBtn');
    if (waBtn) {
        const msg = encodeURIComponent(`Dear ${entry.party_name},\nPlease find your official Payment Receipt from ${storeName}.\n\nReceipt No: #${voucherNo}\nDate: ${formattedDate}\nTransaction: ${entry.entry_type}\nAmount: Rs. ${amount.toFixed(2)}\nCurrent Outstanding Balance: Rs. ${parseFloat(entry.balance || 0).toFixed(2)}\nDescription: ${entry.description || '-'}\n\nRegards,\n${storeName}`);
        waBtn.href = partyPhone ? `https://wa.me/91${partyPhone}?text=${msg}` : `https://wa.me/?text=${msg}`;
    }

    openAdminModal('ledgerReceiptModal');
}

// -----------------------------------------------------------------------------
// STANDALONE CLEAN PRINT ENGINE (Solves blank page issue 100%)
// -----------------------------------------------------------------------------
function printInvoiceDocument(elementId) {
    const el = document.getElementById(elementId);
    if (!el) {
        window.print();
        return;
    }

    let printFrame = document.getElementById('printReceiptFrame');
    if (!printFrame) {
        printFrame = document.createElement('iframe');
        printFrame.id = 'printReceiptFrame';
        printFrame.style.position = 'fixed';
        printFrame.style.right = '0';
        printFrame.style.bottom = '0';
        printFrame.style.width = '0';
        printFrame.style.height = '0';
        printFrame.style.border = '0';
        printFrame.style.visibility = 'hidden';
        document.body.appendChild(printFrame);
    }

    const doc = printFrame.contentWindow.document;
    doc.open();
    doc.write(`
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="UTF-8">
            <title>RedValley Fashion Official Document</title>
            <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
            <style>
                * { box-sizing: border-box; margin: 0; padding: 0; }
                body {
                    font-family: 'Plus Jakarta Sans', Arial, sans-serif;
                    background: #ffffff !important;
                    color: #1e293b !important;
                    padding: 16px;
                    -webkit-print-color-adjust: exact !important;
                    print-color-adjust: exact !important;
                }
                .printable-document {
                    width: 100%;
                    max-width: 780px;
                    margin: 0 auto;
                    background: #ffffff !important;
                    color: #1e293b !important;
                    border: 1px solid #cbd5e1;
                    border-radius: 8px;
                    padding: 24px 28px;
                }
                .inv-header {
                    display: flex;
                    justify-content: space-between;
                    align-items: flex-start;
                    padding-bottom: 16px;
                    border-bottom: 2px solid #e2e8f0;
                    margin-bottom: 16px;
                }
                .inv-brand-box {
                    display: flex;
                    align-items: center;
                    gap: 12px;
                }
                .inv-logo-img {
                    width: 52px;
                    height: 52px;
                    object-fit: contain;
                    border-radius: 6px;
                }
                .inv-store-name {
                    font-size: 1.35rem;
                    font-weight: 800;
                    color: #0f172a;
                    font-family: 'Outfit', sans-serif;
                    line-height: 1.1;
                }
                .inv-store-tag {
                    font-size: 0.72rem;
                    color: #64748b;
                    font-weight: 600;
                    text-transform: uppercase;
                    margin-top: 2px;
                }
                .inv-title-badge {
                    text-align: right;
                }
                .inv-title-badge h2 {
                    font-size: 1.2rem;
                    font-weight: 800;
                    color: #c9184a;
                    text-transform: uppercase;
                    letter-spacing: 0.5px;
                }
                .inv-no {
                    font-size: 0.82rem;
                    font-weight: 700;
                    color: #334155;
                    background: #f1f5f9;
                    padding: 3px 10px;
                    border-radius: 4px;
                    display: inline-block;
                    border: 1px solid #e2e8f0;
                    margin-top: 4px;
                }
                .inv-meta-grid {
                    display: grid;
                    grid-template-columns: 1fr 1fr;
                    gap: 14px;
                    margin-bottom: 16px;
                }
                .inv-card-box {
                    background: #f8fafc;
                    border: 1px solid #e2e8f0;
                    border-radius: 6px;
                    padding: 10px 14px;
                    font-size: 0.8rem;
                    color: #475569;
                    line-height: 1.45;
                }
                .inv-card-box strong.box-title {
                    display: block;
                    font-size: 0.68rem;
                    font-weight: 700;
                    text-transform: uppercase;
                    color: #94a3b8;
                    margin-bottom: 4px;
                }
                .inv-card-box h4 {
                    font-size: 0.92rem;
                    font-weight: 700;
                    color: #0f172a;
                    margin-bottom: 4px;
                }
                .inv-table {
                    width: 100%;
                    border-collapse: collapse;
                    margin-bottom: 16px;
                }
                .inv-table th {
                    background: #0f172a !important;
                    color: #ffffff !important;
                    font-size: 0.74rem;
                    font-weight: 700;
                    text-transform: uppercase;
                    padding: 9px 12px;
                    text-align: left;
                    -webkit-print-color-adjust: exact !important;
                    print-color-adjust: exact !important;
                }
                .inv-table td {
                    padding: 10px 12px;
                    border-bottom: 1px solid #e2e8f0;
                    font-size: 0.82rem;
                    color: #1e293b;
                }
                .inv-totals-box {
                    margin-left: auto;
                    width: 280px;
                    background: #f8fafc;
                    border: 1px solid #e2e8f0;
                    border-radius: 6px;
                    padding: 12px 14px;
                    margin-bottom: 16px;
                }
                .inv-total-row {
                    display: flex;
                    justify-content: space-between;
                    font-size: 0.82rem;
                    color: #475569;
                    padding: 4px 0;
                }
                .inv-total-row.grand {
                    font-size: 1rem;
                    font-weight: 800;
                    color: #0f172a;
                    border-top: 2px dashed #cbd5e1;
                    margin-top: 6px;
                    padding-top: 6px;
                }
                .inv-footer-signatures {
                    display: flex;
                    justify-content: space-between;
                    align-items: flex-end;
                    margin-top: 22px;
                    padding-top: 16px;
                    border-top: 1px dashed #cbd5e1;
                }
                .inv-sign-box {
                    text-align: center;
                    width: 170px;
                }
                .inv-sign-line {
                    border-bottom: 1px solid #0f172a;
                    margin-bottom: 5px;
                    height: 32px;
                }
                .inv-sign-label {
                    font-size: 0.72rem;
                    color: #64748b;
                    font-weight: 600;
                }
                @media print {
                    body { padding: 0 !important; }
                    .printable-document { border: none !important; padding: 10px !important; }
                    @page { margin: 10mm; }
                }
            </style>
        </head>
        <body>
            ${el.innerHTML}
        </body>
        </html>
    `);
    doc.close();

    setTimeout(() => {
        printFrame.contentWindow.focus();
        printFrame.contentWindow.print();
    }, 300);
}

// Direct Manual Sale Modal trigger (uses enquiry endpoint with confirmed status)
function openAddEnquiryModal() {
    const custName = prompt("Enter Customer Name:");
    if (!custName) return;
    const custPhone = prompt("Enter Customer Mobile Number (10 digits):");
    if (!custPhone) return;
    const item = prompt("Enter Product / Style Title:", "Pure Cotton Kurti Set");
    const amount = prompt("Enter Total Sale Amount (₹):", "899");
    if (!amount) return;

    fetch('../api/enquiries.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
            name: custName,
            phone: custPhone,
            product_name: item,
            price: parseFloat(amount),
            quantity: 1,
            source: 'Direct Store Sale'
        })
    }).then(r => r.json()).then(d => {
        if (d.success) {
            alert('Direct Sale / Order recorded! Ref: ' + d.enquiry_number);
            loadAllERPData();
        }
    });
}

// 11. UI Events & Tab Switchers
function bindEvents() {
    // Sales Tab filters
    const sSearch = document.getElementById('salesSearchInput');
    if (sSearch) {
        sSearch.addEventListener('input', (e) => {
            state.salesSearch = e.target.value.trim();
            renderEnquiries();
        });
    }

    const sFilter = document.getElementById('salesStatusFilter');
    if (sFilter) {
        sFilter.addEventListener('change', (e) => {
            state.salesFilter = e.target.value;
            renderEnquiries();
        });
    }

    // Products Tab filters
    const pSearch = document.getElementById('productSearchInput');
    if (pSearch) {
        pSearch.addEventListener('input', (e) => {
            state.productSearch = e.target.value.trim();
            renderProducts();
        });
    }

    const pFilter = document.getElementById('productCategoryFilter');
    if (pFilter) {
        pFilter.addEventListener('change', (e) => {
            state.productCategory = e.target.value;
            renderProducts();
        });
    }

    // Customer search
    const cSearch = document.getElementById('customerSearchInput');
    if (cSearch) {
        cSearch.addEventListener('input', (e) => {
            state.customerSearch = e.target.value.trim();
            renderCustomers();
        });
    }

    // Vendor search
    const vSearch = document.getElementById('vendorSearchInput');
    if (vSearch) {
        vSearch.addEventListener('input', (e) => {
            state.vendorSearch = e.target.value.trim();
            renderVendors();
        });
    }

    // Purchase search & vendor filter
    const purSearch = document.getElementById('purchaseSearchInput');
    if (purSearch) {
        purSearch.addEventListener('input', (e) => {
            state.purchaseSearch = e.target.value.trim();
            renderPurchases();
        });
    }

    const purVFilter = document.getElementById('purchaseVendorFilter');
    if (purVFilter) {
        purVFilter.addEventListener('change', (e) => {
            state.purchaseVendor = parseInt(e.target.value) || 0;
            renderPurchases();
        });
    }

    // Ledger filters
    const lSearch = document.getElementById('ledgerSearchInput');
    if (lSearch) {
        lSearch.addEventListener('input', (e) => {
            state.ledgerSearch = e.target.value.trim();
            renderLedger();
        });
    }

    const lParty = document.getElementById('ledgerPartyTypeFilter');
    if (lParty) {
        lParty.addEventListener('change', (e) => {
            state.ledgerPartyType = e.target.value;
            renderLedger();
        });
    }
}

// Tab navigation handler with URL hash & localStorage persistence
function switchAdminTab(tabName, updateHash = true) {
    const validTabs = ['dashboard', 'sales', 'products', 'customers', 'vendors', 'purchases', 'ledger', 'categories', 'hero', 'footer', 'settings'];
    if (!validTabs.includes(tabName)) tabName = 'dashboard';

    state.currentTab = tabName;

    // Save active tab in localStorage so it survives page reloads
    try {
        localStorage.setItem('redvalley_admin_tab', tabName);
    } catch (e) {}

    // Update URL hash without causing a page jump
    if (updateHash && window.location.hash.replace('#', '') !== tabName) {
        if (window.history && window.history.replaceState) {
            window.history.replaceState(null, '', '#' + tabName);
        } else {
            window.location.hash = '#' + tabName;
        }
    }

    document.querySelectorAll('.admin-tab-pane').forEach(el => el.style.display = 'none');
    document.querySelectorAll('.nav-item-btn').forEach(btn => btn.classList.remove('active'));

    const activePane = document.getElementById('tab-' + tabName);
    const activeBtn = document.getElementById('nav-' + tabName);

    if (activePane) activePane.style.display = 'block';
    if (activeBtn) activeBtn.classList.add('active');

    // Update Topbar Title
    const titleEl = document.getElementById('pageTitleHeading');
    const subEl = document.getElementById('pageSubtitleHeading');

    const titles = {
        'dashboard': ['Executive Command Center', 'Real-time financial summary, gross margin & urgent actions'],
        'sales': ['Sell & Customer Enquiries', 'Track website order enquiries, phone call leads & delivery stages'],
        'products': ['Product Inventory & Profit Tracking', 'Cost price, selling price, margins, vendor links & stock counts'],
        'customers': ['Customer Accounts & Receivables', 'Customer profiles, order history, lifetime value & outstanding receivables'],
        'vendors': ['Vendor & Fabric Suppliers', 'Mills, wholesale partners, mandis, GSTIN & payables'],
        'purchases': ['Purchase Invoices & Stock Inward', 'Record wholesale purchases, bills & auto-update inventory'],
        'ledger': ['Accounts & General Ledger', 'Comprehensive debit, credit, accounts receivable & payable statements'],
        'categories': ['Product Categories Management', 'Manage storefront category collections, badges, and display orders'],
        'hero': ['Hero Section & Carousel Management', 'Manage Slider 1, Slider 2, headlines, badges, background images, buttons & active toggles'],
        'footer': ['Footer & Social Media Management', 'Manage footer store bio, support timings, copyright line, and social channel links'],
        'settings': ['Website Management & Content (CMS)', 'Update logo, store name, phone, WhatsApp, email, address, banners, and coupons']
    };

    if (titles[tabName]) {
        if (titleEl) titleEl.textContent = titles[tabName][0];
        if (subEl) subEl.textContent = titles[tabName][1];
    }

    // Trigger tab-specific refresh if switching
    if (tabName === 'hero') {
        renderHeroSlides();
    } else if (tabName === 'footer') {
        renderFooterSettings();
        renderFooterCollections();
    } else if (tabName === 'categories') {
        renderCategories();
    } else if (tabName === 'settings') {
        renderSettings();
    } else if (tabName === 'ledger') {
        renderLedger();
    }
}

async function handleLogout() {
    if (!confirm('Do you want to log out from RedValley ERP?')) return;
    try {
        await fetch('../api/auth.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ action: 'logout' })
        });
    } finally {
        window.location.href = 'login.php';
    }
}
