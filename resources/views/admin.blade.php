<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ticket Admin - Realtime Database</title>
    <script src="https://cdn.jsdelivr.net/npm/@supabase/supabase-js@2"></script>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            font-size: 13px;
            line-height: 1.45;
            color: #111827;
            background: #f3f4f6;
        }
        a { color: #1d4ed8; text-decoration: none; }
        a:hover { text-decoration: underline; }
        .topbar {
            background: #ffffff;
            border-bottom: 1px solid #d1d5db;
            padding: 10px 16px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }
        .topbar-left {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }
        .topbar h1 {
            margin: 0;
            font-size: 15px;
            font-weight: 700;
        }
        .topbar-right {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
            color: #4b5563;
            font-size: 12px;
        }
        .status-tag {
            display: inline-block;
            padding: 2px 8px;
            border: 1px solid #d1d5db;
            border-radius: 3px;
            background: #f9fafb;
            font-size: 12px;
            color: #374151;
        }
        .status-tag.connected {
            border-color: #86efac;
            background: #f0fdf4;
            color: #166534;
        }
        .status-tag.error {
            border-color: #fca5a5;
            background: #fef2f2;
            color: #991b1b;
        }
        .container {
            max-width: 1180px;
            margin: 16px auto;
            padding: 0 12px 32px;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }
        .card {
            background: #ffffff;
            border: 1px solid #d1d5db;
            border-radius: 4px;
            padding: 14px 16px;
        }
        .card-header {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            margin-bottom: 12px;
        }
        .card-header h2 {
            margin: 0;
            font-size: 14px;
            font-weight: 700;
        }
        .toolbar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
        }
        input[type="text"],
        input[type="email"],
        input[type="password"],
        input[type="number"],
        select {
            font-family: inherit;
            font-size: 13px;
            padding: 5px 8px;
            border: 1px solid #d1d5db;
            border-radius: 3px;
            background: #ffffff;
            color: #111827;
        }
        input:focus, select:focus {
            outline: 2px solid #93c5fd;
            outline-offset: 0;
            border-color: #2563eb;
        }
        button {
            font-family: inherit;
            font-size: 12px;
            font-weight: 600;
            padding: 6px 10px;
            border: 1px solid #d1d5db;
            border-radius: 3px;
            background: #ffffff;
            color: #111827;
            cursor: pointer;
        }
        button:hover { background: #f3f4f6; }
        button:disabled { opacity: 0.6; cursor: not-allowed; }
        button.btn-primary {
            background: #1d4ed8;
            border-color: #1d4ed8;
            color: #ffffff;
        }
        button.btn-primary:hover { background: #1e40af; }
        button.btn-danger {
            background: #ffffff;
            border-color: #fca5a5;
            color: #b91c1c;
        }
        button.btn-danger:hover { background: #fef2f2; }
        .table-wrap {
            width: 100%;
            overflow-x: auto;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }
        th, td {
            text-align: left;
            padding: 7px 8px;
            border-bottom: 1px solid #e5e7eb;
            vertical-align: middle;
            white-space: nowrap;
        }
        th {
            background: #f8f9fa;
            font-weight: 600;
            color: #374151;
            border-top: 1px solid #e5e7eb;
        }
        tr.row-flash td {
            background-color: #fef9c3;
            transition: background-color 0.9s ease;
        }
        td input.cell-input {
            width: 100%;
            min-width: 72px;
            padding: 4px 6px;
            font-size: 12px;
        }
        td input.cell-num {
            width: 86px;
            padding: 4px 6px;
            font-size: 12px;
        }
        .actions-cell {
            display: flex;
            gap: 6px;
        }
        .muted { color: #6b7280; }
        .mono { font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace; font-size: 11px; }
        .hidden { display: none !important; }
        .auth-wrap {
            max-width: 380px;
            margin: 48px auto;
            padding: 0 12px;
        }
        .form-grid {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .field {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }
        .field label {
            font-size: 12px;
            font-weight: 600;
            color: #374151;
        }
        .field input, .field select { width: 100%; }
        .two-col {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }
        @media (max-width: 520px) {
            .two-col { grid-template-columns: 1fr; }
        }
        .alert {
            padding: 8px 10px;
            border-radius: 3px;
            font-size: 12px;
            margin-bottom: 10px;
            border: 1px solid #d1d5db;
            background: #f9fafb;
        }
        .alert.err {
            border-color: #fca5a5;
            background: #fef2f2;
            color: #991b1b;
        }
        .alert.ok {
            border-color: #86efac;
            background: #f0fdf4;
            color: #166534;
        }
        .modal-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(17, 24, 39, 0.45);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 16px;
            z-index: 50;
        }
        .modal-box {
            background: #ffffff;
            border: 1px solid #d1d5db;
            border-radius: 4px;
            width: 100%;
            max-width: 480px;
            padding: 16px;
        }
        .modal-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 12px;
            padding-bottom: 8px;
            border-bottom: 1px solid #e5e7eb;
        }
        .modal-header h3 {
            margin: 0;
            font-size: 14px;
            font-weight: 700;
        }
        .modal-footer {
            display: flex;
            justify-content: flex-end;
            gap: 8px;
            margin-top: 14px;
            padding-top: 10px;
            border-top: 1px solid #e5e7eb;
        }
        .add-tier-row {
            margin-top: 10px;
            padding-top: 10px;
            border-top: 1px solid #e5e7eb;
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            align-items: center;
        }
    </style>
</head>
<body>
    <!-- Auth Gate -->
    <div id="adminAuthBox" class="auth-wrap">
        <div class="card">
            <div class="card-header">
                <h2>Ticket Admin Sign In</h2>
                <a href="/">Storefront</a>
            </div>
            <div id="authMessage" class="alert hidden"></div>
            <form id="adminAuthForm" onsubmit="handleAdminEmailAuth(event)" class="form-grid">
                <div class="field">
                    <label for="adminEmail">Email</label>
                    <input type="email" id="adminEmail" required placeholder="admin@example.com">
                </div>
                <div class="field">
                    <label for="adminPassword">Password</label>
                    <input type="password" id="adminPassword" required minlength="6" placeholder="Password">
                </div>
                <div style="display:flex; gap:8px;">
                    <button type="submit" id="adminAuthBtn" class="btn-primary" style="flex:1;">Sign In</button>
                    <button type="button" id="adminToggleModeBtn" onclick="toggleAdminAuthMode()">Create Account</button>
                </div>
                <button type="button" onclick="handleAdminGoogleAuth()">Sign in with Google</button>
            </form>
        </div>
    </div>

    <!-- Admin Workspace -->
    <div id="adminApp" class="hidden">
        <header class="topbar">
            <div class="topbar-left">
                <h1>Ticket Admin</h1>
                <a href="/" target="_blank">Open Storefront</a>
                <span id="adminRtStatus" class="status-tag">Realtime: Connecting</span>
            </div>
            <div class="topbar-right">
                <span id="adminUserEmail"></span>
                <button type="button" onclick="handleAdminSignOut()">Sign out</button>
            </div>
        </header>

        <main class="container">
            <div id="adminToast" class="alert hidden"></div>

            <!-- Section 1: Ticket Registrations CRUD -->
            <section class="card">
                <div class="card-header">
                    <h2>Registrations (<span id="regCount">0</span>)</h2>
                    <div class="toolbar">
                        <input type="text" id="regSearch" oninput="renderRegistrations()" placeholder="Search ref, name, email, tier...">
                        <button type="button" class="btn-primary" onclick="openRegModal()">+ Add Registration</button>
                    </div>
                </div>
                <div class="table-wrap">
                    <table id="registrationsTable">
                        <thead>
                            <tr>
                                <th>Ref</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>ONCE ID</th>
                                <th>Tier</th>
                                <th>Qty</th>
                                <th>Seats</th>
                                <th>Payment</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="registrationsBody">
                            <tr><td colspan="10" class="muted">Loading registrations...</td></tr>
                        </tbody>
                    </table>
                </div>
            </section>

            <!-- Section 2: Ticket Tiers / Quota CRUD -->
            <section class="card">
                <div class="card-header">
                    <h2>Ticket Tiers &amp; Seat Quota</h2>
                    <span class="muted">Changes sync immediately to the storefront</span>
                </div>
                <div class="table-wrap">
                    <table id="tiersTable">
                        <thead>
                            <tr>
                                <th>Key</th>
                                <th>Name</th>
                                <th>Price (IDR)</th>
                                <th>Total Quota</th>
                                <th>Remaining</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="tiersBody">
                            <tr><td colspan="6" class="muted">Loading tiers...</td></tr>
                        </tbody>
                    </table>
                </div>
                <form id="addTierForm" onsubmit="createTier(event)" class="add-tier-row">
                    <input type="text" id="newTierKey" required placeholder="key (e.g. cat5)" style="width:105px;">
                    <input type="text" id="newTierName" required placeholder="Tier display name" style="flex:1; min-width:150px;">
                    <input type="number" id="newTierPrice" required min="0" placeholder="Price IDR" style="width:110px;">
                    <input type="number" id="newTierQuota" required min="1" placeholder="Quota" style="width:80px;">
                    <input type="number" id="newTierRemaining" required min="0" placeholder="Remaining" style="width:86px;">
                    <button type="submit" class="btn-primary">+ Add Tier</button>
                </form>
            </section>
        </main>
    </div>

    <!-- Create / Edit Registration Modal -->
    <div id="regModal" class="modal-backdrop hidden">
        <div class="modal-box">
            <div class="modal-header">
                <h3 id="regModalTitle">Add Registration</h3>
                <button type="button" onclick="closeRegModal()">Close</button>
            </div>
            <div id="regModalErr" class="alert err hidden"></div>
            <form id="regForm" onsubmit="saveRegistration(event)" class="form-grid">
                <input type="hidden" id="regId">
                <div class="two-col">
                    <div class="field">
                        <label for="regName">Name</label>
                        <input type="text" id="regName" required>
                    </div>
                    <div class="field">
                        <label for="regOnceId">ONCE ID</label>
                        <input type="text" id="regOnceId" required placeholder="ONCE-123456">
                    </div>
                </div>
                <div class="two-col">
                    <div class="field">
                        <label for="regEmail">Email</label>
                        <input type="email" id="regEmail" required>
                    </div>
                    <div class="field">
                        <label for="regPhone">Phone</label>
                        <input type="text" id="regPhone" required placeholder="+62 812...">
                    </div>
                </div>
                <div class="two-col">
                    <div class="field">
                        <label for="regTier">Tier</label>
                        <select id="regTier" required></select>
                    </div>
                    <div class="field">
                        <label for="regQty">Quantity (1-4)</label>
                        <input type="number" id="regQty" min="1" max="4" value="1" required>
                    </div>
                </div>
                <div class="two-col">
                    <div class="field">
                        <label for="regSeats">Seats</label>
                        <input type="text" id="regSeats" placeholder="Auto-assigned if blank">
                    </div>
                    <div class="field">
                        <label for="regPayment">Payment Method</label>
                        <select id="regPayment">
                            <option value="Credit Card">Credit Card</option>
                            <option value="Virtual Account">Virtual Account</option>
                            <option value="E-Wallet">E-Wallet</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" onclick="closeRegModal()">Cancel</button>
                    <button type="submit" id="regSaveBtn" class="btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const SUPABASE_URL = @json(config('services.supabase.url'));
        const SUPABASE_ANON_KEY = @json(config('services.supabase.anon_key'));
        const sb = window.supabase.createClient(SUPABASE_URL, SUPABASE_ANON_KEY);

        const TIER_PLACEMENT = {
            vip: { gate: 'GATE VIP-1', section: 'PIT A (Front Stage)' },
            cat1: { gate: 'GATE 2 (Floor South)', section: 'SECTOR 102 (Center Floor)' },
            cat2: { gate: 'GATE 4 (Lower West)', section: 'SECTOR 208 (Lower Elevated)' },
            cat3: { gate: 'GATE 6 (Upper East)', section: 'SECTOR 314 (Upper Bowl)' },
            cat4: { gate: 'GATE 8 (General North)', section: 'SECTOR 420 (Skyline Bleachers)' },
        };

        let adminUser = null;
        let adminAuthMode = 'login';
        let registrations = [];
        let tiers = [];
        let adminChannel = null;
        let flashedIds = new Set();

        function escapeHtml(val) {
            return String(val ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;');
        }

        function showToast(msg, isError = false) {
            const el = document.getElementById('adminToast');
            el.textContent = msg;
            el.className = 'alert ' + (isError ? 'err' : 'ok');
            clearTimeout(el._timer);
            el._timer = setTimeout(() => { el.className = 'alert hidden'; }, 4000);
        }

        function toggleAdminAuthMode() {
            adminAuthMode = adminAuthMode === 'login' ? 'register' : 'login';
            document.getElementById('adminAuthBtn').textContent = adminAuthMode === 'register' ? 'Create Account' : 'Sign In';
            document.getElementById('adminToggleModeBtn').textContent = adminAuthMode === 'register' ? 'Back to Sign In' : 'Create Account';
            document.getElementById('authMessage').className = 'alert hidden';
        }

        async function handleAdminEmailAuth(e) {
            e.preventDefault();
            const email = document.getElementById('adminEmail').value.trim();
            const password = document.getElementById('adminPassword').value;
            const msgEl = document.getElementById('authMessage');
            const btn = document.getElementById('adminAuthBtn');
            btn.disabled = true;

            try {
                const res = adminAuthMode === 'register'
                    ? await sb.auth.signUp({ email, password })
                    : await sb.auth.signInWithPassword({ email, password });

                if (res.error) {
                    msgEl.textContent = res.error.message;
                    msgEl.className = 'alert err';
                    return;
                }
                if (!res.data.session) {
                    msgEl.textContent = 'Check your email to confirm your account before signing in.';
                    msgEl.className = 'alert ok';
                }
            } finally {
                btn.disabled = false;
            }
        }

        async function handleAdminGoogleAuth() {
            const { error } = await sb.auth.signInWithOAuth({
                provider: 'google',
                options: { redirectTo: window.location.origin + '/admin' }
            });
            if (error) {
                const msgEl = document.getElementById('authMessage');
                msgEl.textContent = error.message;
                msgEl.className = 'alert err';
            }
        }

        async function handleAdminSignOut() {
            await sb.auth.signOut();
        }

        function setAdminRtStatus(status) {
            const el = document.getElementById('adminRtStatus');
            if (!el) return;
            if (status === 'SUBSCRIBED') {
                el.textContent = 'Realtime: Connected';
                el.className = 'status-tag connected';
            } else if (status === 'CHANNEL_ERROR' || status === 'TIMED_OUT' || status === 'CLOSED') {
                el.textContent = 'Realtime: Disconnected';
                el.className = 'status-tag error';
            } else {
                el.textContent = 'Realtime: Connecting';
                el.className = 'status-tag';
            }
        }

        async function fetchAllData() {
            const [regRes, tierRes] = await Promise.all([
                sb.from('ticket_registrations').select('*').order('created_at', { ascending: false }),
                sb.from('ticket_tiers').select('*').order('base_price', { ascending: false })
            ]);
            if (regRes.error) showToast('Failed to load registrations: ' + regRes.error.message, true);
            if (tierRes.error) showToast('Failed to load tiers: ' + tierRes.error.message, true);
            registrations = regRes.data || [];
            tiers = tierRes.data || [];
            renderRegistrations();
            renderTiers();
            populateTierSelect();
        }

        function subscribeAdminRealtime() {
            if (adminChannel) {
                sb.removeChannel(adminChannel);
                adminChannel = null;
            }
            adminChannel = sb
                .channel('admin-realtime')
                .on('postgres_changes', { event: '*', schema: 'public', table: 'ticket_registrations' }, (payload) => {
                    const ev = payload.eventType;
                    if (ev === 'INSERT' && payload.new) {
                        const exists = registrations.some(r => r.id === payload.new.id);
                        if (!exists) registrations.unshift(payload.new);
                        flashedIds.add(payload.new.id);
                    } else if (ev === 'UPDATE' && payload.new) {
                        const idx = registrations.findIndex(r => r.id === payload.new.id);
                        if (idx >= 0) registrations[idx] = payload.new;
                        else registrations.unshift(payload.new);
                        flashedIds.add(payload.new.id);
                    } else if (ev === 'DELETE' && payload.old) {
                        registrations = registrations.filter(r => r.id !== payload.old.id);
                    }
                    renderRegistrations();
                })
                .on('postgres_changes', { event: '*', schema: 'public', table: 'ticket_tiers' }, (payload) => {
                    const ev = payload.eventType;
                    if ((ev === 'INSERT' || ev === 'UPDATE') && payload.new) {
                        const idx = tiers.findIndex(t => t.tier_key === payload.new.tier_key);
                        if (idx >= 0) tiers[idx] = payload.new;
                        else tiers.push(payload.new);
                        tiers.sort((a, b) => Number(b.base_price) - Number(a.base_price));
                        flashedIds.add('tier-' + payload.new.tier_key);
                    } else if (ev === 'DELETE' && payload.old) {
                        tiers = tiers.filter(t => t.tier_key !== payload.old.tier_key);
                    }
                    renderTiers();
                    populateTierSelect();
                })
                .subscribe((status) => setAdminRtStatus(status));
        }

        function renderRegistrations() {
            const q = (document.getElementById('regSearch')?.value || '').trim().toLowerCase();
            const filtered = registrations.filter(r => {
                if (!q) return true;
                return [r.booking_reference, r.name, r.email, r.ticket_tier, r.once_id]
                    .some(v => String(v || '').toLowerCase().includes(q));
            });

            document.getElementById('regCount').textContent = registrations.length;
            const tbody = document.getElementById('registrationsBody');

            if (filtered.length === 0) {
                tbody.innerHTML = '<tr><td colspan="10" class="muted">No matching registrations.</td></tr>';
                return;
            }

            tbody.innerHTML = filtered.map(r => {
                const flashCls = flashedIds.has(r.id) ? 'row-flash' : '';
                return `<tr class="${flashCls}" data-reg-id="${r.id}">
                    <td class="mono">${escapeHtml(r.booking_reference)}</td>
                    <td>${escapeHtml(r.name)}</td>
                    <td>${escapeHtml(r.email)}</td>
                    <td>${escapeHtml(r.phone)}</td>
                    <td class="mono">${escapeHtml(r.once_id)}</td>
                    <td>${escapeHtml(String(r.ticket_tier || '').toUpperCase())}</td>
                    <td>${escapeHtml(r.quantity)}</td>
                    <td>${escapeHtml(r.seats)}</td>
                    <td>${escapeHtml(r.payment_method)}</td>
                    <td>
                        <div class="actions-cell">
                            <button type="button" onclick="openRegModal(${r.id})">Edit</button>
                            <button type="button" class="btn-danger" onclick="deleteRegistration(${r.id})">Delete</button>
                        </div>
                    </td>
                </tr>`;
            }).join('');

            if (flashedIds.size > 0) {
                setTimeout(() => {
                    document.querySelectorAll('#registrationsBody tr.row-flash').forEach(tr => tr.classList.remove('row-flash'));
                    registrations.forEach(r => flashedIds.delete(r.id));
                }, 900);
            }
        }

        function renderTiers() {
            const tbody = document.getElementById('tiersBody');
            if (tiers.length === 0) {
                tbody.innerHTML = '<tr><td colspan="6" class="muted">No tiers configured.</td></tr>';
                return;
            }
            tbody.innerHTML = tiers.map(t => {
                const key = escapeHtml(t.tier_key);
                const flashCls = flashedIds.has('tier-' + t.tier_key) ? 'row-flash' : '';
                return `<tr class="${flashCls}" data-tier-key="${key}">
                    <td class="mono">${key}</td>
                    <td><input type="text" class="cell-input" id="tier-name-${key}" value="${escapeHtml(t.name)}"></td>
                    <td><input type="number" class="cell-num" id="tier-price-${key}" min="0" value="${Number(t.base_price)}"></td>
                    <td><input type="number" class="cell-num" id="tier-quota-${key}" min="0" value="${Number(t.total_quota)}"></td>
                    <td><input type="number" class="cell-num" id="tier-rem-${key}" min="0" value="${Number(t.remaining_seats)}"></td>
                    <td>
                        <div class="actions-cell">
                            <button type="button" class="btn-primary" onclick="saveTier('${key}')">Save</button>
                            <button type="button" class="btn-danger" onclick="deleteTier('${key}')">Delete</button>
                        </div>
                    </td>
                </tr>`;
            }).join('');

            setTimeout(() => {
                document.querySelectorAll('#tiersBody tr.row-flash').forEach(tr => tr.classList.remove('row-flash'));
                tiers.forEach(t => flashedIds.delete('tier-' + t.tier_key));
            }, 900);
        }

        function populateTierSelect() {
            const select = document.getElementById('regTier');
            if (!select) return;
            const currentVal = select.value;
            select.innerHTML = tiers.map(t =>
                `<option value="${escapeHtml(t.tier_key)}">${escapeHtml(t.tier_key.toUpperCase())} - ${escapeHtml(t.name)} (${t.remaining_seats} left)</option>`
            ).join('');
            if (currentVal && tiers.some(t => t.tier_key === currentVal)) {
                select.value = currentVal;
            }
        }

        function openRegModal(id = null) {
            populateTierSelect();
            document.getElementById('regModalErr').className = 'alert err hidden';
            const existing = id ? registrations.find(r => r.id === id) : null;

            document.getElementById('regModalTitle').textContent = existing
                ? `Edit ${existing.booking_reference}`
                : 'Add Registration';
            document.getElementById('regId').value = existing ? existing.id : '';
            document.getElementById('regName').value = existing ? existing.name : '';
            document.getElementById('regOnceId').value = existing ? existing.once_id : 'ONCE-' + Math.floor(100000 + Math.random() * 900000);
            document.getElementById('regEmail').value = existing ? existing.email : '';
            document.getElementById('regPhone').value = existing ? existing.phone : '+62 812 ';
            if (existing) {
                document.getElementById('regTier').value = existing.ticket_tier;
            } else if (tiers[0]) {
                document.getElementById('regTier').value = tiers[0].tier_key;
            }
            document.getElementById('regQty').value = existing ? existing.quantity : 1;
            document.getElementById('regSeats').value = existing ? existing.seats : '';
            document.getElementById('regPayment').value = existing ? existing.payment_method : 'Credit Card';

            document.getElementById('regModal').classList.remove('hidden');
        }

        function closeRegModal() {
            document.getElementById('regModal').classList.add('hidden');
        }

        async function saveRegistration(e) {
            e.preventDefault();
            const errEl = document.getElementById('regModalErr');
            const saveBtn = document.getElementById('regSaveBtn');
            errEl.className = 'alert err hidden';
            saveBtn.disabled = true;

            try {
                const idVal = document.getElementById('regId').value;
                const tierKey = document.getElementById('regTier').value;
                const tierObj = tiers.find(t => t.tier_key === tierKey);
                const qty = parseInt(document.getElementById('regQty').value, 10) || 1;
                const basePrice = Number(tierObj?.base_price || 0);
                const subtotal = basePrice * qty;
                const totalPrice = subtotal + Math.round(subtotal * 0.03) + Math.round(subtotal * 0.10);
                const placement = TIER_PLACEMENT[tierKey] || { gate: 'GATE MAIN', section: 'GENERAL' };

                let seats = document.getElementById('regSeats').value.trim();
                if (!seats) {
                    const row = ['A', 'B', 'C', 'D', 'E'][Math.floor(Math.random() * 5)];
                    const start = Math.floor(1 + Math.random() * 30);
                    seats = qty > 1 ? `ROW ${row}: ${start} - ${start + qty - 1}` : `ROW ${row}: ${start}`;
                }

                const payload = {
                    name: document.getElementById('regName').value.trim(),
                    email: document.getElementById('regEmail').value.trim(),
                    phone: document.getElementById('regPhone').value.trim(),
                    once_id: document.getElementById('regOnceId').value.trim(),
                    ticket_tier: tierKey,
                    tier_label: tierObj ? tierObj.name : tierKey.toUpperCase(),
                    quantity: qty,
                    total_price: totalPrice,
                    currency: 'IDR',
                    gate: placement.gate,
                    section: placement.section,
                    seats: seats,
                    payment_method: document.getElementById('regPayment').value,
                };

                let res;
                if (idVal) {
                    res = await sb.from('ticket_registrations').update(payload).eq('id', Number(idVal)).select().single();
                } else {
                    payload.user_id = adminUser.id;
                    payload.booking_reference = 'TWICE-JIS-2026-' + Math.floor(1000 + Math.random() * 9000);
                    res = await sb.from('ticket_registrations').insert(payload).select().single();
                }

                if (res.error) {
                    errEl.textContent = res.error.message;
                    errEl.className = 'alert err';
                    return;
                }

                closeRegModal();
                await fetchAllData();
                showToast(idVal ? 'Registration updated.' : 'Registration created.');
            } finally {
                saveBtn.disabled = false;
            }
        }

        async function deleteRegistration(id) {
            const target = registrations.find(r => r.id === id);
            if (!confirm(`Delete registration ${target?.booking_reference || id}?`)) return;
            const { error } = await sb.from('ticket_registrations').delete().eq('id', id);
            if (error) {
                showToast('Delete failed: ' + error.message, true);
                return;
            }
            await fetchAllData();
            showToast('Registration deleted and seats restored.');
        }

        async function saveTier(tierKey) {
            const name = document.getElementById(`tier-name-${tierKey}`).value.trim();
            const base_price = Number(document.getElementById(`tier-price-${tierKey}`).value);
            const total_quota = Number(document.getElementById(`tier-quota-${tierKey}`).value);
            const remaining_seats = Number(document.getElementById(`tier-rem-${tierKey}`).value);

            const { error } = await sb
                .from('ticket_tiers')
                .update({ name, base_price, total_quota, remaining_seats, updated_at: new Date().toISOString() })
                .eq('tier_key', tierKey);

            if (error) {
                showToast('Failed to update tier: ' + error.message, true);
                return;
            }
            showToast(`Saved ${tierKey.toUpperCase()}.`);
        }

        async function createTier(e) {
            e.preventDefault();
            const tier_key = document.getElementById('newTierKey').value.trim().toLowerCase();
            const name = document.getElementById('newTierName').value.trim();
            const base_price = Number(document.getElementById('newTierPrice').value);
            const total_quota = Number(document.getElementById('newTierQuota').value);
            const remaining_seats = Number(document.getElementById('newTierRemaining').value);

            const { error } = await sb
                .from('ticket_tiers')
                .insert({ tier_key, name, base_price, total_quota, remaining_seats });

            if (error) {
                showToast('Failed to create tier: ' + error.message, true);
                return;
            }
            document.getElementById('addTierForm').reset();
            await fetchAllData();
            showToast(`Created tier ${tier_key.toUpperCase()}.`);
        }

        async function deleteTier(tierKey) {
            if (!confirm(`Delete tier "${tierKey}"?`)) return;
            const { error } = await sb.from('ticket_tiers').delete().eq('tier_key', tierKey);
            if (error) {
                showToast('Cannot delete tier: ' + error.message, true);
                return;
            }
            await fetchAllData();
            showToast(`Deleted tier ${tierKey.toUpperCase()}.`);
        }

        function syncAdminSession(user) {
            adminUser = user || null;
            const authBox = document.getElementById('adminAuthBox');
            const appBox = document.getElementById('adminApp');

            if (adminUser) {
                authBox.classList.add('hidden');
                appBox.classList.remove('hidden');
                document.getElementById('adminUserEmail').textContent = adminUser.email || '';
                fetchAllData();
                subscribeAdminRealtime();
            } else {
                authBox.classList.remove('hidden');
                appBox.classList.add('hidden');
                if (adminChannel) {
                    sb.removeChannel(adminChannel);
                    adminChannel = null;
                }
            }
        }

        document.addEventListener('DOMContentLoaded', async () => {
            const { data: { session } } = await sb.auth.getSession();
            syncAdminSession(session?.user || null);

            sb.auth.onAuthStateChange((event, nextSession) => {
                if (nextSession?.user && (window.location.hash.includes('access_token') || window.location.search.includes('code='))) {
                    window.history.replaceState({}, document.title, window.location.pathname);
                }
                syncAdminSession(nextSession?.user || null);
            });
        });
    </script>
</body>
</html>
