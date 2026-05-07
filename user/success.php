<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Successful</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(135deg, #e8f5e9, #c8e6c9);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', sans-serif;
            padding: 20px;
        }
        .success-card {
            background: white;
            border-radius: 24px;
            padding: 40px;
            width: 100%;
            max-width: 500px;
            text-align: center;
            box-shadow: 0 20px 50px rgba(0,0,0,0.1);
        }
        .success-icon {
            font-size: 5rem;
            color: #28a745;
            animation: bounce 0.8s;
        }
        @keyframes bounce {
            0%,100% { transform: scale(1); }
            40% { transform: scale(1.3); }
            60% { transform: scale(0.9); }
        }
        .ticket-info {
            background: #f8f9fa;
            border-radius: 14px;
            padding: 20px;
            margin: 20px 0;
            text-align: left;
        }
        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #e0e0e0;
        }
        .btn-download {
            background: #28a745;
            color: white;
            padding: 14px 30px;
            border: none;
            border-radius: 12px;
            font-weight: 700;
            cursor: pointer;
            margin: 5px;
            transition: 0.3s;
        }
        .btn-download:hover {
            background: #218838;
            transform: translateY(-2px);
        }
        .btn-home {
            background: #0066ff;
            color: white;
            padding: 14px 30px;
            border: none;
            border-radius: 12px;
            font-weight: 700;
            cursor: pointer;
            margin: 5px;
            transition: 0.3s;
        }
        .btn-home:hover {
            background: #0052cc;
            transform: translateY(-2px);
        }
    </style>
</head>
<body>

<div class="success-card">
    <div class="success-icon">✅</div>
    <h2 style="color:#28a745;">Payment Successful!</h2>
    <p style="color:#666;">Your booking is confirmed</p>
    
    <div class="ticket-info" id="ticketDetails">
        <!-- Filled by JS -->
    </div>
    
    <div style="margin-top:20px;">
        <button class="btn-download" onclick="alert('📥 Ticket downloaded successfully! (Demo)')">
            <i class="bi bi-download me-2"></i>Download E-Ticket
        </button>
        <button class="btn-home" onclick="window.location.href='index.html'">
            <i class="bi bi-house me-2"></i>Book Another
        </button>
    </div>
    
    <p style="color:#888; font-size:0.8rem; margin-top:20px;">
        📧 Confirmation email sent • Demo Version
    </p>
</div>

<script>
    const booking = JSON.parse(localStorage.getItem('completedBooking') || '{}');
    
    const detailsHTML = `
        <div class="info-row"><span>🏟️ Event</span><strong>Grand Arena Stadium</strong></div>
        <div class="info-row"><span>📅 Date</span><strong>15 Jan 2026 • 7:00 PM</strong></div>
        <div class="info-row"><span>👤 Name</span><strong>${booking.name || 'N/A'}</strong></div>
        <div class="info-row"><span>📧 Email</span><strong>${booking.email || 'N/A'}</strong></div>
        <div class="info-row"><span>💺 Seats</span><strong>${booking.seats || 'N/A'}</strong></div>
        <div class="info-row"><span>🎫 Tickets</span><strong>${booking.tickets || '0'}</strong></div>
        <div class="info-row"><span>💰 Amount Paid</span><strong style="color:#28a745;">₹${(booking.amount || 0).toLocaleString('en-IN')}</strong></div>
        <div class="info-row"><span>🔢 Transaction ID</span><strong style="font-size:0.8rem;">${booking.transactionId || 'N/A'}</strong></div>
        <div class="info-row"><span>📋 Order ID</span><strong>${booking.orderId || 'N/A'}</strong></div>
    `;
    
    document.getElementById('ticketDetails').innerHTML = detailsHTML;
</script>

</body>
</html>