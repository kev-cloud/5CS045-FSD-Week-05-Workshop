<?php
include "header.php";

if (!file_exists("students.txt")) {
    echo "<p>No student records found.</p>";
    include "footer.php";
    exit;
}

$students = file("students.txt", FILE_IGNORE_NEW_LINES);

echo "<h2>Student List</h2>";

foreach ($students as $student) {
    list($name, $email, $skills) = explode("|", $student);
    $skillsArray = explode(",", $skills);

    echo "<p><strong>Name:</strong> $name</p>";
    echo "<p><strong>Email:</strong> $email</p>";
    echo "<p><strong>Skills:</strong></p>";
    echo "<ul>";
    foreach ($skillsArray as $skill) {
        echo "<li>" . htmlspecialchars($skill) . "</li>";
    }
    echo "</ul><hr>";
}

include "footer.php";
