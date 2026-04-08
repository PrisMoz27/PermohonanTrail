<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}
require_once 'config.php';

$uid            = (int)$_SESSION['user_id'];
$fullname       = $_POST['fullname']         ?? '';
$ic_number      = $_POST['ic_number']        ?? '';
$agama          = $_POST['agama']            ?? '';
$jantina        = $_POST['jantina']          ?? '';
$bangsa         = $_POST['bangsa']           ?? '';
$daerah         = $_POST['daerah']           ?? '';
$alamat         = $_POST['alamat']           ?? '';
$no_tel         = $_POST['no_tel']           ?? '';
$no_bank        = $_POST['no_bank']          ?? '';
$jenis_bank     = $_POST['jenis_bank']       ?? '';
$pekerjaan_ibu  = $_POST['pekerjaan_ibu']    ?? '';
$pekerjaan_bapa = $_POST['pekerjaan_bapa']   ?? '';
$penjaga        = $_POST['penjaga']          ?? '';
$tanggungan     = (int)($_POST['tanggungan'] ?? 0);
$pendapatan     = (float)($_POST['pendapatan'] ?? 0);
$catatan        = $_POST['catatan']          ?? '';
$program        = $_POST['program']          ?? '';
$kursus         = $_POST['kursus']           ?? '';
$universiti     = $_POST['universiti']       ?? '';
$yuran          = (float)($_POST['yuran']    ?? 0);
$tempoh         = $_POST['tempoh_pengajian'] ?? '';
$reasons        = $_POST['reasons']          ?? '';

$stmt = $conn->prepare("INSERT INTO applications 
    (user_id, fullname, ic_number, agama, jantina, bangsa, daerah, alamat,
     no_tel, no_bank, jenis_bank, pekerjaan_ibu, pekerjaan_bapa, penjaga,
     tanggungan, pendapatan, catatan, program, kursus, universiti, yuran,
     tempoh_pengajian, reasons)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

if (!$stmt) {
    $_SESSION['active_tab'] = 'form';
    $_SESSION['alerts'][] = ['type' => 'error', 'message' => 'DB error: ' . $conn->error];
    header('Location: application.php');
    exit();
}

// i=uid, 13s, i=tanggungan, d=pendapatan, 4s=catatan/program/kursus/universiti, d=yuran, 2s=tempoh/reasons
$stmt->bind_param("isssssssssssssidssssdss",
    $uid, $fullname, $ic_number, $agama, $jantina, $bangsa, $daerah, $alamat,
    $no_tel, $no_bank, $jenis_bank, $pekerjaan_ibu, $pekerjaan_bapa, $penjaga,
    $tanggungan, $pendapatan, $catatan, $program, $kursus, $universiti, $yuran,
    $tempoh, $reasons
);

if ($stmt->execute()) {
    $_SESSION['pending_app_id'] = $conn->insert_id;
    $_SESSION['active_tab'] = 'documents';
    $_SESSION['alerts'][] = ['type' => 'success', 'message' => 'Application saved! Please upload your documents.'];
} else {
    $_SESSION['active_tab'] = 'form';
    $_SESSION['alerts'][] = ['type' => 'error', 'message' => 'Error: ' . $stmt->error];
}

$stmt->close();
header('Location: application.php');
exit();
?>
