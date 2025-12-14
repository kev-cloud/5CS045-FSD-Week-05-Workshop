s<?php
include "header.php";
require "functions.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    try {
        $message = uploadPortfolioFile($_FILES["portfolio"]);
    } catch (Exception $e) {
        $message = "Error: " . $e->getMessage();
    }
}
?>

<h2>Upload Portfolio File</h2>

<form method="post" enctype="multipart/form-data">
    Select file:
    <input type="file" name="portfolio" required><br><br>
    <button type="submit">Upload</button>
</form>

<p><?= htmlspecialchars($message) ?></p>

<?php include "footer.php"; ?>
