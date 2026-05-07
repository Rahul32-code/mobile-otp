<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secure Payment Gateway</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <style>
        body {
            background: #f5f5f5;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', sans-serif;
            padding: 20px;
        }
        .payment-card {
            background: white;
            border-radius: 20px;
            padding: 35px;
            width: 100%;
            max-width: 480px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.1);
        }
        .payment-header {
            text-align: center;
            margin-bottom: 25px;
        }
        .payment-header .lock-icon {
            font-size: 3rem;
            color: #28a745;
        }
        .amount-display {
            background: #f8f9fa;
            border-radius: 14px;
            padding: 20px;
            text-align: center;
            margin-bottom: 25px;
            border: 2px dashed #dee2e6;
        }
        .amount-display .amount {
            font-size: 2.5rem;
            font-weight: 800;
            color: #212529;
        }
        .payment-methods {
            display: flex;
            gap: 10px;
            margin-bottom: 25px;
        }
        .method {
            flex: 1;
            text-align: center;
            padding: 15px 10px;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            cursor: pointer;
            transition: 0.3s;
        }
        .method:hover, .method.active {
            border-color: #0066ff;
            background: #f0f6ff;
        }
        .method i {
            font-size: 1.5rem;
            margin-bottom: 5px;
        }
        .upi-input {
            background: #fffbf0;
            border: 2px solid #ffd700;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
        }
        .upi-input label {
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
            display: block;
        }
        .upi-input input {
            width: 100%;
            padding: 14px;
            border: 1px solid #ddd;
            border-radius: 10px;
            font-size: 1.1rem;
            letter-spacing: 2px;
        }
        .upi-input .hint {
            font-size: 0.75rem;
            color: #888;
            margin-top: 5px;
        }
        .btn-confirm {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, #28a745, #20c997);
            color: white;
            border: none;
            border-radius: 14px;
            font-size: 1.2rem;
            font-weight: 700;
            cursor: pointer;
            transition: 0.3s;
        }
        .btn-confirm:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(40,167,69,0.3);
        }
        .security-badges {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 20px;
            font-size: 0.8rem;
            color: #888;
        }
        .timer {
            text-align: center;
            color: #dc3545;
            font-weight: 600;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>

<div class="payment-card">
    
    <!-- Header -->
    <div class="payment-header">
        <div class="lock-icon">🔒</div>
        <h4>Secure Payment Gateway</h4>
        <p style="color:#888;">Demo Version - No actual payment</p>
    </div>
    
    <!-- Timer -->
    <div class="timer" id="timer">⏱️ Session expires in: 04:59</div>
    
    <!-- Amount Display -->
    <div class="amount-display">
        <p style="color:#666; margin-bottom:5px;">Amount Payable</p>
        <div class="amount" id="displayAmount">₹15,000</div>
        <p style="color:#888; font-size:0.8rem;">Order ID: <strong id="displayOrderId">ORD123456</strong></p>
    </div>
    
    <!-- Payment Methods -->
    <div class="payment-methods">
        <div class="method active" onclick="selectMethod('upi')">
            <div>📱</div>
            <div><strong>UPI</strong></div>
        </div>
        <div class="method" onclick="selectMethod('card')">
            <div>💳</div>
            <div><strong>Card</strong></div>
        </div>
        <div class="method" onclick="selectMethod('netbanking')">
            <div>🏦</div>
            <div><strong>Net Banking</strong></div>
        </div>
    </div>
    
    <!-- UPI Input Section -->
    <div class="upi-input" id="upiSection">
        <label>📱 Enter UPI ID or Mobile Number</label>
        <input type="text" id="upiInput" placeholder="yourname@upi or 9876543210">
        <p class="hint">💡 You'll receive a UPI collect request on your app</p>
        <p class="hint">🔐 Your UPI PIN is never shared with us</p>
    </div>
    
    <!-- Card Input Section (Hidden by default) -->
    <div class="upi-input" id="cardSection" style="display:none;">
        <label>💳 Card Number</label>
        <input type="text" placeholder="1234 5678 9012 3456">
        <div style="display:flex; gap:10px; margin-top:10px;">
            <input type="text" placeholder="MM/YY" style="flex:1;">
            <input type="text" placeholder="CVV" style="flex:1;">
        </div>
        <p class="hint">🔐 Card details are not stored</p>
    </div>
    
    <!-- Net Banking Section -->
    <div class="upi-input" id="netbankingSection" style="display:none;">
        <label>🏦 Select Bank</label>
        <select style="width:100%; padding:14px; border-radius:10px; border:1px solid #ddd;">
            <option>State Bank of India</option>
            <option>HDFC Bank</option>
            <option>ICICI Bank</option>
            <option>Axis Bank</option>
            <option>Kotak Mahindra Bank</option>
        </select>
    </div>
    
    <!-- Pay Button -->
    <button class="btn-confirm" onclick="processPayment()">
        <i class="bi bi-shield-check me-2"></i>Pay ₹15,000 Securely
    </button>
    
    <!-- Security Badges -->
    <div class="security-badges">
        <span>🔒 SSL Encrypted</span>
        <span>✅ PCI DSS Compliant</span>
        <span>🛡️ 256-bit Security</span>
    </div>

</div>

<script>
    // Load booking data
    const bookingData = JSON.parse(localStorage.getItem('pendingBooking') || '{}');
    
    if (bookingData.amount) {
        document.getElementById('displayAmount').textContent = '₹' + bookingData.amount.toLocaleString('en-IN');
        document.getElementById('displayOrderId').textContent = bookingData.orderId || 'ORD123456';
    }
    
    // Timer
    let timeLeft = 299; // 5 minutes
    function updateTimer() {
        const min = Math.floor(timeLeft / 60);
        const sec = timeLeft % 60;
        document.getElementById('timer').textContent = `⏱️ Session expires in: ${min}:${sec.toString().padStart(2,'0')}`;
        
        if (timeLeft <= 0) {
            alert('Session expired! Redirecting...');
            window.location.href = 'index.html';
        }
        timeLeft--;
    }
    setInterval(updateTimer, 1000);
    
    // Method selection
    function selectMethod(method) {
        document.querySelectorAll('.method').forEach(m => m.classList.remove('active'));
        event.target.closest('.method').classList.add('active');
        
        document.getElementById('upiSection').style.display = 'none';
        document.getElementById('cardSection').style.display = 'none';
        document.getElementById('netbankingSection').style.display = 'none';
        
        if (method === 'upi') document.getElementById('upiSection').style.display = 'block';
        if (method === 'card') document.getElementById('cardSection').style.display = 'block';
        if (method === 'netbanking') document.getElementById('netbankingSection').style.display = 'block';
    }
    
    // Process payment (SIMULATION)
    function processPayment() {
        // Show processing animation
        const btn = event.target;
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Processing...';
        
        // Simulate payment processing (2 seconds)
        setTimeout(() => {
            // Generate fake transaction ID
            const txnId = 'TXN' + Date.now();
            bookingData.transactionId = txnId;
            bookingData.status = 'success';
            bookingData.paymentTime = new Date().toISOString();
            
            // Save completed booking
            localStorage.setItem('completedBooking', JSON.stringify(bookingData));
            localStorage.removeItem('pendingBooking');
            
            // Redirect to success page
            window.location.href = 'success.html';
        }, 2000);
    }
    
    // Show UPI by default
    selectMethod('upi');
</script>

</body>
</html>