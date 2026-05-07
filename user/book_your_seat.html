<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stadium Seat Booking</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body {
            background: linear-gradient(135deg, #0f0c29, #302b63, #24243e);
            font-family: 'Segoe UI', system-ui, sans-serif;
            min-height: 100vh;
            padding: 15px;
            color: white;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        /* Stadium Header */
        .stadium-header {
            position: relative;
            border-radius: 20px;
            overflow: hidden;
            margin-bottom: 25px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.5);
        }

        .stadium-header img {
            width: 100%;
            height: 300px;
            object-fit: cover;
            filter: brightness(0.6);
        }

        .stadium-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            padding: 30px;
            background: linear-gradient(transparent, rgba(0,0,0,0.9));
        }

        .stadium-overlay h1 {
            font-size: 2.2rem;
            font-weight: 800;
        }

        .stadium-overlay .event-info {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
            margin-top: 8px;
        }

        .event-info span {
            background: rgba(255,255,255,0.15);
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.9rem;
        }

        /* Stats */
        .stats-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
            gap: 12px;
            margin-bottom: 25px;
        }

        .stat-card {
            background: rgba(255,255,255,0.08);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.15);
            border-radius: 15px;
            padding: 18px;
            text-align: center;
        }

        .stat-card .num {
            font-size: 1.8rem;
            font-weight: 700;
        }

        .stat-card .label {
            font-size: 0.8rem;
            color: #aaa;
        }

        /* Main Grid */
        .main-grid {
            display: grid;
            grid-template-columns: 1.2fr 1fr;
            gap: 25px;
        }

        @media (max-width: 968px) {
            .main-grid {
                grid-template-columns: 1fr;
            }
            .stadium-overlay h1 {
                font-size: 1.4rem;
            }
        }

        /* Seat Map Panel */
        .panel {
            background: rgba(255,255,255,0.06);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255,255,255,0.12);
            border-radius: 20px;
            padding: 25px;
        }

        .panel h3 {
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* Legend */
        .legend {
            display: flex;
            gap: 15px;
            margin-bottom: 15px;
            flex-wrap: wrap;
        }

        .legend-item {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 0.8rem;
        }

        .legend-dot {
            width: 18px;
            height: 18px;
            border-radius: 4px;
        }

        /* Seat Grid */
        .seat-section {
            margin-bottom: 10px;
        }

        .section-title {
            font-weight: 700;
            color: #ffd700;
            font-size: 0.8rem;
            margin: 8px 0 4px;
            letter-spacing: 1px;
        }

        .seat-row {
            display: flex;
            gap: 4px;
            align-items: center;
            flex-wrap: wrap;
        }

        .row-label {
            width: 22px;
            font-weight: 600;
            color: #aaa;
            font-size: 0.75rem;
        }

        .seat {
            width: 32px;
            height: 32px;
            border-radius: 5px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.65rem;
            font-weight: 700;
            cursor: pointer;
            transition: 0.2s;
            border: 2px solid transparent;
        }

        .seat.available { background: #198754; border-color: #28a745; }
        .seat.available:hover { background: #28a745; transform: scale(1.2); }
        .seat.vip { background: #6f42c1; border-color: #8b5cf6; }
        .seat.vip:hover { background: #8b5cf6; transform: scale(1.2); }
        .seat.booked { background: #dc3545; border-color: #ff4757; cursor: not-allowed; opacity: 0.45; }
        .seat.selected { background: #ffc107 !important; border-color: #ffb300 !important; color: #000 !important; transform: scale(1.1); animation: pulse 1s infinite; }

        @keyframes pulse {
            0%, 100% { box-shadow: 0 0 5px #ffc107; }
            50% { box-shadow: 0 0 20px #ffc107; }
        }

        .ground-line {
            width: 60%;
            height: 3px;
            background: linear-gradient(90deg, transparent, #ffd700, transparent);
            margin: 12px auto;
            border-radius: 50%;
        }

        /* Booking Form */
        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 600;
            font-size: 0.9rem;
        }

        .form-control, .form-select {
            width: 100%;
            padding: 11px 15px;
            background: rgba(255,255,255,0.08);
            border: 1px solid rgba(255,255,255,0.2);
            color: white;
            border-radius: 10px;
            font-size: 0.95rem;
            transition: 0.3s;
        }

        .form-control:focus, .form-select:focus {
            outline: none;
            border-color: #ffd700;
            background: rgba(255,255,255,0.12);
            box-shadow: 0 0 15px rgba(255,215,0,0.2);
        }

        .form-select option {
            background: #1a1a2e;
        }

        /* Selected Seats Display */
        .selected-box {
            background: rgba(255,215,0,0.1);
            border: 1px solid rgba(255,215,0,0.4);
            border-radius: 10px;
            padding: 12px;
            min-height: 45px;
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            align-items: center;
            margin-bottom: 15px;
        }

        .seat-tag {
            background: #ffc107;
            color: #000;
            padding: 4px 10px;
            border-radius: 15px;
            font-weight: 700;
            font-size: 0.8rem;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .seat-tag .remove {
            cursor: pointer;
            color: #dc3545;
            font-weight: bold;
        }

        /* Price Summary */
        .price-summary {
            background: rgba(255,255,255,0.05);
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 15px;
        }

        .price-row {
            display: flex;
            justify-content: space-between;
            padding: 5px 0;
            font-size: 0.9rem;
        }

        .price-row.total {
            border-top: 1px solid rgba(255,255,255,0.2);
            margin-top: 8px;
            padding-top: 10px;
            font-size: 1.2rem;
            font-weight: 700;
            color: #ffd700;
        }

        .btn-book {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #ffd700, #ffb300);
            color: #000;
            font-weight: 800;
            font-size: 1.1rem;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            transition: 0.3s;
            letter-spacing: 1px;
        }

        .btn-book:hover {
            background: linear-gradient(135deg, #ffec4d, #ffc107);
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(255,215,0,0.4);
        }

        .btn-book:disabled {
            background: #555;
            cursor: not-allowed;
            box-shadow: none;
            transform: none;
        }

        /* Confirmation */
        .confirmation {
            display: none;
            text-align: center;
            padding: 30px;
        }

        .confirmation .icon {
            font-size: 5rem;
            color: #28a745;
            animation: bounce 0.8s;
        }

        @keyframes bounce {
            0%, 100% { transform: scale(1); }
            40% { transform: scale(1.3); }
            60% { transform: scale(0.9); }
        }

        .confirmation h3 {
            margin: 15px 0;
            color: #ffd700;
        }

        .ticket-details {
            background: rgba(255,255,255,0.06);
            border-radius: 12px;
            padding: 20px;
            text-align: left;
            margin: 15px 0;
        }

        .ticket-details .row {
            display: flex;
            justify-content: space-between;
            padding: 6px 0;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .badge-availability {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }
    </style>
</head>
<body>

<div class="container">
    
    <!-- STADIUM HEADER -->
    <div class="stadium-header">
        <img src="https://images.unsplash.com/photo-1574629810360-7efbbe195018?w=1200&h=350&fit=crop" 
             alt="Stadium"
             onerror="this.src='https://images.pexels.com/photos/46798/the-ball-stadion-football-the-pitch-46798.jpeg?w=1200&h=350&fit=crop'">
        <div class="stadium-overlay">
            <h1>🏟️ Grand Arena Stadium</h1>
            <div class="event-info">
                <span><i class="bi bi-calendar-event"></i> 15 Jan 2026</span>
                <span><i class="bi bi-clock"></i> 7:00 PM</span>
                <span><i class="bi bi-geo-alt"></i> Mumbai, India</span>
            </div>
        </div>
    </div>

    <!-- STATS -->
    <div class="stats-row">
        <div class="stat-card">
            <div class="num text-info" id="totalSeats">120</div>
            <div class="label">Total Seats</div>
        </div>
        <div class="stat-card">
            <div class="num text-success" id="availableSeats">0</div>
            <div class="label">Available</div>
        </div>
        <div class="stat-card">
            <div class="num text-danger" id="bookedSeats">0</div>
            <div class="label">Booked</div>
        </div>
        <div class="stat-card">
            <div class="num text-warning" id="vipCount">0</div>
            <div class="label">VIP Seats</div>
        </div>
    </div>

    <!-- MAIN GRID -->
    <div class="main-grid">
        
        <!-- SEAT MAP -->
        <div class="panel" id="seatPanel">
            <h3><i class="bi bi-grid-3x3-gap-fill text-info"></i> Select Your Seats</h3>
            
            <div class="legend">
                <div class="legend-item"><div class="legend-dot" style="background:#198754;"></div> Available (₹2,000)</div>
                <div class="legend-item"><div class="legend-dot" style="background:#6f42c1;"></div> VIP (₹5,000)</div>
                <div class="legend-item"><div class="legend-dot" style="background:#ffc107;"></div> Selected</div>
                <div class="legend-item"><div class="legend-dot" style="background:#dc3545;"></div> Booked</div>
            </div>

            <div id="seatMapContainer">
                <!-- Dynamic seats -->
            </div>
            
            <div class="ground-line"></div>
            <div class="text-center" style="color:#ffd700; font-size:0.8rem; letter-spacing:2px;">⚽ GROUND ⚽</div>
        </div>

        <!-- BOOKING FORM -->
        <div class="panel" id="bookingPanel">
            <h3><i class="bi bi-ticket-perforated-fill text-warning"></i> Booking Details</h3>
            
            <form id="bookingForm">
                <!-- Selected Seats -->
                <div class="form-group">
                    <label>Selected Seats:</label>
                    <div class="selected-box" id="selectedSeatsBox">
                        <span style="color:#888;">No seats selected</span>
                    </div>
                </div>

                <!-- Number of Tickets (Auto) -->
                <div class="form-group">
                    <label>Number of Tickets</label>
                    <input type="text" class="form-control" id="ticketCountDisplay" value="0" readonly>
                </div>

                <!-- Price Summary -->
                <div class="price-summary" id="priceSummary">
                    <div class="price-row"><span>Regular Seats:</span><span id="regularCount">0 × ₹2,000</span></div>
                    <div class="price-row"><span>VIP Seats:</span><span id="vipTicketCount">0 × ₹5,000</span></div>
                    <div class="price-row total"><span>Total Amount:</span><span id="totalAmount">₹0</span></div>
                </div>

                <!-- User Details -->
                <div class="form-group">
                    <label><i class="bi bi-person"></i> Full Name *</label>
                    <input type="text" class="form-control" id="userName" placeholder="Enter your full name" required>
                </div>

                <div class="form-group">
                    <label><i class="bi bi-envelope"></i> Email *</label>
                    <input type="email" class="form-control" id="userEmail" placeholder="your@email.com" required>
                </div>

                <div class="form-group">
                    <label><i class="bi bi-phone"></i> Phone Number *</label>
                    <input type="tel" class="form-control" id="userPhone" placeholder="+91 9876543210" required>
                </div>

                <!-- Book Button -->
                <button type="submit" class="btn-book" id="bookButton" disabled>
                    <i class="bi bi-check-circle me-2"></i>Select Seats to Book
                </button>
            </form>

            <!-- CONFIRMATION SCREEN -->
            <div class="confirmation" id="confirmationScreen">
                <div class="icon">✅</div>
                <h3>🎉 Booking Confirmed!</h3>
                <div class="ticket-details" id="ticketDetails"></div>
                <button class="btn-book mt-3" onclick="resetBooking()">
                    <i class="bi bi-plus-circle me-2"></i>Book More Tickets
                </button>
            </div>
        </div>

    </div>
</div>

<script>
    (function() {
        // ========== SEAT CONFIGURATION ==========
        const rows = ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H'];
        const seatsPerRow = 15;
        const vipRows = ['A', 'B'];
        const VIP_PRICE = 5000;
        const REGULAR_PRICE = 2000;
        
        // Pre-booked seats
        const bookedSeats = new Set([
            'A5', 'A8', 'A12', 'B3', 'B7', 'B11', 'B14',
            'C4', 'C9', 'C13', 'D2', 'D6', 'D10', 'D15',
            'E1', 'E8', 'E12', 'F5', 'F9', 'F14',
            'G3', 'G7', 'G11', 'H4', 'H8', 'H13'
        ]);
        
        let selectedSeats = [];
        
        // ========== RENDER SEATS ==========
        function renderSeats() {
            const container = document.getElementById('seatMapContainer');
            let html = '';
            
            rows.forEach(row => {
                const isVIP = vipRows.includes(row);
                html += `<div class="seat-section">`;
                html += `<div class="section-title">${isVIP ? '⭐ VIP SECTION' : '• REGULAR'} - Row ${row}</div>`;
                html += `<div class="seat-row"><span class="row-label">${row}</span>`;
                
                for (let i = 1; i <= seatsPerRow; i++) {
                    const seatId = row + i;
                    const isBooked = bookedSeats.has(seatId);
                    const isSelected = selectedSeats.includes(seatId);
                    
                    let cls = 'seat ';
                    if (isBooked) cls += 'booked';
                    else if (isSelected) cls += 'selected';
                    else if (isVIP) cls += 'vip';
                    else cls += 'available';
                    
                    const title = isBooked ? '❌ Booked' : 
                                 isSelected ? '✅ Selected' : 
                                 (isVIP ? `⭐ VIP - ₹${VIP_PRICE}` : `Available - ₹${REGULAR_PRICE}`);
                    
                    const onclick = isBooked ? '' : `onclick="window.toggleSeat('${seatId}')"`;
                    
                    html += `<div class="${cls}" ${onclick} title="${title}">${i}</div>`;
                }
                
                html += `</div></div>`;
            });
            
            container.innerHTML = html;
            updateStats();
            updateBookingForm();
        }
        
        // ========== TOGGLE SEAT ==========
        window.toggleSeat = function(seatId) {
            if (selectedSeats.includes(seatId)) {
                selectedSeats = selectedSeats.filter(s => s !== seatId);
            } else {
                if (selectedSeats.length >= 10) {
                    alert('⚠️ Maximum 10 seats per booking!');
                    return;
                }
                selectedSeats.push(seatId);
            }
            renderSeats();
        };
        
        // ========== UPDATE STATS ==========
        function updateStats() {
            const total = rows.length * seatsPerRow;
            const booked = bookedSeats.size;
            const available = total - booked;
            const vipTotal = vipRows.length * seatsPerRow;
            
            document.getElementById('totalSeats').textContent = total;
            document.getElementById('availableSeats').textContent = available;
            document.getElementById('bookedSeats').textContent = booked;
            document.getElementById('vipCount').textContent = vipTotal;
        }
        
        // ========== UPDATE BOOKING FORM ==========
        function updateBookingForm() {
            const selectedBox = document.getElementById('selectedSeatsBox');
            const ticketCount = document.getElementById('ticketCountDisplay');
            const bookBtn = document.getElementById('bookButton');
            const regularCountEl = document.getElementById('regularCount');
            const vipTicketCountEl = document.getElementById('vipTicketCount');
            const totalAmountEl = document.getElementById('totalAmount');
            
            if (selectedSeats.length === 0) {
                selectedBox.innerHTML = '<span style="color:#888;">No seats selected - Click on green/purple seats</span>';
                ticketCount.value = '0';
                bookBtn.disabled = true;
                bookBtn.innerHTML = '<i class="bi bi-hand-index me-2"></i>Please Select Seats First';
                regularCountEl.textContent = '0 × ₹2,000';
                vipTicketCountEl.textContent = '0 × ₹5,000';
                totalAmountEl.textContent = '₹0';
                return;
            }
            
            // Display selected seats as tags
            selectedBox.innerHTML = selectedSeats.map(id => {
                const isVIP = vipRows.includes(id[0]);
                return `<span class="seat-tag">${id} ${isVIP ? '⭐' : ''} <span class="remove" onclick="window.removeSeat('${id}')">×</span></span>`;
            }).join('');
            
            // Count and price
            ticketCount.value = selectedSeats.length;
            
            let regularCount = 0;
            let vipCount = 0;
            
            selectedSeats.forEach(id => {
                if (vipRows.includes(id[0])) vipCount++;
                else regularCount++;
            });
            
            const totalPrice = (regularCount * REGULAR_PRICE) + (vipCount * VIP_PRICE);
            
            regularCountEl.textContent = `${regularCount} × ₹${REGULAR_PRICE.toLocaleString('en-IN')}`;
            vipTicketCountEl.textContent = `${vipCount} × ₹${VIP_PRICE.toLocaleString('en-IN')}`;
            totalAmountEl.textContent = '₹' + totalPrice.toLocaleString('en-IN');
            
            bookBtn.disabled = false;
            bookBtn.innerHTML = `<i class="bi bi-check-circle me-2"></i>Confirm Booking (${selectedSeats.length} Tickets) - ₹${totalPrice.toLocaleString('en-IN')}`;
        }
        
        // ========== REMOVE SEAT ==========
        window.removeSeat = function(seatId) {
            selectedSeats = selectedSeats.filter(s => s !== seatId);
            renderSeats();
        };
        
        // ========== BOOKING FORM SUBMIT ==========
        document.getElementById('bookingForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const name = document.getElementById('userName').value.trim();
            const email = document.getElementById('userEmail').value.trim();
            const phone = document.getElementById('userPhone').value.trim();
            
            if (!name || !email || !phone) {
                alert('❌ Please fill all your details!');
                return;
            }
            
            if (selectedSeats.length === 0) {
                alert('❌ Please select at least one seat!');
                return;
            }
            
            // Calculate
            let regularCount = 0;
            let vipCount = 0;
            const seatList = [];
            
            selectedSeats.forEach(id => {
                if (vipRows.includes(id[0])) {
                    vipCount++;
                    seatList.push(`${id} (VIP - ₹${VIP_PRICE})`);
                } else {
                    regularCount++;
                    seatList.push(`${id} (Regular - ₹${REGULAR_PRICE})`);
                }
            });
            
            const totalPrice = (regularCount * REGULAR_PRICE) + (vipCount * VIP_PRICE);
            
            // Mark seats as booked
            selectedSeats.forEach(id => bookedSeats.add(id));
            
            // Show confirmation
            const detailsHTML = `
                <div class="row"><span>👤 Name:</span><strong>${name}</strong></div>
                <div class="row"><span>📧 Email:</span><strong>${email}</strong></div>
                <div class="row"><span>📱 Phone:</span><strong>${phone}</strong></div>
                <div class="row"><span>🎫 Tickets:</span><strong>${selectedSeats.length}</strong></div>
                <div class="row"><span>💺 Seats:</span><strong>${selectedSeats.join(', ')}</strong></div>
                <div class="row"><span>💰 Total:</span><strong style="color:#ffd700;">₹${totalPrice.toLocaleString('en-IN')}</strong></div>
                <div class="row"><span>📅 Event:</span><strong>15 Jan 2026 • 7:00 PM</strong></div>
                <div class="row"><span>📍 Venue:</span><strong>Grand Arena Stadium, Mumbai</strong></div>
            `;
            
            document.getElementById('ticketDetails').innerHTML = detailsHTML;
            document.getElementById('bookingForm').style.display = 'none';
            document.getElementById('confirmationScreen').style.display = 'block';
            
            // Reset selected
            selectedSeats = [];
            renderSeats();
        });
        
        // ========== RESET BOOKING ==========
        window.resetBooking = function() {
            document.getElementById('bookingForm').style.display = 'block';
            document.getElementById('confirmationScreen').style.display = 'none';
            document.getElementById('bookingForm').reset();
            selectedSeats = [];
            renderSeats();
        };
        
        // ========== INIT ==========
        renderSeats();
        console.log('🏟️ Stadium Booking System Ready!');
        console.log('🟢 Green = Available | 🟣 Purple = VIP | 🔴 Red = Booked | 🟡 Yellow = Selected');
    })();
</script>

</body>
</html>