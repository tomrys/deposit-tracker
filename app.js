const API_URL = 'api.php';
let currentPendingItems = [];
let filteredItems = [];
let selectedIds = new Set();
let curLang = localStorage.getItem('deposit_lang') || 'pl';
let financeChart = null;
let itemTypes = [];

const TRANSLATIONS = {
    en: {
        title: "Deposit Tracker", history: "History", balance_check: "Balance Check", total_outcome: "TOTAL OUTCOME",
        paid: "Paid", total_income: "TOTAL INCOME", returned: "Returned", inventory: "INVENTORY",
        balance: "BALANCE", log_new_purchase: "Log New Purchase", pending_returns: "Pending Returns", select_all: "Select All",
        loading: "Loading...", no_items: "No items.", items: "items", bulk_return: "Return", bulk_lost: "Lost",
        bulk_empty: "Empty", bulk_full: "Full", bulk_date: "Date", change_date: "Change Date", apply_selected: "Apply to Selected",
        log_items: "Log Items", purchase: "Purchase", found: "Found", type: "Type", quantity: "Quantity", unit_value: "Unit Value",
        cancel: "Cancel", save: "Save", edit_record: "Edit Record", amount: "Amount", delete: "Delete", history_title: "History",
        status: "Status", bought: "Bought", no_history: "No history found.", confirm_delete: "Permanently delete selected?",
        perfect: "Perfect Balance", surplus: "Surplus (Profit)", missing: "Missing / Loss",
        full_state: "Full", empty_state: "Empty", found_badge: "FOUND",
        filter: "Filter", filter_all: "All", filter_full: "Full Only", filter_empty: "Empty Only",
        filter_glass: "Glass Only", filter_plastic: "Plastic Only", filter_can: "Cans Only",
        export_csv: "Export CSV"
    },
    pl: {
        title: "Kaucjomierz", history: "Historia", balance_check: "Bilans Kaucji", total_outcome: "WYDATKI",
        paid: "Zapłacono", total_income: "ZWROTY", returned: "Odzyskano", inventory: "MAGAZYN",
        balance: "SALDO", log_new_purchase: "Dodaj Zakup", pending_returns: "Do Zwrotu", select_all: "Zaznacz wszystko",
        loading: "Ładowanie...", no_items: "Brak pozycji.", items: "poz.", bulk_return: "Zwróć", bulk_lost: "Strata",
        bulk_empty: "Puste", bulk_full: "Pełne", bulk_date: "Data", change_date: "Zmień datę", apply_selected: "Zastosuj",
        log_items: "Dodaj Pozycje", purchase: "Zakup", found: "Znalezione", type: "Rodzaj", quantity: "Ilość", unit_value: "Cena jedn.",
        cancel: "Anuluj", save: "Zapisz", edit_record: "Edytuj wpis", amount: "Kwota", delete: "Usuń", history_title: "Historia",
        status: "Status", bought: "Kupiono", no_history: "Brak historii.", confirm_delete: "Usunąć trwale zaznaczone?",
        perfect: "Idealnie", surplus: "Nadwyżka (Zysk)", missing: "Brakuje / Strata",
        full_state: "Pełne", empty_state: "Puste", found_badge: "ZNALEZ.",
        filter: "Filtruj", filter_all: "Wszystkie", filter_full: "Tylko Pełne", filter_empty: "Tylko Puste",
        filter_glass: "Tylko Szkło", filter_plastic: "Tylko Plastik", filter_can: "Tylko Puszki",
        export_csv: "Eksport CSV"
    }
};

function t(key) { return TRANSLATIONS[curLang][key] || key; }

function setLanguage(lang) {
    curLang = lang;
    localStorage.setItem('deposit_lang', lang);
    document.getElementById('lang-pl').classList.toggle('active', lang === 'pl');
    document.getElementById('lang-en').classList.toggle('active', lang === 'en');
    document.querySelectorAll('[data-i18n]').forEach(el => {
        const key = el.getAttribute('data-i18n');
        if(TRANSLATIONS[lang][key]) el.innerText = TRANSLATIONS[lang][key];
    });
    fetchData();
}

async function fetchTypes() {
    itemTypes = await (await fetch(`${API_URL}?action=types`)).json();
    const opts = itemTypes.map(t => `<option value="${t.name}" data-price="${t.price}" data-img="${t.image_key}">${t.name} (${t.price} PLN)</option>`).join('');
    document.getElementById('inputType').innerHTML = opts;
    document.getElementById('editType').innerHTML = opts;
    updatePriceDisplay();
}

