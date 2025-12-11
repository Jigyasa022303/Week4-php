
<?php
//Qn1
echo"<h2>1) Basic Output & Conditional Logic</h2>";
echo "Your Name: Bunu Shrestha<br>";

echo "Today's Date: " . date("Y-m-d") . "<br>";

$hour = date("H");

if ($hour < 12) {
    echo "It is Morning";
} elseif ($hour < 18) {
    echo "It is Afternoon";
} else {
    echo "It is Evening";
}
echo "<br><br>";
//Qn2
echo'<h2>2) Temperature Decision Program</h2>';

$temp = 28;

if ($temp < 15) {
    echo "Cold";
} elseif ($temp <= 30) {
    echo "Warm";
} else {
    echo "Hot";
}
echo "<br><br>";
//Qn3
echo"<h2>3) Multiplication Table Generator</h2>";
echo'<form method="POST">
    Enter a number: <input type="number" name="num">
    <button type="submit">Generate</button>
</form>';

if (!empty($_POST['num'])) {
    $n = $_POST['num'];
    for ($i = 1; $i <= 10; $i++) {
        echo "$n x $i = " . ($n * $i) . "<br>";
    }
}
//Qn4
echo "<br><br>";
echo"<h2>4) Reverse String Without Built-in Functions</h2>";
echo'<form method="POST">
    Enter word: <input type="text" name="word">
    <button type="submit">Reverse</button>
</form>';

if (!empty($_POST['word'])) {
    $w = $_POST['word'];
    $rev = "";

    for ($i = strlen($w) - 1; $i >= 0; $i--) {
        $rev .= $w[$i];
    }
    echo "Reversed: $rev";
}
//Qn5
echo "<br><br>";
echo"h2>5) Count Vowels</h2>";
echo'<form method="POST">
    Enter sentence: <input type="text" name="txt">
    <button type="submit">Count</button>
</form>';

if (!empty($_POST['txt'])) {
    $text = strtolower($_POST['txt']);
    $count = 0;
    $vowels = ['a','e','i','o','u'];

    for ($i = 0; $i < strlen($text); $i++) {
        if (in_array($text[$i], $vowels)) {
            $count++;
        }
    }

    echo "Number of vowels: $count";
}
//Qn6
echo "<br><br>";
echo"<h2>6) User Info Preview</h2>";
echo'<form method="POST">
    Name: <input type="text" name="name"><br>
    Age: <input type="number" name="age"><br>
    Favorite Language: <input type="text" name="lang"><br>
    <button type="submit">Preview</button>
</form>';
if (!empty($_POST['name']) && !empty($_POST['age']) && !empty($_POST['lang'])) {
    echo "<h3>Preview:</h3>";
    echo "Name: " . $_POST['name'] . "<br>";
    echo "Age: " . $_POST['age'] . "<br>";
    echo "Language: " . $_POST['lang'];
}
//Qn7
echo "<br><br>";
echo"<h2>7) Basic Form Validation</h2>";
echo'<form method="POST">
    Full Name: <input type="text" name="fname"><br>
    Email: <input type="text" name="email"><br>
    <button type="submit">Submit</button>
</form>';
if ($_POST) {
    if (empty($_POST['fname']) || empty($_POST['email'])) {
        echo "<p style='color:red;'>All fields are required!</p>";
    } else {
        echo "<p style='color:green;'>All good!</p>";
    }
}
//Qn8
echo "<br><br>";
echo"<h2>8) Manual Email Format Check</h2>";

echo'<form method="POST">
    Email: <input type="text" name="email">
    <button type="submit">Check</button>
</form>';

if (!empty($_POST['email'])) {
    $e = $_POST['email'];

    if (strpos($e, "@") !== false && strpos($e, ".") !== false && strpos($e, "@") != 0) {
        echo "Email looks OK";
    } else {
        echo "Email format incorrect (basic check).";
    }
}
//Qn9
echo "<br><br>";
echo"<h2>9) Password Rule Validator</h2>";
echo'<form method="POST">
    Password: <input type="password" name="pass">
    <button type="submit">Validate</button>
