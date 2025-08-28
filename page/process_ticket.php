<?php
require_once '../config/db_connect.php';

// Get form data
$name = $_POST['name'];
$age = (int) $_POST['age'];
$is_student = isset($_POST['student']) ? 1 : 0;
$is_senior = isset($_POST['senior']) ? 1 : 0;

// Base price by age group
if ($age < 5) {
    $price = 0.00;
} elseif ($age <= 17) {
    $price = 50.00;
} elseif ($age <= 59) {
    $price = 100.00;
} else {
    $price = 70.00; // Default senior price
}

// Apply discounts
if ($is_student && $price > 0) {
    $price *= 0.8; // 20% discount
}
if ($is_senior && $age >= 60) {
    $price *= 0.7; // Additional 30% discount
}
$price = number_format($price, 2);

// Insert into DB
$stmt = $pdo->prepare("INSERT INTO tbl_tickets (name, age, is_student, is_senior, price) VALUES (?, ?, ?, ?, ?)");
$stmt->execute([$name, $age, $is_student, $is_senior, $price]);

// Generate ticket
echo "<div>
    <h3>Museum Ticket</h3>
    <p><strong>Name:</strong> {$name}</p>
    <p><strong>Age:</strong> {$age}</p>
    <p><strong>Student:</strong> " . ($is_student ? "Yes" : "No") . "</p>
    <p><strong>Senior Citizen:</strong> " . ($is_senior ? "Yes" : "No") . "</p>
    <p><strong>Price:</strong> Rs.{$price}</p>
    <button onclick='printTicket()'>Print Ticket</button>
</div>";
?>
