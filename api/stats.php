<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

try {
    $conn = getDBConnection();
    
    // Total bookings
    $totalStmt = $conn->query("SELECT COUNT(*) as total FROM bookings");
    $total = $totalStmt->fetch()['total'];
    
    // Confirmed bookings
    $confirmedStmt = $conn->query("SELECT COUNT(*) as confirmed FROM bookings WHERE status = 'confirmed'");
    $confirmed = $confirmedStmt->fetch()['confirmed'];
    
    // Total revenue
    $revenueStmt = $conn->query("SELECT COALESCE(SUM(amount), 0) as revenue FROM bookings WHERE status = 'confirmed'");
    $revenue = $revenueStmt->fetch()['revenue'];
    
    // Unique customers
    $customersStmt = $conn->query("SELECT COUNT(DISTINCT email) as customers FROM bookings");
    $customers = $customersStmt->fetch()['customers'];
    
    // Recent bookings
    $recentStmt = $conn->query("SELECT * FROM bookings ORDER BY created_at DESC LIMIT 5");
    $recent = $recentStmt->fetchAll();
    
    echo json_encode([
        'success' => true,
        'stats' => [
            'total_bookings' => (int)$total,
            'confirmed' => (int)$confirmed,
            'revenue' => (float)$revenue,
            'unique_customers' => (int)$customers,
            'recent_bookings' => $recent
        ]
    ]);
    
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
}
?>