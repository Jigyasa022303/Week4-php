<?php
// Initialize variables
$name = $email = "";
$errors = [];
$success_message = "";

// Form Submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Get input values
    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    $confirm_password = $_POST["confirm_password"];
    // Name validation
    if (empty($name)) {
        $errors['name'] = "Name is required.";
    }

    // Email validation
    if (empty($email)) {
        $errors['email'] = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Invalid email format.";
    }

    // Password validation
    if (empty($password)) {
        $errors['password'] = "Password is required.";
    } elseif (strlen($password) < 6) {
        $errors['password'] = "Password must be at least 6 characters.";
    } elseif (!preg_match('/[!@#$%^&*(),.?":{}|<>]/', $password)) {
        $errors['password'] = "Password must contain at least one special character.";
    }

    // Confirm password
    if ($password !== $confirm_password) {
        $errors['confirm_password'] = "Passwords do not match.";
    }

    
    // IF NO ERRORS → PROCESS DATA
    
    if (empty($errors)) {

        $file = "users.json";

        // Read JSON File
        if (!file_exists($file)) {
            $errors['file'] = "Error: users.json file missing!";
        } else {

            $json_data = file_get_contents($file);
            if ($json_data === false) {
                $errors['file'] = "Error reading users.json.";
            } else {

                $users = json_decode($json_data, true);

                if (!is_array($users)) {
                    $errors['file'] = "Error decoding JSON data.";
                } else {
                    // Hash password
                    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

                    // New user data
                    $new_user = [
                        "name" => $name,
                        "email" => $email,
                        "password" => $hashed_password
                    ];

                    // Add to array
                    $users[] = $new_user;

                    // Save back to JSON
                    if (file_put_contents($file, json_encode($users, JSON_PRETTY_PRINT))) {
                        $success_message = "Registration successful!";
                        $name = $email = ""; // clear form
                    } else {
                        $errors['file'] = "Error writing to users.json.";
                    }
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Registration</title>
    <style>
        .error { color: red; font-size: 14px; }
        .success { color: green; font-size: 16px; padding: 10px; }
        form { width: 350px; padding: 20px; border: 1px solid #ccc; }
        label { font-weight: bold; }
        input { width: 100%; margin-bottom: 10px; padding: 8px; }
    </style>
</head>
<body>

<h2>User Registration Form</h2>

<?php if ($success_message): ?>
    <div class="success"><?= $success_message ?></div>
<?php endif; ?>

<form action="" method="POST">

    <label>Name:</label>
    <input type="text" name="name" value="<?= $name ?>">
    <div class="error"><?= $errors['name'] ?? '' ?></div>

    <label>Email:</label>
    <input type="text" name="email" value="<?= $email ?>">
    <div class="error"><?= $errors['email'] ?? '' ?></div>

    <label>Password:</label>
    <input type="password" name="password">
    <div class="error"><?= $errors['password'] ?? '' ?></div>

    <label>Confirm Password:</label>
    <input type="password" name="confirm_password">
    <div class="error"><?= $errors['confirm_password'] ?? '' ?></div>

    <button type="submit">Register</button>
</form>

</body>
</html>
