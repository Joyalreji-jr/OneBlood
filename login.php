<?php
// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$database = "babout_db"; // Correct database name

// Connect to MySQL
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get email and password from form
$email = $_POST['email'];
$password_from_form = $_POST['password']; // Renamed to avoid confusion

// ---
// SECURE LOGIN PROCESS
// ---

// 1. Prepare the SQL statement to prevent SQL injection
// We select ONLY the user with the matching email.
$stmt = $conn->prepare("SELECT password FROM users WHERE email = ?");

// 2. Bind the email variable to the statement
// "s" means the variable is a string
$stmt->bind_param("s", $email);

// 3. Execute the statement
$stmt->execute();

// 4. Get the result
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    // Email was found, now fetch the user's data
    $row = $result->fetch_assoc();
    $hashed_password_from_db = $row['password'];

    // 5. Verify the password from the form against the hashed password from the database
    // This replaces the insecure MD5() check
    if (password_verify($password_from_form, $hashed_password_from_db)) {
        
        // ✅ Login successful!
        // Passwords match.
        
        // It's good practice to regenerate the session ID on login to prevent session fixation
        session_start();
        session_regenerate_id(true);
        
        // You can store user info in the session if needed
        $_SESSION['user_email'] = $email;
        
        header("Location: blindex.html");
        exit();

    } else {
        // ❌ Invalid credentials
        // Passwords do NOT match
        echo "<script>
                alert('Invalid Email or Password!');
                window.location.href = 'blogin.html';
              </script>";
    }

} else {
    // ❌ Invalid credentials
    // No user was found with that email address
    echo "<script>
            alert('Invalid Email or Password!');
            window.location.href = 'blogin.html';
          </script>";
}

// Close the statement and connection
$stmt->close();
$conn->close();
?>
