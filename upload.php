<?php include 'header.php'; ?>

<?php
function uploadPortfolioFile($file) {
    $allowed = ['pdf', 'jpg', 'png'];
    $maxSize = 2 * 1024 * 1024;

    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

    if (!in_array($ext, $allowed)) {
        throw new Exception("Invalid file type");
    }

    if ($file['size'] > $maxSize) {
        throw new Exception("File size exceeds 2MB");
    }

    if (!is_dir("uploads")) {
        mkdir("uploads");
    }

    $newName = "portfolio_" . time() . "." . $ext;
    move_uploaded_file($file['tmp_name'], "uploads/" . $newName);

    return $newName;
}

try {
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        uploadPortfolioFile($_FILES['portfolio']);
        echo "<p style='color:green;'>File uploaded successfully</p>";
    }
} catch (Exception $e) {
    echo "<p style='color:red;'>{$e->getMessage()}</p>";
}
?>

<form method="POST" enctype="multipart/form-data">
    <input type="file" name="portfolio" required>
    <button type="submit">Upload</button>
</form>

<?php include 'footer.php'; ?>