async function fetchData() {
    try {
        const summary = await (await fetch(`${API_URL}?action=summary`)).json();
        document.getElementById('stat-paid').innerText = (parseFloat(summary.total_paid) || 0).toFixed(2);
        document.getElementById('stat-returned').innerText = (parseFloat(summary.total_returned) || 0).toFixed(2);
        document.getElementById('stat-inventory').innerText = (parseFloat(summary.inventory_value) || 0).toFixed(2);
        document.getElementById('stat-count').innerText = `${summary.full_bottles || 0} ${t('full_state')} / ${summary.empty_bottles || 0} ${t('empty_state')}`;
        
        const balance = parseFloat(summary.balance) || 0;
        const balEl = document.getElementById('stat-balance');
        balEl.innerText = (balance >= 0 ? "+" : "") + balance.toFixed(2) + " PLN";
        balEl.className = "fw-bold mb-0 " + (balance === 0 ? "text-secondary" : (balance > 0 ? "text-success" : "text-danger"));
        document.getElementById('balance-message').innerHTML = balance === 0 ? t('perfect') : (balance > 0 ? t('surplus') : t('missing'));

        currentPendingItems = await (await fetch(`${API_URL}?action=pending`)).json();
        applyFilter('all'); // Reset filter on refresh
        
        renderChart();
    } catch (e) { console.error(e); }
}

function renderList() {
    const list = document.getElementById('pending-list');
    document.getElementById('pending-count').innerText = filteredItems.length + " " + t('items');
    
    if (filteredItems.length === 0) {
        list.innerHTML = `<div class="p-4 text-center text-muted">${t('no_items')}</div>`;
        return;
    }

    list.innerHTML = '';
    filteredItems.forEach(item => {
        const isSelected = selectedIds.has(item.id.toString());
        const isEmpty = item.is_empty == 1;
        
        // Find image key from types or fallback
        const typeObj = itemTypes.find(t => t.name === item.type);
        const imgKey = typeObj ? typeObj.image_key : (item.type.includes('Plastic') ? 'plastic' : (item.type.includes('Can') ? 'can' : 'glass'));
        const imgSrc = `assets/${imgKey}_${isEmpty ? 'empty' : 'full'}.png`;

        list.innerHTML += `
            <div class="list-group-item py-3 ${isSelected ? 'item-selected' : ''}">
                <div class="d-flex align-items-center gap-3">
                    <input type="checkbox" class="item-checkbox" data-id="${item.id}" ${isSelected ? 'checked' : ''} onchange="toggleSelection(this)">
                    <img src="${imgSrc}" class="status-image" alt="${isEmpty ? 'Empty' : 'Full'}">
                    <div class="flex-grow-1">
                        <div class="fw-bold">
                            ${item.type} 
                            ${item.origin === 'found' ? `<span class="badge bg-success" style="font-size:0.6em">${t('found_badge')}</span>` : ''}
                        </div>
                        <div class="small text-muted">
                            ${new Date(item.purchase_date).toLocaleDateString('pl-PL')} &bull; 
                            <span class="${isEmpty ? 'item-empty-text' : 'item-full-text'}">${isEmpty ? t('empty_state') : t('full_state')}</span>
                        </div>
                    </div>
                    <div class="fw-bold me-2">${parseFloat(item.amount).toFixed(2)}</div>
                    <button class="btn btn-outline-secondary btn-action" onclick="openEdit(${item.id})"><i class="bi bi-pencil"></i></button>
                </div>
            </div>`;
    });
    updateBulkBar();
}

function applyFilter(criteria) {
    if (criteria === 'all') filteredItems = currentPendingItems;
    else if (criteria === 'full') filteredItems = currentPendingItems.filter(i => i.is_empty == 0);
    else if (criteria === 'empty') filteredItems = currentPendingItems.filter(i => i.is_empty == 1);
    else if (criteria === 'glass') filteredItems = currentPendingItems.filter(i => i.type.includes('Glass'));
    else if (criteria === 'plastic') filteredItems = currentPendingItems.filter(i => i.type.includes('Plastic'));
    else if (criteria === 'can') filteredItems = currentPendingItems.filter(i => i.type.includes('Can'));
    renderList();
}

async function renderChart() {
    const data = await (await fetch(`${API_URL}?action=chart_data`)).json();
    const ctx = document.getElementById('financeChart').getContext('2d');
    
    if (financeChart) financeChart.destroy();
    
    financeChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: data.labels,
            datasets: [
                { label: t('paid'), data: data.paid, borderColor: '#e74a3b', tension: 0.1, fill: false },
                { label: t('returned'), data: data.returned, borderColor: '#1cc88a', tension: 0.1, fill: false }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { position: 'bottom' } }
        }
    });
}

function toggleSelection(checkbox) {
    const id = checkbox.getAttribute('data-id');
    checkbox.checked ? selectedIds.add(id) : selectedIds.delete(id);
    checkbox.closest('.list-group-item').classList.toggle('item-selected', checkbox.checked);
    updateBulkBar();
}

