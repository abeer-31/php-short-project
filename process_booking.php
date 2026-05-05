<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize input
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $age = (int)$_POST['age'];
    $vaccines = isset($_POST['vaccines']) ? $_POST['vaccines'] : [];
    $slot_id = (int)$_POST['selected_slot_id'];

    // Validation
    if (empty($full_name) || empty($email) || empty($phone) || $age < 18 || empty($vaccines) || !$slot_id) {
        header('Location: index.php?error=All fields are required');
        exit;
    }

    try {
        $pdo->beginTransaction();

        // Insert booking
        $stmt = $pdo->prepare("INSERT INTO bookings (full_name, email, phone, age, vaccines, slot_time, slot_date) 
                               SELECT ?, ?, ?, ?, ?, time_slot, date_slot FROM slots WHERE id = ?");
        $stmt->execute([$full_name, $email, $phone, $age, json_encode($vaccines), $slot_id]);

        $booking_id = $pdo->lastInsertId();

        // Mark slot as booked
        $stmt = $pdo->prepare("UPDATE slots SET is_available = 0 WHERE id = ?");
        $stmt->execute([$slot_id]);

        $pdo->commit();

        // Send confirmation email
        sendConfirmationEmail($email, $full_name, $vaccines, $slot_id);

        // Send admin notification
        sendAdminNotification($full_name, $email, $phone, $vaccines, $slot_id);

        header('Location: index.php?success=1');
        exit;

    } catch (Exception $e) {
        $pdo->rollBack();
        error_log("Booking error: " . $e->getMessage());
        header('Location: index.php?error=Booking failed. Please try again.');
        exit;
    }
}

function sendConfirmationEmail($email, $name, $vaccines, $slot_id) {
    global $pdo;
    
    $stmt = $pdo->prepare("SELECT time_slot, date_slot FROM slots WHERE id = ?");
    $stmt->execute([$slot_id]);
    $slot = $stmt->fetch(PDO::FETCH_ASSOC);

    $subject = "VaxBook - Appointment Confirmed";
    $message = "
    <html>
    <head><title>Booking Confirmation</title></head>
    <body style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; padding: 20px;'>
        <h2 style='color: #2c5aa0;'>🎉 Appointment Confirmed!</h2>
        <p>Dear <strong>$name</strong>,</p>
        <p>Your vaccination appointment has been successfully booked:</p>
        <div style='background: #f8f9fa; padding: 20px; border-radius: 10px; margin: 20px 0;'>
            <p><strong>Vaccines:</strong> " . implode(', ', $vaccines) . "</p>
            <p><strong>Date:</strong> " . $slot['date_slot'] . "</p>
            <p><strong>Time:</strong> " . $slot['time_slot'] . "</p>
        </div>
        <p>We'll send you a reminder 24 hours before your appointment.</p>
        <p>Thank you for choosing VaxBook!</p>
        <hr>
        <p style='font-size: 12px; color: #666;'>This is an automated message. Please do not reply.</p>
    </body>
    </html>
    ";

    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    $headers .= 'From: VaxBook <noreply@vaxbook.com>' . "\r\n";

    mail($email, $subject, $message, $headers);
}

function sendAdminNotification($name, $email, $phone, $vaccines, $slot_id) {
    global $pdo;
    
    $stmt = $pdo->prepare("SELECT time_slot, date_slot FROM slots WHERE id = ?");
    $stmt->execute([$slot_id]);
    $slot = $stmt->fetch(PDO::FETCH_ASSOC);

    $subject = "New Booking #" . $pdo->lastInsertId();
    $message = "New booking from $name ($email, $phone)\nVaccines: " . implode(', ', $vaccines) . "\nSlot: " . $slot['time_slot'] . " on " . $slot['date_slot'];

    mail(ADMIN_EMAIL, $subject, $message);
}
?>