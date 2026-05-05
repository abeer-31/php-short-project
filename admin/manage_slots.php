<?php
require_once '../config.php';
// session_start();

if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_slot'])) {
        $time_slot = trim($_POST['time_slot']);
        $date_slot = trim($_POST['date_slot']);
        
        $stmt = $pdo->prepare("INSERT INTO slots (time_slot, date_slot, is_available) VALUES (?, ?, 1)");
        $stmt->execute([$time_slot, $date_slot]);
        $success = "Slot added successfully!";
    }
    
    if (isset($_POST['delete_slot'])) {
        $slot_id = (int)$_POST['slot_id'];
        $stmt = $pdo->prepare("DELETE FROM slots WHERE id = ?");
        $stmt->execute([$slot_id]);
        $success = "Slot deleted successfully!";
    }
    
    if (isset($_POST['toggle_slot'])) {
        $slot_id = (int)$_POST['slot_id'];
        $stmt = $pdo->prepare("UPDATE slots SET is_available = NOT is_available WHERE id = ?");
        $stmt->execute([$slot_id]);
        $success = "Slot status updated!";
    }
}

// Fetch all slots
$stmt = $pdo->query("SELECT * FROM slots ORDER BY date_slot, time_slot");
$slots = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Slots - VaxBook Admin</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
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
            box-shadow: 0 10px 30px rgba(0,0,0,0.2); display: flex; justify-content: space-between; align-items: center;
        }
        .header h1 { color: #2c5aa0; font-size: 1.8rem; }
        .back-btn, .logout-btn {
            background: #2c5aa0; color: white; padding: 12px 24px; 
            text-decoration: none; border-radius: 8px; transition: all 0.3s;
        }
        .logout-btn { background: #dc3545; }
        .back-btn:hover { background: #1e3a8a; transform: translateY(-2px); }
        .logout-btn:hover { background: #c82333; transform: translateY(-2px); }
        
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 30px; }
        .stat-card {
            background: rgba(255,255,255,0.95); padding: 25px; border-radius: 15px;
            text-align: center; box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        }
        .stat-number { font-size: 2.5em; font-weight: bold; }
        .available { color: #28a745; }
        .booked { color: #dc3545; }
        
        .add-form { 
            background: rgba(255,255,255,0.95); padding: 30px; border-radius: 15px; 
            margin-bottom: 30px; box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; font-weight: 600; color: #333; }
        .form-group input { 
            width: 100%; padding: 12px 15px; border: 2px solid #e1e5e9; 
            border-radius: 10px; font-size: 16px; transition: all 0.3s;
        }
        .form-group input:focus { border-color: #2c5aa0; box-shadow: 0 0 0 3px rgba(44,90,160,0.1); }
        .btn-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; }
        button, .btn { 
            padding: 12px 20px; border: none; border-radius: 10px; 
            font-size: 16px; font-weight: 600; cursor: pointer; transition: all 0.3s;
        }
        .btn-primary { background: linear-gradient(135deg, #2c5aa0, #1e3a8a); color: white; }
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(44,90,160,0.4); }
        .btn-success { background: #28a745; color: white; }
        .btn-danger { background: #dc3545; color: white; }
        .btn-warning { background: #ffc107; color: #212529; }
        
        .slots-table {
            background: rgba(255,255,255,0.95); border-radius: 15px; 
            overflow: hidden; box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 18px 15px; text-align: left; border-bottom: 1px solid #eee; }
        th { background: #2c5aa0; color: white; font-weight: 600; }
        tr:hover { background: rgba(44,90,160,0.05); }
        .status-badge {
            padding: 6px 12px; border-radius: 20px; font-size: 14px; font-weight: 600;
        }
        .available-badge { background: #d4edda; color: #155724; }
        .booked-badge { background: #f8d7da; color: #721c24; }
        
        .alert { 
            padding: 15px 20px; margin: 20px 0; border-radius: 10px; 
            font-weight: 500; display: none;
        }
        .alert-success { background: #d4edda; color: #155724; border: 1px solid #28a745; }
        
        @media (max-width: 768px) {
            .btn-grid { grid-template-columns: 1fr; }
            .stats-grid { grid-template-columns: 1fr; }
            th, td { padding: 12px 8px; font-size: 14px; }
        }
    </style>
</head>
<body>
    <div class="container">
        <?php if (isset($success)): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> <?= htmlspecialchars($success) ?>
            </div>
        <?php endif; ?>

        <div class="header">
            <h1><i class="fas fa-calendar-plus"></i> Manage Slots</h1>
            <div>
                <a href="index.php" class="back-btn"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
                <a href="logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number available"><?= $pdo->query("SELECT COUNT(*) FROM slots WHERE is_available=1")->fetchColumn() ?></div>
                <div><i class="fas fa-check-circle"></i> Available Slots</div>
            </div>
            <div class="stat-card">
                <div class="stat-number booked"><?= $pdo->query("SELECT COUNT(*) FROM slots WHERE is_available=0")->fetchColumn() ?></div>
                <div><i class="fas fa-times-circle"></i> Booked Slots</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?= count($slots) ?></div>
                <div><i class="fas fa-calendar"></i> Total Slots</div>
            </div>
        </div>

        <!-- Add New Slot Form -->
        <div class="add-form">
            <h3><i class="fas fa-plus-circle"></i> Add New Slot</h3>
            <form method="POST">
                <div class="form-group">
                    <label>Time Slot</label>
                    <input type="text" name="time_slot" placeholder="09:00 AM" required>
                </div>
                <div class="form-group">
                    <label>Date</label>
                    <input type="text" name="date_slot" placeholder="Today / Tomorrow" required>
                </div>
                <div class="btn-grid">
                    <button type="submit" name="add_slot" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Add Slot
                    </button>
                    <button type="button" onclick="window.location.reload()" class="btn btn-warning">
                        <i class="fas fa-sync"></i> Refresh
                    </button>
                </div>
            </form>
        </div>

        <!-- Slots Table -->
        <div class="slots-table">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Time</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($slots as $slot): ?>
                    <tr>
                        <td><strong>#<?= $slot['id'] ?></strong></td>
                        <td><strong><?= htmlspecialchars($slot['time_slot']) ?></strong></td>
                        <td><?= htmlspecialchars($slot['date_slot']) ?></td>
                        <td>
                            <span class="status-badge <?= $slot['is_available'] ? 'available-badge' : 'booked-badge' ?>">
                                <?= $slot['is_available'] ? 'Available' : 'Booked' ?>
                            </span>
                        </td>
                        <td><?= date('M j, Y', strtotime($slot['created_at'])) ?></td>
                        <td>
                            <form method="POST" style="display: inline;">
                                <input type="hidden" name="slot_id" value="<?= $slot['id'] ?>">
                                <?php if ($slot['is_available']): ?>
                                    <button type="submit" name="toggle_slot" class="btn btn-warning" title="Mark as Booked">
                                        <i class="fas fa-ban"></i>
                                    </button>
                                <?php else: ?>
                                    <button type="submit" name="toggle_slot" class="btn btn-success" title="Make Available">
                                        <i class="fas fa-check"></i>
                                    </button>
                                <?php endif; ?>
                                <button type="submit" name="delete_slot" class="btn btn-danger" 
                                        onclick="return confirm('Delete this slot?')" title="Delete">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        // Auto-hide success message
        setTimeout(() => {
            document.querySelector('.alert')?.style.setProperty('display', 'none');
        }, 5000);
    </script>
</body>
</html>