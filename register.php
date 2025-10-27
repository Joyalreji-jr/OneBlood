<?php
// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "babout_db";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get data from frontend
$name = $_POST['name'];
$email = $_POST['email'];
$pass = $_POST['password'];

// Hash password for security (You did this correctly, good job!)
$hashed_password = password_hash($pass, PASSWORD_DEFAULT);

// ---
// SECURE REGISTRATION PROCESS
// ---

// 1. Check if email already exists (using prepared statements)
$stmt = $conn->prepare("SELECT email FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    // Email was found
    echo "<script>
            alert('This email address is already registered!');
            window.location.href = 'donor-registration.html';
          </script>";
} else {
    // 2. Insert new user (using prepared statements)
    // The email was not found, so we can safely register the new user.
    $stmt_insert = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
    // "sss" means all three variables are strings
    $stmt_insert->bind_param("sss", $name, $email, $hashed_password);

    if ($stmt_insert->execute()) {
        echo "<script>
                alert('Registration successful! You can now login.');
                window.location.href = 'blogin.html';
              </script>";
    } else {
        echo "<script>
                alert('Error during registration. Please try again.');
                window.location.href = 'donor-registration.html';
              </script>";
        // For your own debugging, you might want to log this error
        // error_log("Registration Error: " . $stmt_insert->error);
    }
    // Close the insert statement
    $stmt_insert->close();
}

// Close the check statement and the connection
$stmt->close();
$conn->close();
?>