</form>';

if (!empty($_POST['pass'])) {
    $p = $_POST['pass'];
    $errors = [];

    if (strlen($p) < 8) $errors[] = "Minimum 8 characters required.";
    if (!preg_match('/[0-9]/', $p)) $errors[] = "Must include a number.";
    if (!preg_match('/[^a-zA-Z0-9]/', $p)) $errors[] = "Must include a special character.";

    if (empty($errors)) {
        echo "<p style='color:green;'>Password is valid!</p>";
    } else {
        foreach ($errors as $e) echo "<p style='color:red;'>$e</p>";
    }
}

//Qn1o
echo "<br><br>";
echo"<h2>10) Simple Calculator</h2>";
echo'<form method="POST">
    Number 1: <input type="number" name="n1"><br>
    Number 2: <input type="number" name="n2"><br>
    Operation: 
    <select name="op">
        <option>add</option>
        <option>subtract</option>
        <option>multiply</option>
        <option>divide</option>
    </select>
    <button type="submit">Calculate</button>
</form>';

if ($_POST) {
    $a = $_POST['n1'];
    $b = $_POST['n2'];
    $op = $_POST['op'];

    switch ($op) {
        case "add": echo $a + $b; break;
        case "subtract": echo $a - $b; break;
        case "multiply": echo $a * $b; break;
        case "divide": echo $a / $b; break;
    }
}
//Q11
echo "<br><br>";
echo"<h2>11) Email Finder</h2>";
$users = [
  ["email" => "ram@gmail.com"],
  ["email" => "sita@gmail.com"],
  ["email" => "hari@gmail.com"]
];

$newEmail = "sita@gmail.com";
$found = false;

foreach ($users as $u) {
    if ($u["email"] == $newEmail) {
        $found = true;
        break;
    }
}

echo $found ? "Email already exists" : "Email available";

//Qn12
echo "<br><br>";
echo"<h2>12) JSON Reading</h2>";

$json = file_get_contents("products.json");
$data = json_decode($json, true);

foreach ($data as $p) {
    echo $p["name"] . " - " . $p["price"] . "<br>";
}

//Qn13
echo "<br><br>";
echo"<h2>13) Registration Preview</h2>";

echo'<form method="POST">
    Name: <input type="text" name="name"><br>
    Email: <input type="email" name="email"><br>
    Password: <input type="password" name="password"><br>
    Confirm Password: <input type="password" name="cpass"><br>
    <button type="submit">Preview</button>
</form>';

if ($_POST) {
    if (empty($_POST['name']) || empty($_POST['email']) ||
        empty($_POST['password']) || empty($_POST['cpass'])) {

        echo "<p style='color:red;'>All fields required!</p>";
    } elseif ($_POST['password'] !== $_POST['cpass']) {
        echo "<p style='color:red;'>Passwords do not match!</p>";
    } else {
        $pass = $_POST['password'];
        $strength = (strlen($pass) >= 8) ? "Strong" : "Weak";

        echo "<h3>Registration Preview:</h3>";
        echo "Name: ".$_POST['name']."<br>";
        echo "Email: ".$_POST['email']."<br>";
        echo "Password Strength: $strength";
    }
}

//Qn14
echo "<br><br>";
echo"<h2>14) Array to JSON</h2>";
$data = [
  "username" => "student123",
  "role" => "learner",
  "active" => true
];

echo json_encode($data);

//Qn15
echo "<br><br>";
echo"<h2>15) Random OTP</h2>";

echo rand(100000, 999999);

//Qn16
echo "<br><br>";

echo"<h2>16) Simple Login</h2>";

echo'<form method="POST">
    Username: <input type="text" name="user"><br>
    Password: <input type="password" name="pass"><br>
    <button type="submit">Login</button>
</form>';
if ($_POST) {
    if ($_POST['user'] == "admin" && $_POST['pass'] == "1234@admin") {
        echo "Welcome Admin";
    } else {
        echo "Invalid credentials";
    }
}



?>








