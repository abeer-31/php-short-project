<?php
require_once '../config.php';
// session_start();

// Simple admin authentication
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

$stmt = $pdo->query("SELECT COUNT(*) as total FROM bookings WHERE status = 'pending'");
$pending = $stmt->fetch()['total'];

$stmt = $pdo->query("SELECT COUNT(*) as total FROM bookings");
$total = $stmt->fetch()['total'];

$stmt = $pdo->query("SELECT COUNT(*) as available FROM slots WHERE is_available = 1");
$availableSlots = $stmt->fetch()['available'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - VaxBook</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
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
            padding: 30px; border-radius: 15px; margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2); 
            display: flex; justify-content: space-between; align-items: center;
        }
        .header h1 { 
            color: #2c5aa0; font-size: 2rem; 
            display: flex; align-items: center; gap: 15px;
        }
        .logout-btn {
            background: #dc3545; color: white; padding: 14px 28px; 
            text-decoration: none; border-radius: 10px; transition: all 0.3s;
            font-weight: 600; font-size: 16px; display: flex; align-items: center; gap: 8px;
        }
        .logout-btn:hover { 
            background: #c82333; transform: translateY(-2px); 
            box-shadow: 0 8px 20px rgba(220,53,69,0.4);
        }
        
        .stats-grid { 
            display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); 
            gap: 25px; margin-bottom: 40px; 
        }
        .stat-card {
            background: rgba(255,255,255,0.95); padding: 30px; border-radius: 15px;
            text-align: center; box-shadow: 0 8px 25px rgba(0,0,0,0.1);
            backdrop-filter: blur(10px); transition: all 0.3s;
            position: relative; overflow: hidden;
        }
        .stat-card::before {
            content: ''; position: absolute; top: 0; left: 0; right: 0; height: 4px;
            transition: all 0.3s;
        }
        .stat-card:hover { 
            transform: translateY(-8px); box-shadow: 0 15px 35px rgba(0,0,0,0.15); 
        }
        .pending-card::before { background: linear-gradient(90deg, #ff6b6b, #ff8e8e); }
        .total-card::before { background: linear-gradient(90deg, #4ecdc4, #6ee7db); }
        .slots-card::before { background: linear-gradient(90deg, #45b7d1, #5fc8e6); }
        
        .stat-icon { 
            font-size: 3rem; margin-bottom: 15px; 
            opacity: 0.8; transition: all 0.3s;
        }
        .pending-card .stat-icon { color: #ff6b6b; }
        .total-card .stat-icon { color: #4ecdc4; }
        .slots-card .stat-icon { color: #45b7d1; }
        
        .stat-card:hover .stat-icon { transform: scale(1.1); opacity: 1; }
        .stat-number { 
            font-size: 3.5em; font-weight: 700; margin-bottom: 10px; 
            line-height: 1; 
        }
        .pending-card .stat-number { color: #ff6b6b; }
        .total-card .stat-number { color: #4ecdc4; }
        .slots-card .stat-number { color: #45b7d1; }
        .stat-label { 
            font-size: 1.1rem; color: #555; font-weight: 500; 
            text-transform: uppercase; letter-spacing: 1px;
        }
        
        .nav-grid {
            display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); 
            gap: 20px; margin-bottom: 20px;
        }
        .nav-card {
            background: rgba(255,255,255,0.95); padding: 30px; border-radius: 15px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.1); backdrop-filter: blur(10px);
            text-align: center; transition: all 0.3s; text-decoration: none;
            color: #333; border: 2px solid transparent;
        }
        .nav-card:hover {
            transform: translateY(-5px); box-shadow: 0 15px 35px rgba(0,0,0,0.15);
            border-color: #2c5aa0;
        }
        .nav-card i { 
            font-size: 3rem; color: #2c5aa0; margin-bottom: 15px; 
            display: block; transition: all 0.3s;
        }
        .nav-card:hover i { transform: scale(1.1); color: #1e3a8a; }
        .nav-card h3 { font-size: 1.3rem; margin-bottom: 10px; color: #2c5aa0; }
        .nav-card p { color: #666; }
        
        @media (max-width: 768px) {
            body { padding: 15px; }
            .header { 
                flex-direction: column; gap: 20px; text-align: center; 
            }
            .stats-grid { grid-template-columns: 1fr; }
            .nav-grid { grid-template-columns: 1fr; }
            .header h1 { font-size: 1.6rem; }
            .stat-number { font-size: 2.8em; }
        }
        
        @media (max-width: 480px) {
            .header { padding: 20px; }
            .stat-card, .nav-card { padding: 25px 20px; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>
                <i class="fas fa-tachometer-alt"></i>
                VaxBook Admin Dashboard
            </h1>
            <a href="logout.php" class="logout-btn">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </div>

        <div class="stats-grid">
            <div class="stat-card pending-card">
                <i class="fas fa-clock stat-icon"></i>
                <div class="stat-number"><?= $pending ?></div>
                <div class="stat-label">Pending Bookings</div>
            </div>
            <div class="stat-card total-card">
                <i class="fas fa-users stat-icon"></i>
                <div class="stat-number"><?= $total ?></div>
                <div class="stat-label">Total Bookings</div>
            </div>
            <div class="stat-card slots-card">
                <i class="fas fa-calendar-check stat-icon"></i>
                <div class="stat-number"><?= $availableSlots ?></div>
                <div class="stat-label">Available Slots</div>
            </div>
        </div>

        <div class="nav-grid">
            <a href="view_bookings.php" class="nav-card">
                <i class="fas fa-list"></i>
                <h3>View Bookings</h3>
                <p>Manage all vaccination bookings</p>
            </a>
            <a href="manage_slots.php" class="nav-card">
                <i class="fas fa-calendar-plus"></i>
                <h3>Manage Slots</h3>
                <p>Add, edit and delete time slots</p>
            </a>
        </div>
    </div>
</body>
</html>