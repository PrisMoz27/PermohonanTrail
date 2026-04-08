<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}
require_once 'config.php';

$app_id = (int)($_POST['app_id'] ?? 0);
if (!$app_id) {
    $_SESSION['alerts'][] = ['type' => 'error', 'message' => 'Invalid application ID.'];
    header('Location: application.php');
    exit();
}

// Verify this application belongs to the logged-in user
$uid = $_SESSION['user_id'];
$check = $conn->query("SELECT id FROM applications WHERE id = $app_id AND user_id = $uid");
if ($check->num_rows === 0) {
    $_SESSION['alerts'][] = ['type' => 'error', 'message' => 'Unauthorized.'];
    header('Location: application.php');
    exit();
}

$upload_dir = 'uploads/' . $app_id . '/';
if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0755, true);
}

$doc_names = ['suratPermohonan','kadPengenalanPelajar','sijilLahirPelajar','suratTawaran',
              'suratPengesahanAktif','kadPengenalanIbuBapa','sijilLahirIbuBapa',
              'slipGajiIbuBapa','suratTidakBekerja','penyataBank'];

$allowed_types = ['application/pdf','image/jpeg','image/png','application/msword',
                  'application/vnd.openxmlformats-officedocument.wordprocessingml.document'];
$max_size = 5 * 1024 * 1024; // 5MB
$errors = [];

foreach ($doc_names as $doc) {
    if (!isset($_FILES[$doc]) || $_FILES[$doc]['error'] === UPLOAD_ERR_NO_FILE) continue;

    $file = $_FILES[$doc];
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $errors[] = "Error uploading $doc.";
        continue;
    }
    if ($file['size'] > $max_size) {
        $errors[] = "$doc exceeds 5MB limit.";
        continue;
    }
    if (!in_array($file['type'], $allowed_types)) {
        $errors[] = "$doc has an unsupported file type.";
        continue;
    }

    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $safe_name = $doc . '_' . time() . '.' . $ext;
    $dest = $upload_dir . $safe_name;

    if (move_uploaded_file($file['tmp_name'], $dest)) {
        $orig = $conn->real_escape_string($file['name']);
        $path = $conn->real_escape_string($dest);
        $dname = $conn->real_escape_string($doc);
        $conn->query("INSERT INTO documents (application_id, doc_name, original_name, file_path)
                      VALUES ($app_id, '$dname', '$orig', '$path')");
    } else {
        $errors[] = "Failed to save $doc.";
    }
}

if (empty($errors)) {
    $conn->query("UPDATE applications SET status = 'Complete - Under Review' WHERE id = $app_id");
    unset($_SESSION['pending_app_id']);
    $_SESSION['active_tab'] = 'mydata';
    $_SESSION['alerts'][] = ['type' => 'success', 'message' => 'All documents uploaded successfully! Your application is under review.'];
} else {
    $_SESSION['active_tab'] = 'documents';
    $_SESSION['alerts'][] = ['type' => 'error', 'message' => implode(' ', $errors)];
}

header('Location: application.php');
exit();
?>
