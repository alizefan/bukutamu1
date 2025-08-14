<?php
require __DIR__ . '/../db.php';

// Ambil data
$q = $conn->query("SELECT id, name, message, media_type, media_name, media_data, created_at 
                   FROM entries ORDER BY created_at DESC LIMIT 100");

$data = [];
while ($r = $q->fetch_assoc()) {
    if (!empty($r['media_data'])) {
        // Dapatkan ekstensi file
        $ext = strtolower(pathinfo($r['media_name'], PATHINFO_EXTENSION));

        // Tentukan MIME type sesuai jenis media
        if ($r['media_type'] === 'image') {
            $mime = 'image/' . ($ext ?: 'jpeg');
        } elseif ($r['media_type'] === 'video') {
            if (in_array($ext, ['mp4', 'm4v'])) {
                $mime = 'video/mp4';
            } elseif ($ext === 'webm') {
                $mime = 'video/webm';
            } elseif (in_array($ext, ['ogg', 'ogv'])) {
                $mime = 'video/ogg';
            } else {
                $mime = 'video/mp4'; // default
            }
        } elseif ($r['media_type'] === 'audio') {
            if ($ext === 'mp3') {
                $mime = 'audio/mpeg';
            } elseif ($ext === 'wav') {
                $mime = 'audio/wav';
            } elseif ($ext === 'ogg') {
                $mime = 'audio/ogg';
            } else {
                $mime = 'audio/mpeg'; // default
            }
        } else {
            $mime = 'application/octet-stream';
        }

        // Gabungkan prefix MIME + base64
        $r['media_data'] = "data:{$mime};base64," . base64_encode($r['media_data']);
    }

    $data[] = $r;
}

// Output JSON
header('Content-Type: application/json; charset=utf-8');
echo json_encode($data, JSON_UNESCAPED_UNICODE);
