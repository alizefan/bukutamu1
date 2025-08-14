<?php
require __DIR__ . '/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $message = $_POST['message'] ?? '';

    $media_type = null;
    $media_name = null;
    $media_data = null;

    if (isset($_FILES['media']) && $_FILES['media']['error'] === UPLOAD_ERR_OK) {
        $media_name = $_FILES['media']['name'];
        $media_data = file_get_contents($_FILES['media']['tmp_name']);
        $mime = mime_content_type($_FILES['media']['tmp_name']);

        if (strpos($mime, 'image/') === 0) {
            $media_type = 'image';
        } elseif (strpos($mime, 'video/') === 0) {
            $media_type = 'video';
        } elseif (strpos($mime, 'audio/') === 0) {
            $media_type = 'audio';
        }
    }

    $stmt = $conn->prepare("INSERT INTO entries (name, message, media_type, media_name, media_data) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $name, $message, $media_type, $media_name, $media_data);

    // Ubah ke BLOB supaya aman
    $stmt->send_long_data(4, $media_data);

   if ($stmt->execute()) {
    header("Location: index.php");
    exit;
} else {
    echo "Gagal: " . $stmt->error;
}

}
