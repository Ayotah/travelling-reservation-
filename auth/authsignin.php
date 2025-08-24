<?php
require "../conn/conn.php";
session_start();

$_email = $_password = "";
$_emailErr = $_passwordErr = "";

// Function to clean input
function test_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (empty($_POST["email"])) {
        $_emailErr = "Email is required";
    } else {
        $_email = test_input($_POST["email"]);
    }

    if (empty($_POST["password"])) {
        $_passwordErr = "Password is required";
    } else {
        $_password = test_input($_POST["password"]);
    }

    // Proceed only if no errors
    if (empty($_emailErr) && empty($_passwordErr)) {

        // Use prepared statements to avoid SQL injection
        $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->bind_param("s", $_email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();

            if (password_verify($_password, $row['password'])) {
                $_SESSION['user_id'] = $row['id'];
                $_SESSION['user_name'] = $row['name'];
                $_SESSION['user_email'] = $row['email'];

                header("Location: ../dashboard/dashboard.php");
                exit();
            } else {
                $_SESSION['error'] = "Invalid password";
                header("Location: ../signin.php");
                exit();
            }
        } else {
            $_SESSION['error'] = "Email not found";
            header("Location: ../signin.php");
            exit();
        }

        $stmt->close();
    } else {
        $_SESSION['error'] = "Please fill all required fields";
        header("Location: ../signin.php");
        exit();
    }
}

$conn->close();
?>
