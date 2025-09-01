<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

$successMessage = '';
$errorMessage = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $host = "mysql1001.site4now.net";
    $db   = "db_ab2e04_kamal";
    $user = "ab2e04_kamal";
    $pass = "Kanti@123";

    // Get values from form
    $name    = $_POST['ClientName'] ?? '';
    $email   = $_POST['ClientEmail'] ?? '';
    $subject = $_POST['ClientSubject'] ?? '';
    $message = $_POST['ClientMessage'] ?? '';

    try {
        // Connect to DB
        $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Use dynamic values with placeholders
        $stmt = $pdo->prepare("
            INSERT INTO  contact_messages (name, email, subject, message) 
            VALUES (?, ?, ?, ?)
        ");
        $stmt->execute([$name, $email, $subject, $message]);

        // Redirect after successful submission to prevent resubmission on refresh
        header("Location: thankyoupage.html");
        exit;
    } catch (PDOException $e) {
        $errorMessage = "Error: " . $e->getMessage();
    }
}

// Show success message if redirected
if (isset($_POST['success']) && $_POST['success'] == 1) {
    $successMessage = "Your message has been submitted successfully.";
}
?>
