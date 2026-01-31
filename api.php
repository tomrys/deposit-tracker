<?php
require 'config.php';

// Authentication Check
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';

// Handle CSV Export immediately (needs specific headers)
if ($method === 'GET' && $action === 'export') {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="deposit_history.csv"');
    $output = fopen('php://output', 'w');
    fputcsv($output, ['ID', 'Type', 'Amount', 'Status', 'Origin', 'Purchase Date', 'Return Date']);
    
    $stmt = $pdo->query("SELECT id, type, amount, status, origin, purchase_date, return_date FROM deposits ORDER BY purchase_date DESC");
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        fputcsv($output, $row);
    }
    fclose($output);
    exit;
}

header('Content-Type: application/json');

try {
    if ($method === 'GET' && $action === 'summary') {
        $stmt = $pdo->query("
            SELECT 
                SUM(CASE WHEN origin = 'purchase' THEN amount ELSE 0 END) as total_paid,
                SUM(CASE WHEN status = 'returned' THEN amount ELSE 0 END) as total_returned,
                SUM(CASE WHEN status = 'pending' THEN amount ELSE 0 END) as inventory_value,
                SUM(CASE WHEN status = 'lost' THEN amount ELSE 0 END) as total_lost,
                SUM(CASE WHEN origin = 'found' THEN amount ELSE 0 END) as total_found_value,
                COUNT(CASE WHEN status = 'pending' AND is_empty = 0 THEN 1 END) as full_bottles,
                COUNT(CASE WHEN status = 'pending' AND is_empty = 1 THEN 1 END) as empty_bottles
            FROM deposits
        ");
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        $net_cost = $data['total_paid'] - $data['total_returned'];
        $data['balance'] = $data['inventory_value'] - $net_cost;
        echo json_encode($data);
    }
    elseif ($method === 'GET' && $action === 'types') {
        $stmt = $pdo->query("SELECT * FROM item_types");
        echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
    }
    elseif ($method === 'GET' && $action === 'chart_data') {
        // Aggregate data for the last 30 days
        $stmt = $pdo->query("
            SELECT 
                DATE(purchase_date) as date,
                SUM(CASE WHEN origin = 'purchase' THEN amount ELSE 0 END) as paid
            FROM deposits 
            WHERE purchase_date >= DATE('now', '-30 days')
            GROUP BY date
            ORDER BY date
        ");
        $paidData = $stmt->fetchAll(PDO::FETCH_KEY_PAIR); // [date => amount]

        $stmt = $pdo->query("
            SELECT 
                DATE(return_date) as date,
                SUM(amount) as returned
            FROM deposits 
            WHERE status = 'returned' AND return_date >= DATE('now', '-30 days')
            GROUP BY date
            ORDER BY date
        ");
        $returnData = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);

        // Merge dates
        $dates = array_unique(array_merge(array_keys($paidData), array_keys($returnData)));
        sort($dates);
        
        $chart = ['labels' => [], 'paid' => [], 'returned' => []];
        foreach ($dates as $date) {
            $chart['labels'][] = $date;
            $chart['paid'][] = $paidData[$date] ?? 0;
            $chart['returned'][] = $returnData[$date] ?? 0;
        }
        echo json_encode($chart);
    }
    elseif ($method === 'GET' && $action === 'pending') {
        $stmt = $pdo->query("SELECT * FROM deposits WHERE status = 'pending' ORDER BY purchase_date DESC, id DESC");
        echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
    }
    elseif ($method === 'GET' && $action === 'history') {
        $stmt = $pdo->query("SELECT * FROM deposits WHERE status IN ('returned', 'lost') ORDER BY return_date DESC, purchase_date DESC LIMIT 50");
        echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
    }
    elseif ($method === 'POST') {
        $input = json_decode(file_get_contents('php://input'), true);
        
        if ($action === 'buy') {
            $stmt = $pdo->prepare("INSERT INTO deposits (type, amount, status, is_empty, origin, purchase_date) VALUES (?, ?, 'pending', 0, ?, ?)");
            $quantity = isset($input['quantity']) ? (int)$input['quantity'] : 1;
            $origin = $input['origin'] ?? 'purchase';
            $date = $input['date'] ?? date('Y-m-d');
            for ($i = 0; $i < $quantity; $i++) {
                $stmt->execute([$input['type'], $input['amount'], $origin, $date]);
            }
            echo json_encode(['success' => true]);
        }
        elseif ($action === 'update') {
            $stmt = $pdo->prepare("UPDATE deposits SET type = ?, amount = ?, purchase_date = ?, origin = ? WHERE id = ?");
            $stmt->execute([$input['type'], $input['amount'], $input['purchase_date'], $input['origin'], $input['id']]);
            echo json_encode(['success' => true]);
        }
        elseif ($action === 'status') {
            $ids = is_array($input['id']) ? $input['id'] : [$input['id']];
            $newStatus = $input['status'] ?? null;
            $isEmpty = isset($input['is_empty']) ? $input['is_empty'] : null;
            $purchaseDate = $input['purchase_date'] ?? null;

            foreach ($ids as $id) {
                if ($isEmpty !== null) {
                    $stmt = $pdo->prepare("UPDATE deposits SET is_empty = ? WHERE id = ?");
                    $stmt->execute([$isEmpty, $id]);
                }
                if ($newStatus !== null) {
                    $stmt = $pdo->prepare("UPDATE deposits SET status = ?, return_date = " . ($newStatus === 'pending' ? "NULL" : "NOW()") . " WHERE id = ?");
                    $stmt->execute([$newStatus, $id]);
                }
                if ($purchaseDate !== null) {
                    $stmt = $pdo->prepare("UPDATE deposits SET purchase_date = ? WHERE id = ?");
                    $stmt->execute([$purchaseDate, $id]);
                }
            }
            echo json_encode(['success' => true]);
        }
        elseif ($action === 'delete') {
            $ids = is_array($input['id']) ? $input['id'] : [$input['id']];
            foreach ($ids as $id) {
                $stmt = $pdo->prepare("DELETE FROM deposits WHERE id = ?");
                $stmt->execute([$id]);
            }
            echo json_encode(['success' => true]);
        }
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
?>