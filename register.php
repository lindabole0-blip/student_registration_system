<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo "<h2>Invalid request.</h2><p>Please submit the form correctly.</p><p><a href='index.php'>Go Back</a></p>";
    exit;
}

$fields = [
    'full_name', 'student_id', 'email', 'phone', 'semester',
    'course1_name', 'course1_code',
    'course2_name', 'course2_code',
    'course3_name', 'course3_code',
    'course4_name', 'course4_code',
    'course5_name', 'course5_code'
];

foreach ($fields as $field) {
    if (!isset($_POST[$field]) || trim($_POST[$field]) === '') {
        echo "<!DOCTYPE html>
        <html>
        <head>
            <title>Registration Error</title>
            <style>
                body { font-family: Arial, sans-serif; background: #f4f7fb; padding: 40px; }
                .box { max-width: 600px; margin: auto; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.08); }
                h2 { color: #b91c1c; margin-bottom: 12px; }
                a { color: #2563eb; text-decoration: none; }
            </style>
        </head>
        <body>
            <div class='box'>
                <h2>Error</h2>
                <p>All fields are required. Please go back and complete the form.</p>
                <p><a href='index.php'>Back to Registration Form</a></p>
            </div>
        </body>
        </html>";
        exit;
    }
}

$full_name = trim($_POST['full_name']);
$student_id = trim($_POST['student_id']);
$email = trim($_POST['email']);
$phone = trim($_POST['phone']);
$semester = trim($_POST['semester']);
$course1_name = trim($_POST['course1_name']);
$course1_code = trim($_POST['course1_code']);
$course2_name = trim($_POST['course2_name']);
$course2_code = trim($_POST['course2_code']);
$course3_name = trim($_POST['course3_name']);
$course3_code = trim($_POST['course3_code']);
$course4_name = trim($_POST['course4_name']);
$course4_code = trim($_POST['course4_code']);
$course5_name = trim($_POST['course5_name']);
$course5_code = trim($_POST['course5_code']);

$sql = "INSERT INTO registrations (
    full_name, student_id, email, phone, semester,
    course1_name, course1_code,
    course2_name, course2_code,
    course3_name, course3_code,
    course4_name, course4_code,
    course5_name, course5_code
) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    echo "<!DOCTYPE html>
    <html>
    <head>
        <title>Registration Error</title>
        <style>
            body { font-family: Arial, sans-serif; background: #f4f7fb; padding: 40px; }
            .box { max-width: 600px; margin: auto; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.08); }
            h2 { color: #b91c1c; margin-bottom: 12px; }
            a { color: #2563eb; text-decoration: none; }
        </style>
    </head>
    <body>
        <div class='box'>
            <h2>Error</h2>
            <p>Failed to prepare database statement.</p>
            <p><a href='index.php'>Back to Registration Form</a></p>
        </div>
    </body>
    </html>";
    exit;
}

$stmt->bind_param(
    "sssssssssssssss",
    $full_name,
    $student_id,
    $email,
    $phone,
    $semester,
    $course1_name,
    $course1_code,
    $course2_name,
    $course2_code,
    $course3_name,
    $course3_code,
    $course4_name,
    $course4_code,
    $course5_name,
    $course5_code
);

if ($stmt->execute()) {
    echo "<!DOCTYPE html>
    <html>
    <head>
        <title>Registration Successful</title>
        <style>
            body { font-family: Arial, sans-serif; background: #f4f7fb; padding: 40px; }
            .box { max-width: 650px; margin: auto; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.08); }
            h2 { color: #15803d; margin-bottom: 12px; }
            p { margin-bottom: 10px; }
            a { color: #2563eb; text-decoration: none; }
        </style>
    </head>
    <body>
        <div class='box'>
            <h2>Registration Successful</h2>
            <p>The student registration has been saved successfully.</p>
            <p><strong>Student:</strong> " . htmlspecialchars($full_name) . "</p>
            <p><strong>Student ID:</strong> " . htmlspecialchars($student_id) . "</p>
            <p><strong>Semester:</strong> " . htmlspecialchars($semester) . "</p>
            <p><a href='index.php'>Register Another Student</a></p>
        </div>
    </body>
    </html>";
} else {
    $message = "Failed to save registration.";

    if ($conn->errno == 1062) {
        $message = "Student ID already exists. Please use a unique Student ID.";
    }

    echo "<!DOCTYPE html>
    <html>
    <head>
        <title>Registration Error</title>
        <style>
            body { font-family: Arial, sans-serif; background: #f4f7fb; padding: 40px; }
            .box { max-width: 650px; margin: auto; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.08); }
            h2 { color: #b91c1c; margin-bottom: 12px; }
            a { color: #2563eb; text-decoration: none; }
        </style>
    </head>
    <body>
        <div class='box'>
            <h2>Registration Error</h2>
            <p>" . htmlspecialchars($message) . "</p>
            <p><a href='index.php'>Back to Registration Form</a></p>
        </div>
    </body>
    </html>";
}

$stmt->close();
$conn->close();
?>
