<?php

function formatName($name) {
    $name = trim($name);
    if (empty($name)) {
        throw new Exception("Name cannot be empty.");
    }
    return ucwords(strtolower($name));
}

function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

function cleanSkills($string) {
    $skills = explode(",", $string);
    return array_map("trim", $skills);
}

function saveStudent($name, $email, $skillsArray) {
    $skills = implode(",", $skillsArray);
    $data = "$name|$email|$skills" . PHP_EOL;

    if (!file_put_contents("students.txt", $data, FILE_APPEND)) {
        throw new Exception("Failed to save student data.");
    }
}

function uploadPortfolioFile($file) {
    if ($file["error"] !== 0) {
        throw new Exception("File upload error.");
    }

    $allowedTypes = ["application/pdf", "image/jpeg", "image/png"];
    if (!in_array($file["type"], $allowedTypes)) {
        throw new Exception("Invalid file type.");
    }

    if ($file["size"] > 2 * 1024 * 1024) {
        throw new Exception("File size exceeds 2MB.");
    }

    if (!is_dir("uploads")) {
        if (!mkdir("uploads")) {
            throw new Exception("Failed to create upload directory.");
        }
    }

    $ext = pathinfo($file["name"], PATHINFO_EXTENSION);
    $newName = "portfolio_" . time() . "." . $ext;

    if (!move_uploaded_file($file["tmp_name"], "uploads/" . $newName)) {
        throw new Exception("Failed to move uploaded file.");
    }

    return "File uploaded successfully as $newName";
}
