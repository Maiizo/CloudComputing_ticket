<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Ticket Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/@supabase/supabase-js@2"></script>
</head>
<body class="bg-gray-100 min-h-screen p-6">

  <!-- Auth Section (shown when logged out) -->
  <div id="authSection" class="max-w-md mx-auto mt-12 bg-white shadow-md rounded-xl p-6 hidden">
    <h1 id="authTitle" class="text-2xl font-bold mb-6 text-center">Login</h1>

    <form id="authForm" class="space-y-4">
      <div id="nameWrap" class="hidden">
        <input id="authName" type="text" placeholder="Name" class="w-full border p-3 rounded focus:outline-none focus:border-blue-600">
      </div>
      <div>
        <input id="authEmail" type="email" placeholder="Email" class="w-full border p-3 rounded focus:outline-none focus:border-blue-600" required>
      </div>
      <div>
        <input id="authPassword" type="password" placeholder="Password" class="w-full border p-3 rounded focus:outline-none focus:border-blue-600" required>
      </div>
      <button type="submit" id="authSubmitBtn" class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700 font-semibold">
        Login
      </button>
    </form>

    <button type="button" onclick="loginWithGoogle()" class="mt-3 w-full border border-gray-300 bg-white text-gray-800 py-2 rounded hover:bg-gray-50 font-semibold">
      Sign in with Google
    </button>

    <hr class="my-4">

    <p class="text-center text-gray-600 text-sm">
      <span id="authSwitchText">Don't have an account?</span>
      <button type="button" onclick="toggleAuthMode()" id="authSwitchBtn" class="text-blue-600 hover:text-blue-700 font-semibold ml-1">Register here</button>
    </p>
    <p class="text-center mt-2 text-sm">
      <a href="/" class="text-gray-500 hover:underline">Back to Home</a>
    </p>
  </div>

  <!-- Main CRUD Section (shown when logged in) -->
  <div id="appSection" class="max-w-5xl mx-auto bg-white shadow-md rounded-xl p-6 hidden">
    <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
      <div class="flex items-center space-x-3">
        <h1 class="text-2xl font-bold">Ticket Admin</h1>
        <a href="/" class="text-sm text-blue-600 hover:underline">Home</a>
      </div>
      <div class="flex items-center space-x-3">
        <span id="user" class="text-sm text-gray-700"></span>
        <button onclick="logout()" class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600 text-sm">Logout</button>
      </div>
    </div>

    <!-- Form (Add / Update) -->
    <form id="ticketForm" class="mb-6">
      <input type="hidden" id="ticketId">
      <div class="grid grid-cols-1 md:grid-cols-5 gap-3">
        <input id="name" type="text" placeholder="Name" class="border p-2 rounded" required>
        <input id="email" type="email" placeholder="Email" class="border p-2 rounded" required>
        <input id="once_id" type="text" placeholder="ONCE ID" class="border p-2 rounded" required>
        <select id="ticket_tier" class="border p-2 rounded" required>
          <option value="vip">VIP Soundcheck</option>
          <option value="cat1">CAT 1</option>
          <option value="cat2">CAT 2</option>
          <option value="cat3">CAT 3</option>
          <option value="cat4">CAT 4</option>
        </select>
        <input id="quantity" type="number" min="1" max="4" value="1" placeholder="Qty" class="border p-2 rounded" required>
      </div>
      <div class="mt-3 flex gap-2">
        <button id="submitBtn" type="submit" class="flex-1 bg-blue-600 text-white py-2 rounded hover:bg-blue-700">
          Add Ticket
        </button>
        <button id="cancelBtn" type="button" onclick="resetForm()" class="hidden px-4 bg-gray-200 text-gray-800 py-2 rounded hover:bg-gray-300">
          Cancel
        </button>
      </div>
    </form>

    <hr class="mb-4">

    <!-- Table -->
    <div class="overflow-x-auto">
      <table class="w-full border-collapse text-sm">
        <thead>
          <tr class="bg-gray-200">
            <th class="p-2 border text-left">Ref</th>
            <th class="p-2 border text-left">Name</th>
            <th class="p-2 border text-left">Email</th>
            <th class="p-2 border text-left">Tier</th>
            <th class="p-2 border text-center">Qty</th>
            <th class="p-2 border text-right">Total</th>
            <th class="p-2 border text-center">Action</th>
          </tr>
        </thead>
        <tbody id="ticketTable"></tbody>
      </table>
    </div>
  </div>

  <script>
    const SUPABASE_URL = @json(config('services.supabase.url'));
    const SUPABASE_ANON_KEY = @json(config('services.supabase.anon_key'));

    const sb = window.supabase.createClient(SUPABASE_URL, SUPABASE_ANON_KEY, {
      realtime: {
        params: {
          eventsPerSecond: 10
        }
      }
    });

    const TIERS = {
      vip:  { label: 'VIP Soundcheck Package', price: 4200000, gate: 'GATE VIP-1', section: 'PIT A (Front Stage)' },
      cat1: { label: 'CAT 1 - Ground Floor Ready Zone', price: 2850000, gate: 'GATE 2 (Floor South)', section: 'SECTOR 102 (Center Floor)' },
      cat2: { label: 'CAT 2 - Lower Tier (Feel Special)', price: 2250000, gate: 'GATE 4 (Lower West)', section: 'SECTOR 208 (Lower Elevated)' },
      cat3: { label: 'CAT 3 - Upper Tier (The Feels)', price: 1550000, gate: 'GATE 6 (Upper East)', section: 'SECTOR 314 (Upper Bowl)' },
      cat4: { label: 'CAT 4 - General Bleachers', price: 950000, gate: 'GATE 8 (General North)', section: 'SECTOR 420 (Skyline Bleachers)' }
    };

    const tableBody = document.getElementById('ticketTable');
    const form = document.getElementById('ticketForm');
    const submitBtn = document.getElementById('submitBtn');
    const cancelBtn = document.getElementById('cancelBtn');
    const idInput = document.getElementById('ticketId');

    let currentUser = null;
    let isRegisterMode = false;
    let ticketsCache = [];
    let realtimeChannel = null;

    function toggleAuthMode() {
      isRegisterMode = !isRegisterMode;
      document.getElementById('authTitle').textContent = isRegisterMode ? 'Register' : 'Login';
      document.getElementById('authSubmitBtn').textContent = isRegisterMode ? 'Register' : 'Login';
      document.getElementById('authSwitchText').textContent = isRegisterMode ? 'Already have an account?' : "Don't have an account?";
      document.getElementById('authSwitchBtn').textContent = isRegisterMode ? 'Login here' : 'Register here';
      document.getElementById('nameWrap').classList.toggle('hidden', !isRegisterMode);
    }

    document.getElementById('authForm').addEventListener('submit', async (e) => {
      e.preventDefault();
      const email = document.getElementById('authEmail').value.trim();
      const password = document.getElementById('authPassword').value;
      const name = document.getElementById('authName').value.trim();

      if (isRegisterMode) {
        const { error } = await sb.auth.signUp({
          email,
          password,
          options: { data: { display_name: name || email.split('@')[0] } }
        });
        if (error) return alert(error.message);
        alert('Registration success!');
      } else {
        const { error } = await sb.auth.signInWithPassword({ email, password });
        if (error) return alert(error.message);
      }
    });

    async function loginWithGoogle() {
      const { error } = await sb.auth.signInWithOAuth({
        provider: 'google',
        options: { redirectTo: window.location.origin + '/admin' }
      });
      if (error) alert(error.message);
    }

    async function logout() {
      await sb.auth.signOut();
    }

    function showUserState(user) {
      currentUser = user;
      const authEl = document.getElementById('authSection');
      const appEl = document.getElementById('appSection');

      if (!user) {
        authEl.classList.remove('hidden');
        appEl.classList.add('hidden');
        if (realtimeChannel) {
          sb.removeChannel(realtimeChannel);
          realtimeChannel = null;
        }
        return;
      }

      authEl.classList.add('hidden');
      appEl.classList.remove('hidden');
      document.getElementById('user').innerText = 'Logged in as: ' + user.email;
      fetchTickets();
      subscribeRealtime();
    }

    // READ ALL
    async function fetchTickets() {
      const { data, error } = await sb
        .from('ticket_registrations')
        .select('*')
        .order('created_at', { ascending: false });

      if (error) {
        console.error('Error fetching tickets:', error);
        return;
      }
      ticketsCache = data || [];
      renderTable(ticketsCache);
    }

    function escapeHtml(str) {
      return String(str ?? '').replace(/[&<>"']/g, m => ({
        '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
      }[m]));
    }

    function renderTable(tickets) {
      tableBody.innerHTML = '';
      if (!tickets.length) {
        tableBody.innerHTML = '<tr><td colspan="7" class="border p-4 text-center text-gray-500">No ticket registrations yet.</td></tr>';
        return;
      }
      tickets.forEach(t => {
        const row = document.createElement('tr');
        row.innerHTML = `
          <td class="border p-2 font-mono text-xs">${escapeHtml(t.booking_reference)}</td>
          <td class="border p-2">${escapeHtml(t.name)}</td>
          <td class="border p-2">${escapeHtml(t.email)}</td>
          <td class="border p-2">${escapeHtml(t.ticket_tier?.toUpperCase())}</td>
          <td class="border p-2 text-center">${Number(t.quantity)}</td>
          <td class="border p-2 text-right">Rp ${Number(t.total_price || 0).toLocaleString('id-ID')}</td>
          <td class="border p-2 text-center space-x-2 whitespace-nowrap">
            <button onclick="editTicket('${t.id}')" class="bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-600">Edit</button>
            <button onclick="deleteTicket('${t.id}')" class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600">Delete</button>
          </td>
        `;
        tableBody.appendChild(row);
      });
    }

    // CREATE / UPDATE
    form.addEventListener('submit', async (e) => {
      e.preventDefault();
      if (!currentUser) return;

      const id = idInput.value;
      const name = document.getElementById('name').value.trim();
      const email = document.getElementById('email').value.trim();
      const once_id = document.getElementById('once_id').value.trim();
      const ticket_tier = document.getElementById('ticket_tier').value;
      const quantity = parseInt(document.getElementById('quantity').value, 10) || 1;

      const tier = TIERS[ticket_tier] || TIERS.vip;
      const subtotal = tier.price * quantity;
      const total_price = subtotal + Math.round(subtotal * 0.03) + Math.round(subtotal * 0.10);

      if (id) {
        const { error } = await sb
          .from('ticket_registrations')
          .update({
            name,
            email,
            once_id,
            ticket_tier,
            tier_label: tier.label,
            quantity,
            total_price,
            gate: tier.gate,
            section: tier.section
          })
          .eq('id', id);

        if (error) return alert('Failed to update: ' + error.message);
        resetForm();
        fetchTickets();
      } else {
        const booking_reference = 'TWICE-JIS-2026-' + Math.floor(1000 + Math.random() * 9000);
        const seats = 'ROW A: ' + Math.floor(1 + Math.random() * 30);

        const { error } = await sb
          .from('ticket_registrations')
          .insert([{
            user_id: currentUser.id,
            booking_reference,
            name,
            email,
            phone: '-',
            once_id,
            ticket_tier,
            tier_label: tier.label,
            quantity,
            total_price,
            currency: 'IDR',
            gate: tier.gate,
            section: tier.section,
            seats
          }]);

        if (error) return alert('Failed to add: ' + error.message);
        resetForm();
        fetchTickets();
      }
    });

    function editTicket(id) {
      const t = ticketsCache.find(item => String(item.id) === String(id));
      if (!t) return;
      idInput.value = t.id;
      document.getElementById('name').value = t.name || '';
      document.getElementById('email').value = t.email || '';
      document.getElementById('once_id').value = t.once_id || '';
      document.getElementById('ticket_tier').value = t.ticket_tier || 'vip';
      document.getElementById('quantity').value = t.quantity || 1;
      submitBtn.textContent = 'Update Ticket';
      submitBtn.classList.remove('bg-blue-600', 'hover:bg-blue-700');
      submitBtn.classList.add('bg-yellow-500', 'hover:bg-yellow-600');
      cancelBtn.classList.remove('hidden');
    }

    function resetForm() {
      idInput.value = '';
      form.reset();
      document.getElementById('quantity').value = 1;
      submitBtn.textContent = 'Add Ticket';
      submitBtn.classList.remove('bg-yellow-500', 'hover:bg-yellow-600');
      submitBtn.classList.add('bg-blue-600', 'hover:bg-blue-700');
      cancelBtn.classList.add('hidden');
    }

    // DELETE
    async function deleteTicket(id) {
      if (!confirm('Delete this ticket?')) return;
      const { error } = await sb
        .from('ticket_registrations')
        .delete()
        .eq('id', id);

      if (error) return alert('Failed to delete: ' + error.message);
      fetchTickets();
    }

    // Supabase Realtime subscription
    function subscribeRealtime() {
      if (realtimeChannel) return;
      realtimeChannel = sb
        .channel('realtime-tickets')
        .on(
          'postgres_changes',
          { event: '*', schema: 'public', table: 'ticket_registrations' },
          () => {
            fetchTickets();
          }
        )
        .subscribe();
    }

    // Initialize Auth session
    sb.auth.getSession().then(({ data }) => {
      showUserState(data.session?.user || null);
    });

    sb.auth.onAuthStateChange((_event, session) => {
      showUserState(session?.user || null);
    });
  </script>
</body>
</html>
