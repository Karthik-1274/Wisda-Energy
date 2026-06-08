<?php
// 🔥 IMPORTANT (prevent JSON break)
error_reporting(0);
ini_set('display_errors', 0);

// Load PHPMailer manually
require 'phpmailer/src/PHPMailer.php';
require 'phpmailer/src/SMTP.php';
require 'phpmailer/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Only allow POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo json_encode(["status" => "error", "message" => "Invalid request"]);
    exit;
}

// 📌 Get form data
$name = $_POST['full_name'] ?? '';
$email = $_POST['email'] ?? '';
$phone = $_POST['phone'] ?? '';
$service = $_POST['service_type'] ?? '';
$city = $_POST['city'] ?? '';
$state = $_POST['state'] ?? '';
$pincode = $_POST['pincode'] ?? '';
$bill = $_POST['bill_range'] ?? '';

// 🧹 sanitize
$name = htmlspecialchars($name);
$email = htmlspecialchars($email);
$phone = htmlspecialchars($phone);
$service = htmlspecialchars($service);
$city = htmlspecialchars($city);
$state = htmlspecialchars($state);
$pincode = htmlspecialchars($pincode);
$bill = htmlspecialchars($bill);

/* ================= DATABASE ================= */

$conn = new mysqli('localhost', 'u785970985_contact_user', 'W!$da@contact987', 'u785970985_contact_form');


if (!$conn->connect_error) {

    $stmt = $conn->prepare("
        INSERT INTO wisdaform 
        (full_name, email, phone, service_type, city, state, pincode, bill_range) 
VALUES (?, ?, ?, ?, ?, ?, ?, ?)");

    $stmt->bind_param(
    "ssssssss",
    $name,
    $email,
    $phone,
    $service,
    $city,
    $state,
    $pincode,
    $bill
);
}
    $stmt->execute();
    $stmt->close();


// ===============================
// 📊 1. SEND TO GOOGLE SHEETS
// ===============================
$sheetUrl = "https://script.google.com/macros/s/AKfycbyCadanKbUvY9jM1t9C95MEJwwBeWcul4TGb4poMP8FTW1SvNBqmkp3QQpEg9sIeXfU/exec";
// https://script.google.com/macros/s/AKfycbwv_H9LrGq-T-f0PUF_LZ-zr1H6pIworThGg6VcrOqf8XI4Fl_PuKeZ9qKON3Kb4igv/exec

$payload = json_encode([
    "full_name" => $name,
    "email" => $email,
    "phone" => $phone,
    "service_type" => $service,
    "city" => $city,
    "state" => $state,
    "pincode" => $pincode,
    "bill_range" => $bill
]);

$ch = curl_init($sheetUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json'
]);
curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
curl_setopt($ch, CURLOPT_TIMEOUT, 10);

$response = curl_exec($ch);
curl_close($ch);

// (optional: ignore sheet error to not break UX)


// ===============================
// 📧 2. SEND EMAIL (PHPMailer)
// ===============================
$mail = new PHPMailer(true);
$mail->CharSet = 'UTF-8'; //
$mail->Encoding = 'base64';
try {
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'wisda.ramesh@gmail.com';        // 🔥 your gmail
    $mail->Password   = 'atdteqsxpgyzcsxj';           // 🔥 app password
    $mail->SMTPSecure = 'tls';
    $mail->Port       = 587;

    // 🔥 IMPORTANT
    $mail->SMTPDebug = 0;
    $mail->Debugoutput = 'error_log';

    // Sender & Receiver
    $mail->setFrom('wisda.ramesh@gmail.com', 'Wisda Energy');
    $mail->addAddress($email, $name);
    $mail->addCC('wisda.ramesh@gmail.com'); // YOU (admin)

    // Email content
    $mail->isHTML(true);
    $mail->Subject = "Thank you for your enquiry - PM Surya Ghar Scheme Assistance";

    $mail->Body = "
        <h3>Hello $name,</h3>
        <p>Thank you for contacting WISDA regarding the PM Surya Ghar – Muft Bijli Yojana.</p>
        
        <p>We have received your enquiry. Our team will review your details and get back to you shortly to assist you further.</p>
        <p>Thank you for your interest.</p>
        <br>
        <p>Regards,<br>Team WISDA</p>
    ";

    $mail->send();

    echo json_encode([
        "status" => "success",
        "message" => "Form submitted successfully!"
    ]);
//     $mailSent = true;

// try {
//     $mail->send();
// } catch (Exception $e) {
//     $mailSent = false; // don't break flow
// }

// // ALWAYS return success
// echo json_encode([
//     "status" => "success",
//     "message" => $mailSent 
//         ? "Form submitted successfully!" 
//         : "Form submitted (email failed)"
// ]);

} catch (Exception $e) {
    echo json_encode([
        "status" => "error",
        "message" => "Mail error: " . $mail->ErrorInfo
    ]);
}