<?php
// ---
// 1. START THE SESSION AND CHECK IF USER IS LOGGED IN
// ---
session_start();

// Check if the user_id is set in the session.
// If not, the user is not logged in, so redirect them to the login page.
if (!isset($_SESSION['user_id'])) {
    header("Location: blogin.html");
    exit(); // Stop the script from running
}

// ---
// 2. GET USER ID AND DATABASE CONNECTION
// ---
$user_id = $_SESSION['user_id']; // Get the logged-in user's ID

// Database connection (make sure this matches your other files)
$servername = "localhost";
$username = "root";
$password = "";
$database = "babout_db"; // Make sure this is your correct database!

$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// ---
// 3. GET FORM DATA
// ---
// Get all the data from the form in donor-registration.html
$firstName = $_POST['firstName'];
$lastName = $_POST['lastName'];
$dob = $_POST['dob'];
$address = $_POST['address'];
$contactNumber = $_POST['contactNumber'];
$lastDonationDate = $_POST['lastDonationDate'];

// ---
// 4. PREPARE AND EXECUTE SQL (SECURE METHOD)
// ---
// We use a prepared statement to prevent SQL injection.
$stmt = $conn->prepare("INSERT INTO donor_details (user_id, firstName, lastName, dob, address, contactNumber, lastDonationDate) VALUES (?, ?, ?, ?, ?, ?, ?)");

// "issssss" tells MySQL the type for each variable:
// i = integer (for user_id)
// s = string (for all the others)
$stmt->bind_param("issssss", $user_id, $firstName, $lastName, $dob, $address, $contactNumber, $lastDonationDate);

// Execute the statement
if ($stmt->execute()) {
    // Success!
    echo "<script>
            alert('Thank you for registering as a donor!');
            window.location.href = 'blindex.html';
          </script>";
} else {
    // Failure
    echo "<script>
            alert('Error: Could not save your details. Please try again.');
            window.location.href = 'donor-registration.html';
          </script>";
    // Log the error for your own debugging
    // error_log("Save Donor Error: " . $stmt->error);
}

// Close the statement and connection
$stmt->close();
$conn->close();

?>
