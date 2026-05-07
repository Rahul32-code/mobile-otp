<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Stadium Booking</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            background: linear-gradient(135deg, #0f0c29, #302b63, #24243e);
            min-height: 100vh;
            font-family: 'Segoe UI', sans-serif;
            color: white;
            padding: 20px;
        }
        .container { max-width: 1300px; margin: 0 auto; }
        
        /* Header */
        .header {
            background: rgba(255,255,255,0.05);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 18px;
            padding: 18px 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            flex-wrap: wrap;
            gap: 15px;
        }
        .header h2 {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 1.4rem;
        }
        .btn-logout {
            background: rgba(220,53,69,0.2);
            border: 1px solid #dc3545;
            color: white;
            padding: 10px 22px;
            border-radius: 10px;
            cursor: pointer;
            font-weight: 600;
            transition: 0.3s;
        }
        .btn-logout:hover { background: #dc3545; }
        
        /* Stats */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 16px;
            margin-bottom: 25px;
        }
        .stat-card {
            background: rgba(255,255,255,0.05);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 16px;
            padding: 22px;
            text-align: center;
            transition: 0.3s;
        }
        .stat-card:hover { transform: translateY(-3px); }
        .stat-card i { font-size: 2.2rem; margin-bottom: 10px; }
        .stat-card .value { font-size: 2rem; font-weight: 800; }
        .stat-card .label { color: #aaa; font-size: 0.85rem; }
        
        /* Table Container */
        .table-container {
            background: rgba(255,255,255,0.04);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 18px;
            padding: 25px;
            overflow-x: auto;
        }
        .table-container h3 {
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        /* Search & Filter */
        .controls {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }
        .controls input, .controls select {
            background: rgba(255,255,255,0.06);
            border: 1px solid rgba(255,255,255,0.15);
            color: white;
            padding: 10px 16px;
            border-radius: 10px;
            font-size: 0.9rem;
        }
        .controls input:focus, .controls select:focus {
            outline: none;
            border-color: #ffd700;
        }
        .controls select option {
            background: #1a1a2e;
        }
        
        /* Table */
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.88rem;
        }
        table th {
            background: rgba(255,215,0,0.08);
            padding: 14px 12px;
            text-align: left;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 1px;
            border-bottom: 2px solid rgba(255,215,0,0.25);
        }
        table td {
            padding: 12px;
            border-bottom: 1px solid rgba(255,255,255,0.05);
        }
        table tbody tr:hover {
            background: rgba(255,255,255,0.02);
        }
        .badge {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
        }
        .badge-confirmed { background: #198754; }
        .badge-cancelled { background: #dc3545; }
        .btn-sm {
            padding: 6px 12px;
            border-radius: 7px;
            border: none;
            cursor: pointer;
            font-size: 0.75rem;
            font-weight: 600;
            margin: 2px;
            transition: 0.3s;
        }
        .btn-view { background: #0d6efd; color: white; }
        .btn-delete { background: #dc3545; color: white; }
        .btn-cancel { background: #6c757d; color: white; }
        .btn-sm:hover { opacity: 0.8; }
        .empty-state {
            text-align: center;
            padding: 50px;
            color: #aaa;
        }
        .empty-state i { font-size: 4rem; margin-bottom: 15px; }
        .loading-spinner {
            text-align: center;
            padding: 40px;
        }
    </style>
</head>
<body>

<div class="container">
    
    <!-- Header -->
    <div class="header">
        <h2><i class="bi bi-speedometer2 text-warning"></i> Admin Dashboard</h2>
        <div style="display:flex; align-items:center; gap:15px;">
            <span>👋 Welcome, <strong id="adminName">Admin</strong></span>
            <button class="btn-logout" onclick="logout()">
                <i class="bi bi-box-arrow-right me-1"></i> Logout
            </button>
        </div>
    </div>

    <!-- Stats -->
    <div class="stats-grid">
        <div class="stat-card">
            <i class="bi bi-ticket-perforated text-info"></i>
            <div class="value" id="totalBookings">0</div>
            <div class="label">Total Bookings</div>
        </div>
        <div class="stat-card">
            <i class="bi bi-check-circle text-success"></i>
            <div class="value" id="confirmedBookings">0</div>
            <div class="label">Confirmed</div>
        </div>
        <div class="stat-card">
            <i class="bi bi-currency-rupee text-warning"></i>
            <div class="value" id="totalRevenue">₹0</div>
            <div class="label">Total Revenue</div>
        </div>
        <div class="stat-card">
            <i class="bi bi-people text-primary"></i>
            <div class="value" id="uniqueCustomers">0</div>
            <div class="label">Customers</div>
        </div>
    </div>

    <!-- Bookings Table -->
    <div class="table-container">
        <h3><i class="bi bi-list-ul text-info"></i> Booking Records</h3>
        
        <div class="controls">
            <input type="text" id="searchInput" placeholder="🔍 Search by name, email or seat..." oninput="loadBookings()">
            <select id="statusFilter" onchange="loadBookings()">
                <option value="all">All Status</option>
                <option value="confirmed">Confirmed</option>
                <option value="cancelled">Cancelled</option>
            </select>
            <button class="btn-sm btn-view" onclick="loadBookings()" style="padding:10px 18px;">
                <i class="bi bi-arrow-clockwise me-1"></i> Refresh
            </button>
        </div>

        <div id="tableContent">
            <div class="loading-spinner">
                <div class="spinner-border text-warning" role="status"></div>
                <p class="mt-2">Loading bookings...</p>
            </div>
        </div>
    </div>
</div>

<script>
    const API_BASE = 'http://localhost/stadium-booking/api';
    
    // Check authentication
    document.addEventListener('DOMContentLoaded', function() {
        const token = localStorage.getItem('adminToken');
        if (!token) {
            window.location.href = 'index.html';
            return;
        }
        
        // Set admin name
        const user = JSON.parse(localStorage.getItem('adminUser') || '{}');
        document.getElementById('adminName').textContent = user.full_name || user.username || 'Admin';
        
        // Load data
        loadStats();
        loadBookings();
    });
    
    // Load Stats
    async function loadStats() {
        try {
            const response = await axios.get(`${API_BASE}/stats.php`);
            const stats = response.data.stats;
            
            document.getElementById('totalBookings').textContent = stats.total_bookings;
            document.getElementById('confirmedBookings').textContent = stats.confirmed;
            document.getElementById('totalRevenue').textContent = '₹' + Number(stats.revenue).toLocaleString('en-IN');
            document.getElementById('uniqueCustomers').textContent = stats.unique_customers;
        } catch (error) {
            console.error('Stats error:', error);
        }
    }
    
    // Load Bookings
    async function loadBookings() {
        const tableContent = document.getElementById('tableContent');
        tableContent.innerHTML = '<div class="loading-spinner"><div class="spinner-border text-warning"></div><p>Loading...</p></div>';
        
        try {
            const search = document.getElementById('searchInput').value;
            const status = document.getElementById('statusFilter').value;
            
            const params = {};
            if (search) params.search = search;
            if (status !== 'all') params.status = status;
            
            const response = await axios.get(`${API_BASE}/bookings.php`, { params });
            const bookings = response.data.data;
            
            if (bookings.length === 0) {
                tableContent.innerHTML = `
                    <div class="empty-state">
                        <i class="bi bi-inbox"></i>
                        <h5>No bookings found</h5>
                        <p>${search ? 'Try different search terms' : 'Bookings will appear here'}</p>
                    </div>`;
                return;
            }
            
            tableContent.innerHTML = `
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Customer</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Seats</th>
                            <th>Tickets</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        ${bookings.map(b => `
                            <tr>
                                <td><strong>#${b.id}</strong></td>
                                <td>${escapeHtml(b.customer_name)}</td>
                                <td>${escapeHtml(b.email)}</td>
                                <td>${escapeHtml(b.phone)}</td>
                                <td>${escapeHtml(b.seats)}</td>
                                <td><strong>${b.ticket_count}</strong></td>
                                <td><strong>₹${Number(b.amount).toLocaleString('en-IN')}</strong></td>
                                <td><span class="badge badge-${b.status}">${b.status}</span></td>
                                <td>${new Date(b.created_at).toLocaleDateString('en-IN')}</td>
                                <td>
                                    <button class="btn-sm btn-view" onclick="viewBooking(${b.id})" title="View">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                    <button class="btn-sm btn-delete" onclick="deleteBooking(${b.id})" title="Delete">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                    ${b.status === 'confirmed' ? `
                                    <button class="btn-sm btn-cancel" onclick="cancelBooking(${b.id})" title="Cancel">
                                        <i class="bi bi-x-circle"></i>
                                    </button>` : ''}
                                </td>
                            </tr>
                        `).join('')}
                    </tbody>
                </table>`;
                
        } catch (error) {
            console.error('Load error:', error);
            tableContent.innerHTML = `
                <div class="empty-state">
                    <i class="bi bi-exclamation-triangle text-danger"></i>
                    <h5>Failed to load bookings</h5>
                    <p>Check if PHP server is running</p>
                    <button class="btn-sm btn-view mt-2" onclick="loadBookings()">Retry</button>
                </div>`;
        }
    }
    
    // View Booking Details
    async function viewBooking(id) {
        try {
            const response = await axios.get(`${API_BASE}/bookings.php`, { params: { id } });
            const b = response.data.data;
            
            const details = `
                Booking Details
                ────────────────
                ID: #${b.id}
                Customer: ${b.customer_name}
                Email: ${b.email}
                Phone: ${b.phone}
                Seats: ${b.seats}
                Tickets: ${b.ticket_count}
                Amount: ₹${Number(b.amount).toLocaleString('en-IN')}
                Status: ${b.status.toUpperCase()}
                Date: ${new Date(b.created_at).toLocaleString('en-IN')}
            `;
            
            alert(details);
        } catch (error) {
            alert('Failed to load booking details');
        }
    }
    
    // Delete Booking
    async function deleteBooking(id) {
        if (!confirm('Delete this booking permanently?')) return;
        
        try {
            await axios.delete(`${API_BASE}/bookings.php?id=${id}`);
            alert('Booking deleted!');
            loadBookings();
            loadStats();
        } catch (error) {
            alert('Failed to delete booking');
        }
    }
    
    // Cancel Booking
    async function cancelBooking(id) {
        if (!confirm('Cancel this booking?')) return;
        
        try {
            await axios.put(`${API_BASE}/bookings.php`, {
                id: id,
                status: 'cancelled'
            });
            alert('Booking cancelled!');
            loadBookings();
            loadStats();
        } catch (error) {
            alert('Failed to cancel booking');
        }
    }
    
    // Logout
    function logout() {
        localStorage.removeItem('adminToken');
        localStorage.removeItem('adminUser');
        window.location.href = 'index.html';
    }
    
    // Escape HTML
    function escapeHtml(text) {
        return String(text || '').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;');
    }
</script>

</body>
</html>