function toggleSelectAll() {
    const allSelected = selectedIds.size === filteredItems.length && filteredItems.length > 0;
    if (allSelected) selectedIds.clear();
    else filteredItems.forEach(i => selectedIds.add(i.id.toString()));
    renderList();
}

function clearSelection() { selectedIds.clear(); renderList(); }
function updateBulkBar() {
    document.getElementById('bulkBar').style.display = selectedIds.size > 0 ? 'block' : 'none';
    document.getElementById('selectedCount').innerText = selectedIds.size;
}

async function bulkUpdate(params) {
    await fetch(`${API_URL}?action=status`, { method: 'POST', body: JSON.stringify({ id: Array.from(selectedIds), ...params }) });
    if (!params.purchase_date) selectedIds.clear();
    fetchData();
}

async function applyBulkDate() {
    const date = document.getElementById('bulkInputDate').value;
    await bulkUpdate({ purchase_date: date });
    bootstrap.Modal.getInstance(document.getElementById('bulkDateModal')).hide();
    selectedIds.clear();
    fetchData();
}

async function bulkDelete() {
    if (!confirm(t('confirm_delete'))) return;
    await fetch(`${API_URL}?action=delete`, { method: 'POST', body: JSON.stringify({ id: Array.from(selectedIds) }) });
    selectedIds.clear();
    fetchData();
}

function openEdit(id) {
    const item = currentPendingItems.find(i => i.id == id);
    document.getElementById('editId').value = item.id;
    document.getElementById('editDate').value = item.purchase_date;
    document.getElementById('editType').value = item.type;
    document.getElementById('editAmount').value = item.amount;
    document.getElementById('editOrigin').value = item.origin;
    new bootstrap.Modal(document.getElementById('editModal')).show();
}

async function saveEdit() {
    await fetch(`${API_URL}?action=update`, { method: 'POST', body: JSON.stringify({
        id: document.getElementById('editId').value,
        purchase_date: document.getElementById('editDate').value,
        type: document.getElementById('editType').value,
        amount: document.getElementById('editAmount').value,
        origin: document.getElementById('editOrigin').value
    })});
    bootstrap.Modal.getInstance(document.getElementById('editModal')).hide();
    fetchData();
}

async function logTransaction() {
    const sel = document.getElementById('inputType');
    const payload = {
        type: sel.value,
        amount: sel.options[sel.selectedIndex].getAttribute('data-price'),
        quantity: document.getElementById('inputQuantity').value,
        origin: document.getElementById('inputOrigin').value,
        date: document.getElementById('inputDate').value
    };
    await fetch(`${API_URL}?action=buy`, { method: 'POST', body: JSON.stringify(payload) });
    bootstrap.Modal.getInstance(document.getElementById('addModal')).hide();
    fetchData();
}

async function fetchHistory() {
    const items = await (await fetch(`${API_URL}?action=history`)).json();
    const tbody = document.getElementById('history-list');
    tbody.innerHTML = items.length === 0 ? `<tr><td colspan="5" class="text-center p-3 text-muted">${t('no_history')}</td></tr>` : '';
    items.forEach(i => {
        const statusMap = { 'returned': t('returned'), 'lost': t('bulk_lost'), 'pending': 'Pending' };
        const status = statusMap[i.status] || i.status;
        tbody.innerHTML += `<tr><td class="ps-3">${i.type}</td><td><span class="badge ${i.status === 'returned' ? 'bg-success' : 'bg-danger'}">${status}</span></td><td>${new Date(i.purchase_date).toLocaleDateString('pl-PL')}</td><td>${new Date(i.return_date).toLocaleDateString('pl-PL')}</td><td class="text-end pe-3">${parseFloat(i.amount).toFixed(2)}</td></tr>`;
    });
}

function updatePriceDisplay() {
    const sel = document.getElementById('inputType');
    if(sel.selectedIndex >= 0) {
        document.getElementById('displayPrice').innerText = parseFloat(sel.options[sel.selectedIndex].getAttribute('data-price')).toFixed(2) + ' PLN';
    }
}
document.getElementById('inputType').addEventListener('change', updatePriceDisplay);

// Robust setOrigin function
function setOrigin(origin) {
    document.getElementById('inputOrigin').value = origin;
    const p = document.getElementById('tab-purchase');
    const f = document.getElementById('tab-found');
    
    if(origin === 'purchase') {
        p.classList.add('active');
        f.classList.remove('active');
    } else {
        p.classList.remove('active');
        f.classList.add('active');
    }
}

// Initial Load
fetchTypes().then(() => setLanguage(curLang));