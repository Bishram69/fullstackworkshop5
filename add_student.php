<?php include 'header.php'; ?>

<?php
function formatName($name) {
    return ucwords(trim($name));
}

function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

function cleanSkills($string) {
    return array_map('trim', explode(',', $string));
}

function saveStudent($name, $email, $skillsArray) {
    $data = $name . "|" . $email . "|" . implode(",", $skillsArray) . PHP_EOL;
    file_put_contents("students.txt", $data, FILE_APPEND);
}

try {
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $name = formatName($_POST['name']);
        $email = $_POST['email'];
        $skills = cleanSkills($_POST['skills']);

        if (empty($name) || empty($email) || empty($skills)) {
            throw new Exception("All fields are required");
        }

        if (!validateEmail($email)) {
            throw new Exception("Invalid email format");
        }

        saveStudent($name, $email, $skills);
        echo "<p style='color:green;'>Student added successfully</p>";
    }
} catch (Exception $e) {
    echo "<p style='color:red;'>{$e->getMessage()}</p>";
}
?>

<form method="POST">
    <h2>Add Student</h2>
    <input type="text" name="name" placeholder="Name"><br><br>
    <input type="email" name="email" placeholder="Email"><br><br>
    <input type="text" name="skills" placeholder="Skills (comma-separated)"><br><br>
    <button type="submit">Save</button>
</form>

<?php include 'footer.php'; ?>