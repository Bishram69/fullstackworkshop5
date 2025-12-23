<?php include 'header.php'; ?>

<h2>Students List</h2>

<?php
if (file_exists("students.txt")) {
    $students = file("students.txt");
    foreach ($students as $student) {
        list($name, $email, $skills) = explode("|", $student);
        echo "<p><strong>Name:</strong> $name<br>";
        echo "<strong>Email:</strong> $email<br>";
        echo "<strong>Skills:</strong> ";
        print_r(explode(",", $skills));
        echo "</p><hr>";
    }
} else {
    echo "No students found.";
}
?>

<?php include 'footer.php'; ?>