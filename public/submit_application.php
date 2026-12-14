<?php
include '../includes/db_connect.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST['name'] ?? '');
    $contact = trim($_POST['contact'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $loan_type = trim($_POST['loan_type'] ?? '');

    if (
        $name === '' ||
        $contact === '' ||
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        $loan_type === ''
    ) {
        exit("Please enter valid application details.");
    }

    $sql = "INSERT INTO applications (name, contact, email, loan_type)
            VALUES (?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        error_log($conn->error);
        exit("Unable to process your application.");
    }

    $stmt->bind_param("ssss", $name, $contact, $email, $loan_type);

    if ($stmt->execute()) {
        header("Location: index.html");
        exit;
    } else {
        error_log($stmt->error);
        echo "Unable to submit your application. Please try again.";
    }

    $stmt->close();
    $conn->close();
}
?>