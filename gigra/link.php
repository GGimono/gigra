<?php
include("config/db.php");

// --- Validate form_type ---
$allowed_types = ['banking', 'counseling', 'tech_development'];
$form_type = $_POST['form_type'] ?? '';
if (!in_array($form_type, $allowed_types)) {
    http_response_code(400);
    exit("❌ Invalid form type.");
}

// --- Sanitize common fields ---
$name  = trim($_POST['fullName'] ?? $_POST['visitorName'] ?? $_POST['name'] ?? '');
$email = trim($_POST['email'] ?? $_POST['visitorEmail'] ?? '');
$phone = trim($_POST['phone'] ?? '');

if (empty($name) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    exit("❌ Name and a valid email are required.");
}

// --- Begin transaction ---
$conn->begin_transaction();

try {
    // 1. Check or insert client
    $stmt = $conn->prepare("SELECT id FROM clients WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $client_id = $result->fetch_assoc()['id'];
    } else {
        $stmt = $conn->prepare("INSERT INTO clients (full_name, email, phone) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $email, $phone);
        $stmt->execute();
        $client_id = $stmt->insert_id;
    }

    // 2. Handle form types
    if ($form_type === 'banking') {
        $loanAmount = filter_var($_POST['loanAmount'] ?? 0, FILTER_VALIDATE_FLOAT);
        $loanPurpose = trim($_POST['loanPurpose'] ?? '');
        $term        = trim($_POST['term'] ?? '');
        $employment  = trim($_POST['employment'] ?? '');
        $income      = filter_var($_POST['income'] ?? 0, FILTER_VALIDATE_FLOAT);
        $notes       = trim($_POST['notes'] ?? '');

        if ($loanAmount === false || $income === false) {
            throw new Exception("❌ Invalid loan amount or income.");
        }

        $stmt = $conn->prepare("INSERT INTO loan_applications 
            (client_id, loan_amount, loan_purpose, term, employment, income, notes)
            VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("idsssds", $client_id, $loanAmount, $loanPurpose, $term, $employment, $income, $notes);
        $stmt->execute();
        echo "✅ Loan application submitted successfully!";

    } elseif ($form_type === 'counseling') {
        $serviceArea = trim($_POST['serviceArea'] ?? '');
        $message     = trim($_POST['message'] ?? '');

        $stmt = $conn->prepare("INSERT INTO counseling_sessions (client_id, service_area, message) VALUES (?, ?, ?)");
        $stmt->bind_param("iss", $client_id, $serviceArea, $message);
        $stmt->execute();
        echo "✅ Counseling request sent!";

    } elseif ($form_type === 'tech_development') {
        $serviceType = trim($_POST['serviceType'] ?? '');
        $message     = trim($_POST['message'] ?? '');

        $stmt = $conn->prepare("INSERT INTO tech_inquiries (client_id, service_type, message) VALUES (?, ?, ?)");
        $stmt->bind_param("iss", $client_id, $serviceType, $message);
        $stmt->execute();
        echo "✅ Inquiry submitted successfully!";
    }

    $conn->commit();

} catch (Exception $e) {
    $conn->rollback();
    http_response_code(500);
    echo "❌ Something went wrong: " . $e->getMessage();
}

$conn->close();
?>