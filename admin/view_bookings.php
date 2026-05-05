<?php
require_once '../config.php';
// session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php'); exit;
}

$stmt = $pdo->query("SELECT * FROM bookings ORDER BY booking_date DESC");
$bookings = $stmt->fetchAll();
?>

   
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Bookings - Admin</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Segoe UI', Tahoma, sans-serif; 
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh; padding: 20px;
        }
        .container { max-width: 1200px; margin: 0 auto; }
        
        .header {
            background: rgba(255,255,255,0.95); backdrop-filter: blur(10px);
            padding: 25px; border-radius: 15px; margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2); 
            display: flex; justify-content: space-between; align-items: center;
        }
        .header h1 { color: #2c5aa0; font-size: 1.8rem; }
        .logout-btn {
            background: #2c5aa0; color: white; padding: 12px 24px; 
            text-decoration: none; border-radius: 8px; transition: all 0.3s;
            font-weight: 600;
        }
        .logout-btn:hover { 
            background: #1e3a8a; transform: translateY(-2px); 
            box-shadow: 0 5px 15px rgba(44,90,160,0.4);
        }
        
        .bookings-table {
            background: rgba(255,255,255,0.95); border-radius: 15px; 
            overflow: hidden; box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        }
        table { width: 100%; border-collapse: collapse; }
        th, td { 
            padding: 18px 15px; text-align: left; border-bottom: 1px solid #eee; 
        }
        th { 
            background: #2c5aa0; color: white; font-weight: 600; 
        }
        tr:hover { 
            background: rgba(44,90,160,0.05); transition: background 0.3s; 
        }
        tr:last-child td { border-bottom: none; }
        
        .status-badge {
            padding: 8px 16px; border-radius: 20px; font-size: 14px; 
            font-weight: 600; display: inline-block;
        }
        .confirmed { background: #d4edda; color: #155724; }
        .pending { background: #fff3cd; color: #856404; }
        .cancelled { background: #f8d7da; color: #721c24; }
        
        .vaccines { font-size: 14px; }
        .slot-info { 
            font-weight: 500; 
        }
        .slot-date { 
            font-size: 14px; color: #666; font-weight: normal; 
        }
        .booking-date { 
            font-size: 14px; color: #2c5aa0; 
        }
        
        .empty-state {
            text-align: center; padding: 80px 20px; color: #666;
            background: rgba(255,255,255,0.95); border-radius: 15px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        }
        .empty-state i { 
            font-size: 4em; color: #ddd; margin-bottom: 20px; display: block; 
        }
        
        @media (max-width: 768px) {
            body { padding: 10px; }
            .header { 
                flex-direction: column; gap: 20px; text-align: center; 
            }
            th, td { padding: 12px 8px; font-size: 14px; }
            .header h1 { font-size: 1.5rem; }
            
            /* Mobile table optimization */
            th:nth-child(1), td:nth-child(1) { font-weight: 600; } /* Name */
            .vaccines, .slot-date { font-size: 12px; }
        }
        
        @media (max-width: 480px) {
            th, td { padding: 10px 6px; font-size: 13px; }
            .status-badge { padding: 6px 12px; font-size: 13px; }
        }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <h1>Bookings (<?= count($bookings) ?>)</h1>
        <a href="index.php" class="logout-btn">← Dashboard</a>
    </div>
    
    <?php if (empty($bookings)): ?>
        <div class="empty-state">
            <i>📋</i>
            <h3>No bookings found</h3>
            <p>No vaccination bookings available at the moment.</p>
        </div>
    <?php else: ?>
        <div class="bookings-table">
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Age</th>
                        <th>Vaccines</th>
                        <th>Slot</th>
                        <th>Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach($bookings as $booking): 
                    $statusClass = strtolower($booking['status']);
                ?>
                    <tr>
                        <td style="font-weight: 600;"><?= htmlspecialchars($booking['full_name']) ?></td>
                        <td><?= htmlspecialchars($booking['email']) ?></td>
                        <td><?= htmlspecialchars($booking['phone']) ?></td>
                        <td style="font-weight: 500;"><?= $booking['age'] ?></td>
                        <td class="vaccines"><?= implode(', ', json_decode($booking['vaccines'])) ?></td>
                        <td>
                            <div class="slot-info"><?= $booking['slot_time'] ?></div>
                            <div class="slot-date"><?= $booking['slot_date'] ?></div>
                        </td>
                        <td class="booking-date"><?= date('M j, Y H:i', strtotime($booking['booking_date'])) ?></td>
                        <td>
                            <span class="status-badge <?= $statusClass ?>">
                                <?= ucfirst($booking['status']) ?>
                            </span>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
</body>
</html>



         
