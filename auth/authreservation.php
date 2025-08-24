<?php
// Connecting to the database
require "../conn/conn.php";

// Start session if needed (optional for handling errors or user data)
// session_start(); 

// Defining initial values
$place = $date = $members = "";
$placeErr = $dateErr = $membersErr = "";

// Function to sanitize user input
function test_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// Only handle form submission via POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Validate 'place'
    if (empty($_POST["place"])) {
        $placeErr = "Place is required";
    } else {
        $place = test_input($_POST["place"]);
    }

    // Validate 'date'
    if (empty($_POST["date"])) {
        $dateErr = "Date is required";
    } else {
        $date = test_input($_POST["date"]);
    }

    // Validate 'members'
    if (empty($_POST["members"])) {
        $membersErr = "Number of members is required";
    } else {
        $members = test_input($_POST["members"]);

        // Check if members is a valid integer
        if (!filter_var($members, FILTER_VALIDATE_INT)) {
            $membersErr = "Members must be a valid number";
        }
    }

    // Proceed only if there are no validation errors
    if (empty($placeErr) && empty($dateErr) && empty($membersErr)) {
        // Prepare the SQL insert statement
        $stmt = $conn->prepare("INSERT INTO reservation (place, date, members) VALUES (?, ?, ?)");
        $stmt->bind_param("ssi", $place, $date, $members);

        if ($stmt->execute()) {
            // Redirect on success
            header("Location: ../success.php");
            exit();
        } else {
            // Display DB error
            echo "Failed to submit data: " . $stmt->error;
        }

        // Close statement
        $stmt->close();
    } else {
        // Optionally display validation errors (this is basic text output)
        echo "<p style='color:red;'>Please correct the following errors:</p>";
        if (!empty($placeErr)) echo "<p>$placeErr</p>";
        if (!empty($dateErr)) echo "<p>$dateErr</p>";
        if (!empty($membersErr)) echo "<p>$membersErr</p>";
    }
}

// Close DB connection
$conn->close();
?>
