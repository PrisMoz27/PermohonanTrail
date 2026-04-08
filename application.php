<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}
$name = $_SESSION['name'];
$alerts = $_SESSION['alerts'] ?? [];
$active_tab = $_SESSION['active_tab'] ?? 'form';
unset($_SESSION['alerts'], $_SESSION['active_tab']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TPNS Application Portal</title>
    <link rel="stylesheet" href="app_style.css">
</head>
<body>
<header>
    <div class="logo-area">
        <img src="Logo Yayasan.gif" alt="TPNS" onerror="this.style.display='none'">
        <span>TPNS Application Portal</span>
    </div>
    <div class="user-area">
        Welcome, <strong><?= htmlspecialchars($name) ?></strong>
        <a href="logout.php" class="logout-btn">Logout</a>
    </div>
</header>

<div class="container">
    <?php foreach ($alerts as $a): ?>
    <div class="alert <?= $a['type'] ?>"><?= htmlspecialchars($a['message']) ?></div>
    <?php endforeach; ?>

    <div class="tabs">
        <button class="tab <?= $active_tab === 'form' ? 'active' : '' ?>" onclick="switchTab('form')">📝 Application Form</button>
        <button class="tab <?= $active_tab === 'documents' ? 'active' : '' ?>" id="docTab" onclick="switchTab('documents')" <?= $active_tab !== 'documents' ? 'disabled' : '' ?>>📎 Upload Documents</button>
        <button class="tab <?= $active_tab === 'mydata' ? 'active' : '' ?>" onclick="switchTab('mydata')">📋 My Submissions</button>
    </div>

    <!-- APPLICATION FORM -->
    <div id="tab-form" class="tab-content <?= $active_tab === 'form' ? 'active' : '' ?>">
        <h2>Submit Your TPNS Application</h2>
        <form action="application_process.php" method="POST">

            <h3 class="section-title">👤 Personal Information</h3>
            <div class="form-row">
                <div class="form-group">
                    <label>Nama Penuh / Full Name *</label>
                    <input type="text" name="fullname" required>
                </div>
                <div class="form-group">
                    <label>No. IC *</label>
                    <input type="text" name="ic_number" placeholder="e.g., 051005-12-0838" required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Agama *</label>
                    <select name="agama" required>
                        <option value="">Select</option>
                        <option>Islam</option><option>Kristian</option><option>Buddha</option><option>Hindu</option><option>Lain-lain</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Jantina *</label>
                    <select name="jantina" required>
                        <option value="">Select</option>
                        <option value="L">Lelaki</option><option value="P">Perempuan</option>
                    </select>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Bangsa *</label>
                    <select name="bangsa" required>
                        <option value="">Select</option>
                        <option>BAJAU</option><option>KADAZAN</option><option>DUSUN</option><option>MURUT</option>
                        <option>MELAYU</option><option>CINA</option><option>INDIA</option><option>LAIN-LAIN</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Daerah *</label>
                    <select name="daerah" required>
                        <option value="">Select</option>
                        <option>KOTA KINABALU</option><option>SANDAKAN</option><option>TAWAU</option><option>LAHAD DATU</option>
                        <option>KENINGAU</option><option>KOTA BELUD</option><option>KUDAT</option><option>PAPAR</option>
                        <option>PENAMPANG</option><option>PUTATAN</option><option>RANAU</option><option>SEMPORNA</option>
                        <option>SIPITANG</option><option>TAMBUNAN</option><option>TUARAN</option>
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label>Alamat *</label>
                <textarea name="alamat" required></textarea>
            </div>

            <h3 class="section-title">📞 Contact Information</h3>
            <div class="form-row">
                <div class="form-group">
                    <label>No. Tel *</label>
                    <input type="tel" name="no_tel" placeholder="e.g., 017-8150025" required>
                </div>
                <div class="form-group">
                    <label>No. Bank *</label>
                    <input type="text" name="no_bank" required>
                </div>
            </div>
            <div class="form-group">
                <label>Jenis Bank *</label>
                <select name="jenis_bank" required>
                    <option value="">Select</option>
                    <option>RHB</option><option>MAYBANK</option><option>CIMB</option><option>PUBLIC BANK</option>
                    <option>HONG LEONG</option><option>AMBANK</option><option>BSN</option><option>BANK RAKYAT</option><option>LAIN-LAIN</option>
                </select>
            </div>

            <h3 class="section-title">👨‍👩‍👧‍👦 Family Information</h3>
            <div class="form-row">
                <div class="form-group">
                    <label>Pekerjaan Ibu *</label>
                    <input type="text" name="pekerjaan_ibu" required>
                </div>
                <div class="form-group">
                    <label>Pekerjaan Bapa *</label>
                    <input type="text" name="pekerjaan_bapa" required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Penjaga *</label>
                    <select name="penjaga" required>
                        <option value="">Select</option>
                        <option>IBU</option><option>BAPA</option><option>WALI</option><option>LAIN-LAIN</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Tanggungan *</label>
                    <input type="number" name="tanggungan" min="0" max="20" required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Pendapatan (RM) *</label>
                    <input type="number" name="pendapatan" step="0.01" required>
                </div>
                <div class="form-group">
                    <label>Catatan</label>
                    <input type="text" name="catatan">
                </div>
            </div>

            <h3 class="section-title">🎓 Education Information</h3>
            <div class="form-row">
                <div class="form-group">
                    <label>Program *</label>
                    <select name="program" required>
                        <option value="">Select</option>
                        <option>SIJIL</option><option>DIPLOMA</option><option>SARJANA MUDA</option><option>SARJANA</option><option>PHD</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Kursus *</label>
                    <input type="text" name="kursus" required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Universiti *</label>
                    <select name="universiti" required>
                        <option value="">Select</option>
                        <option>UMS</option><option>UiTM</option><option>UM</option><option>USM</option>
                        <option>UTM</option><option>UKM</option><option>UPM</option><option>LAIN-LAIN</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Yuran (RM) *</label>
                    <input type="number" name="yuran" step="0.01" required>
                </div>
            </div>
            <div class="form-group">
                <label>Tempoh Pengajian *</label>
                <input type="text" name="tempoh_pengajian" placeholder="e.g., SEPTEMBER 2025 - SEPTEMBER 2028" required>
            </div>

            <h3 class="section-title">📝 Sebab Permohonan</h3>
            <div class="form-group">
                <label>Sila nyatakan sebab permohonan pembiayaan TPNS *</label>
                <textarea name="reasons" style="min-height:120px" required></textarea>
            </div>

            <div class="btn-group">
                <button type="submit">💾 Submit Application</button>
                <button type="reset" class="btn-secondary">🔄 Reset</button>
            </div>
        </form>
    </div>

    <!-- DOCUMENT UPLOAD -->
    <div id="tab-documents" class="tab-content <?= $active_tab === 'documents' ? 'active' : '' ?>">
        <h2>Upload Required Documents</h2>
        <?php
        $app_id = $_SESSION['pending_app_id'] ?? null;
        if (!$app_id): ?>
        <div class="alert error">Please complete the application form first before uploading documents.</div>
        <?php else: ?>
        <form action="upload_process.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="app_id" value="<?= $app_id ?>">
            <?php
            $docs = [
                ['suratPermohonan', 'Surat Permohonan', 'Pastikan Ada Nombor Telefon Yang Boleh Dihubungi', true],
                ['kadPengenalanPelajar', 'Salinan Kad Pengenalan Pelajar', 'Copy of Student Identity Card', true],
                ['sijilLahirPelajar', 'Salinan Sijil Lahir Pelajar', 'Copy of Student Birth Certificate', true],
                ['suratTawaran', 'Surat Tawaran Pelajar', 'University Offer Letter', true],
                ['suratPengesahanAktif', 'Surat Pengesahan Masih Aktif Belajar', 'Letter of Confirmation Still Active Learning', true],
                ['kadPengenalanIbuBapa', 'Salinan Kad Pengenalan Ibu & Bapa', "Copy of Parents' Identity Cards", true],
                ['sijilLahirIbuBapa', 'Salinan Sijil Lahir Ibu & Bapa', "Copy of Parents' Birth Certificates", true],
                ['slipGajiIbuBapa', 'Salinan Slip Gaji Ibu & Bapa', "Copy of Parents' Salary Slips", true],
                ['suratTidakBekerja', 'Surat Pengesahan Tidak Bekerja', 'Optional - Only if parent is unemployed', false],
                ['penyataBank', 'Salinan Penyata Bank', 'Copy of Bank Statement', true],
            ];
            foreach ($docs as $i => [$name, $title, $desc, $required]): ?>
            <div class="doc-item">
                <h4><?= ($i+1) ?>. <?= $title ?></h4>
                <p><?= $desc ?></p>
                <input type="file" name="<?= $name ?>" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx" <?= $required ? 'required' : '' ?>>
                <?php if (!$required): ?><small>*Optional</small><?php endif; ?>
            </div>
            <?php endforeach; ?>
            <div class="btn-group">
                <button type="submit">📎 Upload All Documents</button>
            </div>
        </form>
        <?php endif; ?>
    </div>

    <!-- MY SUBMISSIONS -->
    <div id="tab-mydata" class="tab-content <?= $active_tab === 'mydata' ? 'active' : '' ?>">
        <h2>My Submissions</h2>
        <?php
        require_once 'config.php';
        $uid = $_SESSION['user_id'];
        $res = $conn->query("SELECT * FROM applications WHERE user_id = $uid ORDER BY submitted_at DESC");
        if ($res->num_rows === 0): ?>
        <div class="empty-state">
            <div style="font-size:64px">📭</div>
            <h3>No applications yet</h3>
            <p>You haven't submitted any TPNS applications yet.</p>
        </div>
        <?php else: ?>
        <table class="data-table">
            <thead>
                <tr><th>Name</th><th>University</th><th>Program</th><th>Status</th><th>Date</th></tr>
            </thead>
            <tbody>
            <?php while ($row = $res->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($row['fullname']) ?></td>
                    <td><?= htmlspecialchars($row['universiti']) ?></td>
                    <td><?= htmlspecialchars($row['program']) ?></td>
                    <td><span class="status-badge <?= $row['status'] === 'Complete' ? 'complete' : 'pending' ?>"><?= $row['status'] ?></span></td>
                    <td><?= $row['submitted_at'] ?></td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
</div>

<script>
function switchTab(name) {
    document.querySelectorAll('.tab-content').forEach(t => t.classList.remove('active'));
    document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
    document.getElementById('tab-' + name).classList.add('active');
    event.target.classList.add('active');
}
</script>
</body>
</html>
