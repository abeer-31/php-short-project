<?php
require_once 'config.php';

// Fetch available slots from database
$stmt = $pdo->query("SELECT * FROM slots WHERE is_available = 1 ORDER BY date_slot, time_slot");
$availableSlots = $stmt->fetchAll(PDO::FETCH_ASSOC);

$stmt = $pdo->query("SELECT DISTINCT date_slot FROM slots WHERE is_available = 1 ORDER BY date_slot");
$dates = $stmt->fetchAll(PDO::FETCH_COLUMN);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vaccination Booking System</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        /* [Previous responsive CSS - keeping it exactly the same as provided] */
        :root {
            --primary-color: #2c5aa0;
            --primary-dark: #1e3a8a;
            --success-color: #28a745;
            --danger-color: #dc3545;
            --light-bg: rgba(255, 255, 255, 0.95);
            --shadow: 0 8px 25px rgba(0,0,0,0.1);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6; color: #333;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh; overflow-x: hidden;
        }

        .container { max-width: 1200px; margin: 0 auto; padding: 0 1.5rem; }

        header {
            background: var(--light-bg); backdrop-filter: blur(10px);
            padding: 1rem 0; box-shadow: var(--shadow);
            position: sticky; top: 0; z-index: 100;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }

        .header-content { display: flex; justify-content: space-between; align-items: center; }

        .logo { 
            font-size: clamp(1.5rem, 4vw, 2rem); 
            font-weight: bold; color: var(--primary-color);
            display: flex; align-items: center; gap: 0.5rem;
        }

        .mobile-menu-toggle {
            display: none; background: none; border: none;
            font-size: 1.5rem; color: var(--primary-color); cursor: pointer; padding: 0.5rem;
        }

        nav ul {
            display: flex; list-style: none; gap: clamp(1rem, 2vw, 2rem); align-items: center;
        }

        nav a {
            text-decoration: none; color: #333; font-weight: 500;
            font-size: clamp(0.9rem, 2vw, 1rem); transition: all 0.3s ease;
            padding: 0.5rem 1rem; border-radius: 8px;
        }

        nav a:hover { color: var(--primary-color); background: rgba(44, 90, 160, 0.1); }

        nav a[href="admin/"] {
            background: linear-gradient(135deg, #2c5aa0, #1e3a8a);
            color: white !important;
            padding: 12px 24px !important;
            border-radius: 10px !important;
            font-weight: 600;
        }
        nav a[href="admin/"]:hover {
            transform: translateY(-2px) !important;
            box-shadow: 0 8px 20px rgba(44,90,160,0.4) !important;
        }

        .main-content {
            display: grid; grid-template-columns: 1fr; gap: 2rem; margin: 2rem 0; padding-bottom: 2rem;
        }

        .booking-form, .available-slots {
            background: var(--light-bg); backdrop-filter: blur(10px);
            padding: clamp(1.5rem, 5vw, 2.5rem); border-radius: 20px; box-shadow: var(--shadow);
        }

        .form-title, .slots-title {
            text-align: center; color: var(--primary-color); margin-bottom: 1.5rem;
            font-size: clamp(1.4rem, 4vw, 1.8rem);
        }

        .form-group { margin-bottom: 1.5rem; }

        label { display: block; margin-bottom: 0.5rem; font-weight: 600; color: #555; }

        input, select, textarea {
            width: 100%; padding: clamp(0.8rem, 3vw, 1rem) clamp(1rem, 4vw, 1.2rem);
            border: 2px solid #e1e5e9; border-radius: 12px; font-size: clamp(0.9rem, 2.5vw, 1rem);
            transition: all 0.3s ease; background: white;
        }

        input:focus, select:focus, textarea:focus {
            outline: none; border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(44, 90, 160, 0.1); transform: translateY(-1px);
        }

        .btn {
            width: 100%; padding: clamp(1rem, 4vw, 1.2rem);
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            color: white; border: none; border-radius: 12px; font-size: clamp(1rem, 3vw, 1.1rem);
            font-weight: 600; cursor: pointer; transition: all 0.3s ease;
        }

        .btn:hover:not(:disabled) { transform: translateY(-2px); box-shadow: 0 10px 25px rgba(44, 90, 160, 0.4); }

        .btn:disabled { opacity: 0.6; cursor: not-allowed; }

        .vaccines-list {
            margin-top: 1rem; max-height: 150px; overflow-y: auto; padding: 0.5rem;
            background: #f8f9fa; border-radius: 10px;
        }

        .vaccine-item {
            display: flex; align-items: center; padding: 0.75rem; gap: 0.75rem;
            border-radius: 8px; transition: all 0.2s ease; cursor: pointer;
        }

        .vaccine-item:hover { background: rgba(44, 90, 160, 0.1); }

        .vaccine-checkbox { transform: scale(1.3); accent-color: var(--primary-color); width: 1.2em; height: 1.2em; }

        .slot-grid {
            display: grid; grid-template-columns: repeat(auto-fit, minmax(clamp(140px, 25vw, 200px), 1fr));
            gap: clamp(0.8rem, 2vw, 1rem);
        }

        .slot {
            padding: clamp(0.8rem, 3vw, 1rem); background: #f8f9fa;
            border: 2px solid #e9ecef; border-radius: 12px; text-align: center;
            cursor: pointer; transition: all 0.3s ease; font-size: clamp(0.85rem, 2vw, 0.95rem);
        }

        .slot.available { background: #d4edda; border-color: var(--success-color); color: #155724; }
        .slot.booked { background: #f8d7da; border-color: var(--danger-color); color: #721c24; cursor: not-allowed; }

        .slot:hover.available { transform: translateY(-3px) scale(1.02); box-shadow: 0 8px 20px rgba(40, 167, 69, 0.3); }

        .modal {
            display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0,0,0,0.7); z-index: 1000; backdrop-filter: blur(8px);
        }

        .modal-content {
            position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%) scale(0.8);
            background: white; padding: clamp(2rem, 8vw, 3rem); border-radius: 24px;
            max-width: 90vw; max-height: 90vh; overflow-y: auto; text-align: center;
            box-shadow: 0 30px 60px rgba(0,0,0,0.4); animation: modalSlideIn 0.3s ease forwards;
        }

        @keyframes modalSlideIn {
            to { transform: translate(-50%, -50%) scale(1); }
        }

        .close {
            position: absolute; top: 1.2rem; right: 1.5rem;
            font-size: clamp(1.5rem, 5vw, 2rem); cursor: pointer; color: #999;
        }

        .success-icon { font-size: clamp(3rem, 12vw, 4rem); color: var(--success-color); margin-bottom: 1rem; }

        .alert { 
            padding: 1rem; margin: 1rem 0; border-radius: 10px; font-weight: 500;
            display: none; 
        }

        .alert.success { background: #d4edda; color: #155724; border: 1px solid var(--success-color); }
        .alert.error { background: #f8d7da; color: #721c24; border: 1px solid var(--danger-color); }

        @media (min-width: 768px) {
            .main-content { grid-template-columns: 1fr 1fr; gap: 3rem; }
            .mobile-menu-toggle { display: none !important; }
        }

        @media (max-width: 480px) {
            .slot-grid { grid-template-columns: repeat(2, 1fr); }
        }
    </style>
</head>
<body>
    <header>
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <i class="fas fa-syringe"></i> VaxBook Pro
                </div>
                <button class="mobile-menu-toggle" id="mobileToggle">
                    <i class="fas fa-bars"></i>
                </button>
                <nav>
                    <ul>
                        <li><a href="#home">Home</a></li>
                        <li><a href="#book">Book</a></li>
                        <li><a href="#slots">Slots</a></li>
                        <li><a href="admin/">Admin</a></li>
                    </ul>
                </nav>
            </div>
        </div>
    </header>

    <div class="container">
        <?php if (isset($_GET['success'])): ?>
            <div class="alert success" id="successAlert">
                <i class="fas fa-check-circle"></i> Booking confirmed! Check your email.
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['error'])): ?>
            <div class="alert error" id="errorAlert">
                <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($_GET['error']); ?>
            </div>
        <?php endif; ?>

        <div class="main-content">
            <div class="booking-form">
                <h2 class="form-title">
                    <i class="fas fa-calendar-check"></i> Book Vaccination
                </h2>
                <form id="bookingForm" method="POST" action="process_booking.php">
                    <input type="hidden" name="selected_slot_id" id="selectedSlotId">
                    
                    <div class="form-group">
                        <label for="fullName"><i class="fas fa-user"></i> Full Name *</label>
                        <input type="text" id="fullName" name="full_name" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="email"><i class="fas fa-envelope"></i> Email *</label>
                        <input type="email" id="email" name="email" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="phone"><i class="fas fa-phone"></i> Phone *</label>
                        <input type="tel" id="phone" name="phone" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="age"><i class="fas fa-birthday-cake"></i> Age *</label>
                        <input type="number" id="age" name="age" min="18" max="100" required>
                    </div>
                    
                    <div class="form-group">
                        <label><i class="fas fa-vial"></i> Vaccine Type * (Select at least one)</label>
                        <div class="vaccines-list">
                            <div class="vaccine-item">
                                <input type="checkbox" id="covid" name="vaccines[]" value="COVID-19" class="vaccine-checkbox">
                                <label for="covid">COVID-19 Vaccine</label>
                            </div>
                            <div class="vaccine-item">
                                <input type="checkbox" id="flu" name="vaccines[]" value="Flu" class="vaccine-checkbox">
                                <label for="flu">Flu Vaccine</label>
                            </div>
                            <div class="vaccine-item">
                                <input type="checkbox" id="hpv" name="vaccines[]" value="HPV" class="vaccine-checkbox">
                                <label for="hpv">HPV Vaccine</label>
                            </div>
                            <div class="vaccine-item">
                                <input type="checkbox" id="mmr" name="vaccines[]" value="MMR" class="vaccine-checkbox">
                                <label for="mmr">MMR Vaccine</label>
                            </div>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn" id="submitBtn">
                        <i class="fas fa-search"></i> Check & Book Slot
                    </button>
                </form>
            </div>

            <div class="available-slots">
                <h2 class="slots-title">
                    <i class="fas fa-clock"></i> Available Slots (<?= count($availableSlots) ?> slots)
                </h2>
                <div class="slot-grid" id="slotGrid">
                    <?php foreach ($availableSlots as $slot): ?>
                        <div class="slot available" 
                             data-slot-id="<?= $slot['id'] ?>"
                             data-time="<?= $slot['time_slot'] ?>"
                             data-date="<?= $slot['date_slot'] ?>"
                             role="button" tabindex="0">
                            <div><strong><?= $slot['time_slot'] ?></strong></div>
                            <div style="font-size: 0.85em; opacity: 0.8;"><?= $slot['date_slot'] ?></div>
                            <i class="fas fa-check" style="margin-top: 0.25rem;"></i>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Success Modal -->
    <div id="successModal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <div class="success-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <h2>🎉 Booking Confirmed!</h2>
            <div id="confirmationMessage" style="margin: 1.5rem 0; font-size: 1.1rem; line-height: 1.6;"></div>
            <button class="btn" onclick="window.location.href='index.php'">
                <i class="fas fa-home"></i> Book Another
            </button>
        </div>
    </div>

    <script>
        // Enhanced JavaScript with PHP integration
        let selectedSlot = null;

        // Mobile menu
        document.getElementById('mobileToggle')?.addEventListener('click', () => {
            document.querySelector('.mobile-nav')?.classList.toggle('active');
        });

        // Slot selection
        document.querySelectorAll('.slot.available').forEach(slot => {
            slot.addEventListener('click', function() {
                selectSlot(this);
            });
            slot.addEventListener('keydown', function(e) {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    selectSlot(this);
                }
            });
        });

        function selectSlot(slotElement) {
            // Reset previous selection
            document.querySelectorAll('.slot.available').forEach(s => {
                s.style.background = '#d4edda';
                s.style.color = '#155724';
                s.style.boxShadow = 'none';
            });

            // Highlight selected
            slotElement.style.background = '#28a745';
            slotElement.style.color = 'white';
            slotElement.style.boxShadow = '0 5px 15px rgba(40, 167, 69, 0.4)';

            // Store slot data
            selectedSlot = {
                id: slotElement.dataset.slotId,
                time: slotElement.dataset.time,
                date: slotElement.dataset.date
            };

            document.getElementById('selectedSlotId').value = selectedSlot.id;
        }

        // Form validation
        document.getElementById('bookingForm').addEventListener('submit', function(e) {
            const vaccines = document.querySelectorAll('input[name="vaccines[]"]:checked');
            if (vaccines.length === 0) {
                e.preventDefault();
                alert('⚠️ Please select at least one vaccine type');
                return false;
            }
            if (!selectedSlot) {
                e.preventDefault();
                alert('⚠️ Please select an available time slot first');
                return false;
            }
        });

        // Auto-hide alerts
        setTimeout(() => {
            document.getElementById('successAlert')?.style.setProperty('display', 'none');
            document.getElementById('errorAlert')?.style.setProperty('display', 'none');
        }, 5000);
    </script>
</body>
</html>