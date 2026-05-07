<?php
require_once 'config.php';

$method = $_SERVER['REQUEST_METHOD'];

try {
    $conn = getDBConnection();
    
    switch ($method) {
        // GET - Fetch all bookings or single
        case 'GET':
            if (isset($_GET['id'])) {
                // Single booking
                $stmt = $conn->prepare("SELECT * FROM bookings WHERE id = ?");
                $stmt->execute([$_GET['id']]);
                $booking = $stmt->fetch();
                
                if (!$booking) {
                    http_response_code(404);
                    echo json_encode(['success' => false, 'message' => 'Booking not found']);
                    exit;
                }
                
                echo json_encode(['success' => true, 'data' => $booking]);
            } else {
                // All bookings
                $statusFilter = $_GET['status'] ?? null;
                $search = $_GET['search'] ?? null;
                
                $query = "SELECT * FROM bookings WHERE 1=1";
                $params = [];
                
                if ($statusFilter && $statusFilter !== 'all') {
                    $query .= " AND status = ?";
                    $params[] = $statusFilter;
                }
                
                if ($search) {
                    $query .= " AND (customer_name LIKE ? OR email LIKE ? OR seats LIKE ?)";
                    $searchTerm = "%$search%";
                    $params[] = $searchTerm;
                    $params[] = $searchTerm;
                    $params[] = $searchTerm;
                }
                
                $query .= " ORDER BY created_at DESC";
                
                $stmt = $conn->prepare($query);
                $stmt->execute($params);
                $bookings = $stmt->fetchAll();
                
                echo json_encode(['success' => true, 'data' => $bookings, 'count' => count($bookings)]);
            }
            break;
            
        // POST - Create new booking
        case 'POST':
            $input = json_decode(file_get_contents('php://input'), true);
            
            if (!$input) {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'Invalid data']);
                exit;
            }
            
            $customerName = $input['customer_name'] ?? '';
            $email = $input['email'] ?? '';
            $phone = $input['phone'] ?? '';
            $seats = is_array($input['seats']) ? implode(', ', $input['seats']) : $input['seats'];
            $ticketCount = $input['ticket_count'] ?? 0;
            $amount = $input['amount'] ?? 0;
            
            if (empty($customerName) || empty($email) || empty($phone)) {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'All fields required']);
                exit;
            }
            
            $stmt = $conn->prepare("INSERT INTO bookings (customer_name, email, phone, seats, ticket_count, amount) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$customerName, $email, $phone, $seats, $ticketCount, $amount]);
            
            $newId = $conn->lastInsertId();
            
            echo json_encode([
                'success' => true,
                'message' => 'Booking created successfully',
                'id' => $newId
            ]);
            break;
            
        // PUT - Update booking status
        case 'PUT':
            $input = json_decode(file_get_contents('php://input'), true);
            
            if (!isset($input['id']) || !isset($input['status'])) {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'ID and status required']);
                exit;
            }
            
            $stmt = $conn->prepare("UPDATE bookings SET status = ? WHERE id = ?");
            $stmt->execute([$input['status'], $input['id']]);
            
            if ($stmt->rowCount() === 0) {
                http_response_code(404);
                echo json_encode(['success' => false, 'message' => 'Booking not found']);
                exit;
            }
            
            echo json_encode(['success' => true, 'message' => 'Status updated']);
            break;
            
        // DELETE - Remove booking
        case 'DELETE':
            $id = $_GET['id'] ?? null;
            
            if (!$id) {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'ID required']);
                exit;
            }
            
            $stmt = $conn->prepare("DELETE FROM bookings WHERE id = ?");
            $stmt->execute([$id]);
            
            if ($stmt->rowCount() === 0) {
                http_response_code(404);
                echo json_encode(['success' => false, 'message' => 'Booking not found']);
                exit;
            }
            
            echo json_encode(['success' => true, 'message' => 'Booking deleted']);
            break;
            
        default:
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    }
    
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
?>