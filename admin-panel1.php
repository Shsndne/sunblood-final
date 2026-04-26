<!DOCTYPE html>
<?php
session_start();
$con = mysqli_connect("localhost", "root", "12345", "myhmsdb", 3307);

// ── HAPUS FEEDBACK ──────────────────────────────────────
if (isset($_POST['hapus_feedback'])) {
    $fb_id = intval($_POST['hapus_feedback']);
    mysqli_query($con, "DELETE FROM feedback WHERE id=$fb_id");
    echo "<script>alert('Feedback berhasil dihapus!'); window.location.href='admin-panel1.php?tab=feedback';</script>";
    exit;
}

// ── TAMBAH RUMAH SAKIT ──────────────────────────────────────
if (isset($_POST['tambah_rs'])) {
    $nama    = mysqli_real_escape_string($con, trim($_POST['rs_nama']));
    $alamat  = mysqli_real_escape_string($con, trim($_POST['rs_alamat']));
    $telepon = mysqli_real_escape_string($con, trim($_POST['rs_telepon']));

    if ($nama !== '') {
        $result = mysqli_query($con, "INSERT INTO rumahsakit (nama, alamat, telepon) VALUES ('$nama','$alamat','$telepon')");
        if ($result) {
            $new_id = mysqli_insert_id($con);
            // Auto-insert 8 golongan darah default dengan jumlah 0
            $gol_default = ['A+','A-','B+','B-','AB+','AB-','O+','O-'];
            foreach ($gol_default as $g) {
                $gs = mysqli_real_escape_string($con, $g);
                mysqli_query($con, "INSERT INTO stokdarah (rs_id, golongan, jumlah) VALUES ($new_id,'$gs',0)");
            }
            echo "<script>alert('Rumah sakit berhasil ditambahkan!'); window.location.href='admin-panel1.php?tab=stok';</script>";
        } else {
            echo "<script>alert('Gagal menambahkan rumah sakit!');</script>";
        }
    } else {
        echo "<script>alert('Nama rumah sakit tidak boleh kosong!');</script>";
    }
    exit;
}

// ── HAPUS RUMAH SAKIT ───────────────────────────────────────
if (isset($_POST['hapus_rs'])) {
    $id = intval($_POST['rs_id']);
    // Hapus foto jika ada
    $row = mysqli_fetch_assoc(mysqli_query($con, "SELECT foto FROM rumahsakit WHERE id=$id"));
    if (!empty($row['foto']) && file_exists("uploads/stok/" . $row['foto'])) {
        unlink("uploads/stok/" . $row['foto']);
    }
    // stokdarah akan terhapus otomatis via ON DELETE CASCADE
    mysqli_query($con, "DELETE FROM rumahsakit WHERE id=$id");
    echo "<script>alert('Rumah sakit berhasil dihapus!'); window.location.href='admin-panel1.php?tab=stok';</script>";
    exit;
}

// ── TAMBAH GOLONGAN DARAH ───────────────────────────────────
if (isset($_POST['tambah_golongan'])) {
    $rs_id  = intval($_POST['rs_id']);
    $golongan = mysqli_real_escape_string($con, strtoupper(trim($_POST['golongan_baru'])));
    $jumlah   = intval($_POST['jumlah_baru']);

    if ($golongan !== '') {
        // Cek apakah sudah ada
        $cek = mysqli_fetch_assoc(mysqli_query($con, "SELECT id FROM stokdarah WHERE rs_id=$rs_id AND golongan='$golongan'"));
        if ($cek) {
            echo "<script>alert('Golongan darah $golongan sudah ada untuk RS ini!'); window.location.href='admin-panel1.php?tab=stok';</script>";
        } else {
            mysqli_query($con, "INSERT INTO stokdarah (rs_id, golongan, jumlah) VALUES ($rs_id,'$golongan',$jumlah)");
            echo "<script>alert('Golongan darah berhasil ditambahkan!'); window.location.href='admin-panel1.php?tab=stok';</script>";
        }
    }
    exit;
}

// ── HAPUS GOLONGAN DARAH ────────────────────────────────────
if (isset($_POST['hapus_golongan'])) {
    $stok_id = intval($_POST['stok_id']);
    mysqli_query($con, "DELETE FROM stokdarah WHERE id=$stok_id");
    echo "<script>alert('Golongan darah berhasil dihapus!'); window.location.href='admin-panel1.php?tab=stok';</script>";
    exit;
}

// ── UPDATE STOK ─────────────────────────────────────────────
if (isset($_POST['stok_update'])) {
    $id = intval($_POST['stok_id']);

    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === 0) {
        $upload_dir = "uploads/stok/";
        if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);
        $ext      = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
        $filename = "rs_" . $id . "_" . time() . "." . $ext;
        move_uploaded_file($_FILES['foto']['tmp_name'], $upload_dir . $filename);
        $fn = mysqli_real_escape_string($con, $filename);
        mysqli_query($con, "UPDATE rumahsakit SET foto='$fn' WHERE id=$id");
    }

    if (isset($_POST['jumlah']) && is_array($_POST['jumlah'])) {
        foreach ($_POST['jumlah'] as $stok_id_key => $val) {
            $sid = intval($stok_id_key);
            $v   = intval($val);
            mysqli_query($con, "UPDATE stokdarah SET jumlah=$v WHERE id=$sid AND rs_id=$id");
        }
    }
    echo "<script>alert('Stok berhasil diperbarui!'); window.location.href='admin-panel1.php?tab=stok';</script>";
    exit;
}

// ── HAPUS FOTO RS ───────────────────────────────────────────
if (isset($_POST['hapus_foto_rs'])) {
    $id  = intval($_POST['rs_id']);
    $row = mysqli_fetch_assoc(mysqli_query($con, "SELECT foto FROM rumahsakit WHERE id=$id"));
    if (!empty($row['foto']) && file_exists("uploads/stok/" . $row['foto'])) {
        unlink("uploads/stok/" . $row['foto']);
    }
    mysqli_query($con, "UPDATE rumahsakit SET foto=NULL WHERE id=$id");
    echo "<script>alert('Foto berhasil dihapus!'); window.location.href='admin-panel1.php?tab=stok';</script>";
    exit;
}

// ── HITUNG STATS ────────────────────────────────────────────
$total_rs   = mysqli_num_rows(mysqli_query($con, "SELECT id FROM rumahsakit"));
$res_stok   = mysqli_query($con, "SELECT SUM(jumlah) as total FROM stokdarah");
$total_stok = mysqli_fetch_assoc($res_stok)['total'] ?? 0;
$active_tab = isset($_GET['tab']) ? $_GET['tab'] : 'dashboard';
?>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Admin – Sunblood</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600&family=Bebas+Neue&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --bg:      #0c0c0f;
            --sidebar: #111116;
            --card:    #17171e;
            --card2:   #1e1e28;
            --border:  #252530;
            --border2: #2e2e3c;
            --accent:  #e8304a;
            --accent-s:rgba(232,48,74,0.12);
            --accent-g:rgba(232,48,74,0.28);
            --text:    #e8e8f0;
            --muted:   #6b6b80;
            --green:   #1ede8a;
            --amber:   #f5a623;
            --sw:      230px;
        }
        *, *::before, *::after { margin:0; padding:0; box-sizing:border-box; }

        body {
            font-family:'DM Sans',sans-serif;
            background:var(--bg);
            color:var(--text);
            display:flex;
            min-height:100vh;
        }

        /* ── SIDEBAR ─────────────────────────────────── */
        .sidebar {
            width:var(--sw);
            background:var(--sidebar);
            border-right:1px solid var(--border);
            display:flex; flex-direction:column;
            position:fixed; top:0;left:0;bottom:0; z-index:100;
        }
        .sidebar-logo {
            padding:26px 22px 20px;
            border-bottom:1px solid var(--border);
        }
        .logo-mark { display:flex;align-items:center;gap:10px;margin-bottom:4px; }
        .logo-drop {
            width:34px;height:34px;background:var(--accent);
            border-radius:50% 50% 50% 0;
            display:flex;align-items:center;justify-content:center;
            font-size:14px;flex-shrink:0;box-shadow:0 0 18px var(--accent-g);
        }
        .logo-text { font-family:'Bebas Neue',sans-serif;font-size:26px;letter-spacing:2px;color:#fff; }
        .logo-sub  { font-size:9px;font-weight:700;color:var(--muted);letter-spacing:2.5px;text-transform:uppercase;padding-left:44px; }
        .sidebar-nav { padding:20px 12px;flex:1; }
        .nav-label { font-size:9px;font-weight:700;letter-spacing:2px;color:var(--muted);text-transform:uppercase;padding:0 10px;margin-bottom:8px; }
        .nav-item {
            display:flex;align-items:center;gap:11px;
            padding:11px 12px;border-radius:10px;
            cursor:pointer;color:var(--muted);
            font-size:14px;font-weight:500;margin-bottom:3px;
            transition:background .15s,color .15s;
            text-decoration:none;position:relative;user-select:none;
        }
        .nav-item:hover { background:var(--card2);color:var(--text); }
        .nav-item.active { background:var(--accent-s);color:#fff; }
        .nav-item.active::before {
            content:'';position:absolute;
            left:0;top:22%;bottom:22%;
            width:3px;background:var(--accent);
            border-radius:0 3px 3px 0;
        }
        .nav-item.active .nav-icon { color:var(--accent); }
        .nav-icon { width:16px;text-align:center;font-size:13px; }
        .sidebar-footer { padding:14px 12px;border-top:1px solid var(--border); }
        .logout-btn {
            display:flex;align-items:center;gap:10px;
            padding:11px 12px;border-radius:10px;
            color:var(--muted);font-size:13px;font-weight:500;
            text-decoration:none;transition:background .15s,color .15s;
        }
        .logout-btn:hover { background:rgba(232,48,74,.08);color:var(--accent); }

        /* ── MAIN ────────────────────────────────────── */
        .main { margin-left:var(--sw);flex:1;display:flex;flex-direction:column;min-height:100vh; }
        .topbar {
            background:var(--sidebar);border-bottom:1px solid var(--border);
            padding:0 36px;height:62px;
            display:flex;align-items:center;justify-content:space-between;
            position:sticky;top:0;z-index:50;
        }
        .page-title { font-family:'Bebas Neue',sans-serif;font-size:22px;letter-spacing:2.5px;color:#fff; }
        .admin-chip {
            background:var(--card2);border:1px solid var(--border2);
            padding:7px 16px;border-radius:20px;
            font-size:12px;font-weight:600;color:var(--text);
            display:flex;align-items:center;gap:8px;
        }
        .status-dot { width:7px;height:7px;border-radius:50%;background:var(--green);box-shadow:0 0 6px var(--green); }
        .content { padding:36px;flex:1; }

        /* ── TABS ────────────────────────────────────── */
        .tab-pane { display:none; }
        .tab-pane.active { display:block;animation:fadeUp .22s ease; }
        @keyframes fadeUp { from{opacity:0;transform:translateY(8px)} to{opacity:1;transform:translateY(0)} }

        /* ── STAT CARDS ──────────────────────────────── */
        .stats-grid { display:grid;grid-template-columns:repeat(2,1fr);gap:20px;margin-bottom:36px;max-width:580px; }
        .stat-card { background:var(--card);border:1px solid var(--border2);border-radius:16px;padding:28px;transition:transform .2s; }
        .stat-card:hover { transform:translateY(-2px); }
        .stat-card.red   { border-top:3px solid var(--accent); }
        .stat-card.green { border-top:3px solid var(--green); }
        .stat-icon-wrap { width:44px;height:44px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:18px;margin-bottom:20px; }
        .stat-card.red   .stat-icon-wrap { background:var(--accent-s);color:var(--accent); }
        .stat-card.green .stat-icon-wrap { background:rgba(30,222,138,.1);color:var(--green); }
        .stat-label { font-size:11px;font-weight:700;color:var(--muted);letter-spacing:1.2px;text-transform:uppercase;margin-bottom:6px; }
        .stat-value { font-family:'Space Mono',monospace;font-size:36px;font-weight:700;color:#fff;line-height:1; }

        /* ── TYPOGRAPHY ──────────────────────────────── */
        .section-title { font-family:'Bebas Neue',sans-serif;font-size:18px;letter-spacing:2px;color:#fff;margin-bottom:16px; }

        /* ── SUMMARY ─────────────────────────────────── */
        .summary-box { background:var(--card);border:1px solid var(--border2);border-radius:16px;padding:8px 28px; }
        .summary-row { display:flex;align-items:center;justify-content:space-between;padding:14px 0;border-bottom:1px solid var(--border); }
        .summary-row:last-child { border-bottom:none; }
        .summary-key { font-size:13px;color:var(--muted);font-weight:500; }
        .summary-val { font-family:'Space Mono',monospace;font-size:14px;font-weight:700;color:#fff; }

        /* ── SECTION HEADER ──────────────────────────── */
        .section-header { display:flex;align-items:center;justify-content:space-between;margin-bottom:20px; }

        /* ── RS LIST ─────────────────────────────────── */
        .rs-list { display:flex;flex-direction:column;gap:24px; }
        .rs-card { background:var(--card);border:1px solid var(--border2);border-radius:16px;overflow:hidden; }

        .rs-layout {
            display:grid;
            grid-template-columns:260px 1fr;
            min-height:240px;
        }

        /* Foto kolom */
        .rs-foto-col { background:var(--card2);border-right:1px solid var(--border);display:flex;flex-direction:column; }
        .rs-foto-img { flex:1;overflow:hidden;min-height:170px; }
        .rs-foto-img img { width:100%;height:100%;object-fit:cover;display:block; }
        .rs-foto-empty { display:flex;flex-direction:column;align-items:center;justify-content:center;height:100%;color:var(--muted);gap:8px; }
        .rs-foto-empty i { font-size:30px;opacity:.2; }
        .rs-foto-empty span { font-size:11px; }
        .rs-foto-actions { padding:10px 12px;display:flex;gap:8px;flex-wrap:wrap;border-top:1px solid var(--border); }

        /* Darah kolom */
        .rs-darah-col { display:flex;flex-direction:column; }
        .rs-header { background:var(--card2);border-bottom:1px solid var(--border);padding:12px 20px;display:flex;align-items:center;justify-content:space-between;gap:10px; }
        .rs-header-left { display:flex;align-items:center;gap:10px; }
        .rs-name { font-family:'Bebas Neue',sans-serif;font-size:18px;letter-spacing:1.5px;color:#fff; }

        .rs-blood-grid { padding:16px 20px;display:grid;grid-template-columns:repeat(4,1fr);gap:10px;flex:1; }

        .blood-cell { background:var(--card2);border:1px solid var(--border);border-radius:12px;padding:12px 8px;text-align:center;position:relative; }
        .blood-cell-del {
            position:absolute;top:5px;right:5px;
            width:18px;height:18px;border-radius:5px;
            background:transparent;border:none;cursor:pointer;
            color:var(--muted);font-size:9px;
            display:flex;align-items:center;justify-content:center;
            transition:all .15s;opacity:0;
        }
        .blood-cell:hover .blood-cell-del { opacity:1; }
        .blood-cell-del:hover { background:rgba(232,48,74,.15);color:var(--accent); }
        .blood-type { font-family:'Bebas Neue',sans-serif;font-size:20px;letter-spacing:1px;color:#fff;margin-bottom:8px; }
        .blood-input {
            width:100%;background:var(--bg);border:1px solid var(--border2);border-radius:8px;
            padding:7px 6px;color:var(--text);
            font-family:'Space Mono',monospace;font-size:15px;font-weight:700;
            text-align:center;outline:none;transition:border-color .2s;
        }
        .blood-input:focus { border-color:var(--accent); }
        .blood-unit { margin-top:6px; }

        /* ── BADGE ───────────────────────────────────── */
        .badge { display:inline-flex;align-items:center;font-size:10px;font-weight:700;padding:3px 9px;border-radius:20px;letter-spacing:.5px; }
        .badge-green { background:rgba(30,222,138,.1);color:var(--green); }
        .badge-amber { background:rgba(245,166,35,.1);color:var(--amber); }
        .badge-red   { background:rgba(232,48,74,.12);color:#fc8181; }

        /* ── BUTTONS ─────────────────────────────────── */
        .btn {
            padding:9px 16px;border-radius:9px;border:none;cursor:pointer;
            font-family:'DM Sans',sans-serif;font-size:13px;font-weight:600;
            transition:all .18s;display:inline-flex;align-items:center;gap:6px;white-space:nowrap;
        }
        .btn-primary { background:var(--accent);color:#fff; }
        .btn-primary:hover { background:#c9283f;box-shadow:0 4px 14px var(--accent-g); }
        .btn-green { background:rgba(30,222,138,.15);color:var(--green);border:1px solid rgba(30,222,138,.25); }
        .btn-green:hover { background:rgba(30,222,138,.25); }
        .btn-ghost { background:var(--card2);color:var(--muted);border:1px solid var(--border2); }
        .btn-ghost:hover { color:var(--text); }
        .btn-danger { background:rgba(232,48,74,.08);color:var(--accent);border:1px solid rgba(232,48,74,.2); }
        .btn-danger:hover { background:rgba(232,48,74,.18); }
        .btn-sm { padding:7px 12px;font-size:12px; }

        /* ── FILE UPLOAD ─────────────────────────────── */
        .file-label {
            display:flex;align-items:center;gap:7px;
            background:var(--card);border:1px solid var(--border2);border-radius:9px;
            padding:7px 11px;cursor:pointer;font-size:12px;color:var(--muted);
            transition:all .18s;flex:1;overflow:hidden;
        }
        .file-label:hover { border-color:var(--accent);color:var(--text); }
        .file-label-text { overflow:hidden;text-overflow:ellipsis;white-space:nowrap;flex:1; }

        /* ── MODAL ───────────────────────────────────── */
        .modal-overlay {
            display:none;position:fixed;inset:0;
            background:rgba(0,0,0,.65);z-index:999;
            align-items:center;justify-content:center;
        }
        .modal-overlay.open { display:flex; }
        .modal {
            background:var(--card);border:1px solid var(--border2);border-radius:18px;
            padding:32px;width:100%;max-width:480px;
            animation:fadeUp .2s ease;position:relative;
        }
        .modal-title { font-family:'Bebas Neue',sans-serif;font-size:20px;letter-spacing:2px;color:#fff;margin-bottom:24px; }
        .modal-close {
            position:absolute;top:18px;right:18px;
            width:32px;height:32px;border-radius:8px;
            background:var(--card2);border:1px solid var(--border2);
            color:var(--muted);font-size:14px;cursor:pointer;
            display:flex;align-items:center;justify-content:center;
            transition:all .15s;
        }
        .modal-close:hover { color:var(--text);background:var(--border); }

        /* ── FORM ELEMENTS ───────────────────────────── */
        .form-group { margin-bottom:16px; }
        .form-label { display:block;font-size:11px;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:.8px;margin-bottom:6px; }
        .form-input, .form-select {
            width:100%;background:var(--card2);border:1px solid var(--border2);border-radius:9px;
            padding:10px 14px;color:var(--text);font-family:'DM Sans',sans-serif;font-size:13px;
            outline:none;transition:border-color .2s;
        }
        .form-input:focus, .form-select:focus { border-color:var(--accent); }
        .form-input::placeholder { color:var(--muted); }
        .form-select option { background:var(--card2); }
        .form-row { display:grid;grid-template-columns:1fr 1fr;gap:12px; }
        .form-actions { display:flex;gap:10px;justify-content:flex-end;margin-top:24px;padding-top:20px;border-top:1px solid var(--border); }

        /* ── TABLE ───────────────────────────────────── */
        .table-wrap { background:var(--card);border:1px solid var(--border2);border-radius:16px;overflow:hidden; }
        .table-wrap table { width:100%;border-collapse:collapse;font-size:13px; }
        .table-wrap thead tr { background:var(--card2);border-bottom:1px solid var(--border); }
        .table-wrap th { padding:13px 20px;text-align:left;font-size:10px;font-weight:700;letter-spacing:1.2px;text-transform:uppercase;color:var(--muted); }
        .table-wrap td { padding:14px 20px;border-bottom:1px solid var(--border);color:var(--text);vertical-align:top; }
        .table-wrap tr:last-child td { border-bottom:none; }
        .table-wrap tr:hover td { background:rgba(255,255,255,.015); }
        .td-msg { max-width:420px;line-height:1.55;color:var(--muted); }
        .empty-state { text-align:center;padding:52px 20px !important;color:var(--muted); }
        .empty-state i { display:block;font-size:32px;margin-bottom:12px;opacity:.18; }

        /* ── RS CARD FOOTER ──────────────────────────── */
        .rs-card-footer {
            padding:10px 14px;border-top:1px solid var(--border);
            background:var(--card2);display:flex;align-items:center;
            justify-content:space-between;gap:10px;flex-wrap:wrap;
        }
        .rs-footer-left { display:flex;gap:8px;flex-wrap:wrap; }
        .rs-footer-right { display:flex;gap:8px;flex-wrap:wrap; }
    </style>
</head>
<body>

<!-- ═══ SIDEBAR ═══ -->
<aside class="sidebar">
    <div class="sidebar-logo">
        <div class="logo-mark">
            <div class="logo-drop">🩸</div>
            <span class="logo-text">Sunblood</span>
        </div>
        <div class="logo-sub">Admin Panel</div>
    </div>
    <nav class="sidebar-nav">
        <div class="nav-label">Navigasi</div>
        <a class="nav-item<?php echo $active_tab==='dashboard'?' active':''; ?>"
           href="javascript:void(0)" onclick="showTab('dashboard',this);return false;">
            <i class="nav-icon fas fa-th-large"></i> Dashboard
        </a>
        <a class="nav-item<?php echo $active_tab==='stok'?' active':''; ?>"
           href="javascript:void(0)" onclick="showTab('stok',this);return false;">
            <i class="nav-icon fas fa-tint"></i> Kelola Stok Darah
        </a>
        <a class="nav-item<?php echo $active_tab==='feedback'?' active':''; ?>"
           href="javascript:void(0)" onclick="showTab('feedback',this);return false;">
            <i class="nav-icon fas fa-comment-dots"></i> Umpan Balik
        </a>
    </nav>
    <div class="sidebar-footer">
        <a class="logout-btn" href="logout1.php">
            <i class="fas fa-sign-out-alt"></i> Logout
        </a>
    </div>
</aside>

<!-- ═══ MAIN ═══ -->
<div class="main">

    <div class="topbar">
        <div class="page-title" id="topbar-title">
            <?php
            $titles=['dashboard'=>'Dashboard','stok'=>'Kelola Stok Darah','feedback'=>'Umpan Balik'];
            echo $titles[$active_tab] ?? 'Dashboard';
            ?>
        </div>
        <div class="admin-chip">
            <div class="status-dot"></div>
            Administrator
        </div>
    </div>

    <div class="content">

        <!-- ══════════════════════════════════════════
             DASHBOARD
        ══════════════════════════════════════════ -->
        <div class="tab-pane<?php echo $active_tab==='dashboard'?' active':''; ?>" id="tab-dashboard">
            <div class="stats-grid">
                <div class="stat-card red">
                    <div class="stat-icon-wrap"><i class="fas fa-hospital"></i></div>
                    <div class="stat-label">Total Rumah Sakit</div>
                    <div class="stat-value"><?php echo $total_rs; ?></div>
                </div>
                <div class="stat-card green">
                    <div class="stat-icon-wrap"><i class="fas fa-tint"></i></div>
                    <div class="stat-label">Total Kantong Darah</div>
                    <div class="stat-value"><?php echo $total_stok; ?></div>
                </div>
            </div>

            <div class="section-title">Ringkasan Sistem</div>
            <div class="summary-box">
                <div class="summary-row">
                    <span class="summary-key">Total Rumah Sakit Terdaftar</span>
                    <span class="summary-val"><?php echo $total_rs; ?></span>
                </div>
                <div class="summary-row">
                    <span class="summary-key">Total Kantong Darah (Semua Golongan)</span>
                    <span class="summary-val"><?php echo $total_stok; ?></span>
                </div>
                <?php
                $gol_all=['A+','A-','B+','B-','AB+','AB-','O+','O-'];
                foreach($gol_all as $gol){
                    $gs=mysqli_real_escape_string($con,$gol);
                    $r=mysqli_fetch_assoc(mysqli_query($con,"SELECT SUM(jumlah) as t FROM stokdarah WHERE golongan='$gs'"));
                    $t=$r['t']??0;
                    echo "<div class='summary-row'>
                            <span class='summary-key'>Golongan Darah $gol</span>
                            <span class='summary-val'>$t kantong</span>
                          </div>";
                }
                ?>
            </div>
        </div>

        <!-- ══════════════════════════════════════════
             KELOLA STOK DARAH
        ══════════════════════════════════════════ -->
        <div class="tab-pane<?php echo $active_tab==='stok'?' active':''; ?>" id="tab-stok">

            <div class="section-header">
                <div class="section-title" style="margin-bottom:0">Kelola Stok Darah</div>
                <button class="btn btn-green" onclick="openModal('modal-tambah-rs')">
                    <i class="fas fa-plus"></i> Tambah Rumah Sakit
                </button>
            </div>

            <div class="rs-list">
            <?php
            $rs_res = mysqli_query($con, "SELECT * FROM rumahsakit ORDER BY id ASC");

            if (mysqli_num_rows($rs_res) == 0) {
                echo "<div style='background:var(--card);border:1px solid var(--border2);border-radius:16px;
                        padding:52px;text-align:center;color:var(--muted);'>
                        <i class='fas fa-hospital' style='font-size:36px;opacity:.15;display:block;margin-bottom:14px;'></i>
                        Belum ada rumah sakit. Klik <strong style=\"color:var(--text)\">+ Tambah Rumah Sakit</strong> untuk memulai.
                      </div>";
            }

            while ($rs = mysqli_fetch_assoc($rs_res)):
                $rs_id   = $rs['id'];
                $rs_name = $rs['nama'];
                $foto_src = (!empty($rs['foto']) && file_exists("uploads/stok/" . $rs['foto']))
                            ? "uploads/stok/" . htmlspecialchars($rs['foto'])
                            : null;

                // Ambil semua stok golongan untuk RS ini (termasuk golongan kustom)
                $stok_rows = [];
                $sq = mysqli_query($con, "SELECT id, golongan, jumlah FROM stokdarah WHERE rs_id=$rs_id ORDER BY id ASC");
                while ($sr = mysqli_fetch_assoc($sq)) {
                    $stok_rows[] = $sr;
                }
            ?>

            <div class="rs-card">

                <!-- ── Form: simpan stok + foto ── -->
                <form method="post" action="admin-panel1.php" enctype="multipart/form-data">
                    <input type="hidden" name="stok_id" value="<?php echo $rs_id; ?>">
                    <div class="rs-layout">

                        <!-- Foto kiri -->
                        <div class="rs-foto-col">
                            <div class="rs-foto-img">
                                <?php if ($foto_src): ?>
                                    <img src="<?php echo $foto_src; ?>" alt="<?php echo htmlspecialchars($rs_name); ?>">
                                <?php else: ?>
                                    <div class="rs-foto-empty">
                                        <i class="fas fa-hospital-alt"></i>
                                        <span>Belum ada foto</span>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="rs-foto-actions">
                                <label class="file-label" for="foto_<?php echo $rs_id; ?>">
                                    <i class="fas fa-camera"></i>
                                    <span class="file-label-text" id="lbl-<?php echo $rs_id; ?>">Pilih foto...</span>
                                    <input type="file" name="foto" id="foto_<?php echo $rs_id; ?>"
                                           accept="image/*" style="display:none"
                                           onchange="document.getElementById('lbl-<?php echo $rs_id; ?>').textContent=this.files[0].name">
                                </label>
                                <button type="submit" name="stok_update" class="btn btn-primary btn-sm">
                                    <i class="fas fa-save"></i> Simpan
                                </button>
                            </div>
                        </div>

                        <!-- Grid golongan darah kanan -->
                        <div class="rs-darah-col">
                            <div class="rs-header">
                                <div class="rs-header-left">
                                    <i class="fas fa-hospital" style="color:var(--accent);font-size:13px;"></i>
                                    <span class="rs-name"><?php echo htmlspecialchars($rs_name); ?></span>
                                </div>
                            </div>
                            <div class="rs-blood-grid">
                                <?php foreach ($stok_rows as $sr):
                                    $stok_id_item = $sr['id'];
                                    $gol   = $sr['golongan'];
                                    $jumlah = $sr['jumlah'];
                                    $stc = $jumlah==0 ? 'badge-red' : ($jumlah<10 ? 'badge-amber' : 'badge-green');
                                    $stt = $jumlah==0 ? 'Habis'     : ($jumlah<10 ? 'Tipis'       : 'Aman');
                                ?>
                                <div class="blood-cell">
                                    <!-- Tombol hapus golongan (muncul saat hover) -->
                                    <button type="button"
                                            class="blood-cell-del"
                                            title="Hapus golongan <?php echo $gol; ?>"
                                            onclick="hapusGolongan(<?php echo $stok_id_item; ?>,'<?php echo htmlspecialchars($gol); ?>')">
                                        <i class="fas fa-times"></i>
                                    </button>
                                    <div class="blood-type"><?php echo htmlspecialchars($gol); ?></div>
                                    <input type="number"
                                           name="jumlah[<?php echo $stok_id_item; ?>]"
                                           class="blood-input"
                                           value="<?php echo $jumlah; ?>"
                                           min="0"
                                           oninput="updateBadge(this)">
                                    <div class="blood-unit">
                                        <span class="badge <?php echo $stc; ?>"><?php echo $stt; ?></span>
                                    </div>
                                </div>
                                <?php endforeach; ?>

                                <!-- Tombol + Golongan Darah -->
                                <div class="blood-cell" style="display:flex;align-items:center;justify-content:center;cursor:pointer;border-style:dashed;background:transparent;transition:all .18s;"
                                     onclick="openTambahGolongan(<?php echo $rs_id; ?>,'<?php echo htmlspecialchars($rs_name); ?>')"
                                     onmouseenter="this.style.borderColor='var(--accent)';this.style.background='var(--accent-s)'"
                                     onmouseleave="this.style.borderColor='';this.style.background='transparent'">
                                    <div style="text-align:center;color:var(--muted);pointer-events:none;">
                                        <i class="fas fa-plus" style="font-size:18px;display:block;margin-bottom:6px;"></i>
                                        <span style="font-size:10px;font-weight:700;letter-spacing:.5px;text-transform:uppercase;">Golongan</span>
                                    </div>
                                </div>

                            </div><!-- /rs-blood-grid -->
                        </div>

                    </div><!-- /rs-layout -->
                </form>

                <!-- ── Footer: hapus foto + hapus RS ── -->
                <div class="rs-card-footer">
                    <div class="rs-footer-left">
                        <?php if ($foto_src): ?>
                        <form method="post" action="admin-panel1.php" style="margin:0;">
                            <input type="hidden" name="rs_id" value="<?php echo $rs_id; ?>">
                            <input type="hidden" name="hapus_foto_rs" value="1">
                            <button type="submit" class="btn btn-ghost btn-sm"
                                    onclick="return confirm('Hapus foto rumah sakit ini?')">
                                <i class="fas fa-image"></i> Hapus Foto
                            </button>
                        </form>
                        <?php else: ?>
                            <span style="font-size:12px;color:var(--muted);padding:7px 0;">Belum ada foto terpasang</span>
                        <?php endif; ?>
                    </div>
                    <div class="rs-footer-right">
                        <form method="post" action="admin-panel1.php" style="margin:0;">
                            <input type="hidden" name="rs_id" value="<?php echo $rs_id; ?>">
                            <button type="submit" name="hapus_rs" class="btn btn-danger btn-sm"
                                    onclick="return confirm('Hapus rumah sakit <?php echo htmlspecialchars(addslashes($rs_name)); ?> dan semua datanya?')">
                                <i class="fas fa-trash"></i> Hapus RS
                            </button>
                        </form>
                    </div>
                </div>

            </div><!-- /rs-card -->
            <?php endwhile; ?>
            </div><!-- /rs-list -->
        </div><!-- /tab-stok -->

        <!-- ══════════════════════════════════════════
             UMPAN BALIK
        ══════════════════════════════════════════ -->
<!-- ══════════════════════════════════════════
     UMPAN BALIK
══════════════════════════════════════════ -->
<div class="tab-pane<?php echo $active_tab==='feedback'?' active':''; ?>" id="tab-feedback">
    <div class="section-header">
        <div class="section-title" style="margin-bottom:0">Umpan Balik Pelanggan</div>
        <div style="font-size:12px;color:var(--muted);">
            <?php
            $total_fb = mysqli_num_rows(mysqli_query($con, "SELECT id FROM feedback"));
            echo $total_fb . ' pesan masuk';
            ?>
        </div>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th style="width:50px">#</th>
                    <th>Pesan</th>
                    <th style="width:180px">Waktu</th>
                    <th style="width:80px">Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php
            $q = mysqli_query($con, "SELECT * FROM feedback ORDER BY created_at DESC");
            if ($q && mysqli_num_rows($q) > 0):
                $no = 1;
                while ($row = mysqli_fetch_assoc($q)):
            ?>
                <tr>
                    <td style="color:var(--muted);font-family:'Space Mono',monospace;font-size:12px;">
                        <?php echo $no++; ?>
                    </td>
                    <td class="td-msg"><?php echo htmlspecialchars($row['pesan']); ?></td>
                    <td style="color:var(--muted);font-size:12px;font-family:'Space Mono',monospace;">
                        <?php echo date('d M Y, H:i', strtotime($row['created_at'])); ?>
                    </td>
                    <td>
                        <form method="post" action="admin-panel1.php" style="margin:0;">
                            <input type="hidden" name="hapus_feedback" value="<?php echo $row['id']; ?>">
                            <button type="submit" class="btn btn-danger btn-sm"
                                    onclick="return confirm('Hapus feedback ini?')">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
            <?php
                endwhile;
            else:
            ?>
                <tr>
                    <td colspan="4" class="empty-state">
                        <i class="fas fa-inbox"></i>
                        Belum ada umpan balik dari pelanggan
                    </td>
                </tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<!-- ═══════════════════════════════════════════════════════
     MODAL: TAMBAH RUMAH SAKIT
═══════════════════════════════════════════════════════ -->
<div class="modal-overlay" id="modal-tambah-rs">
    <div class="modal">
        <button class="modal-close" onclick="closeModal('modal-tambah-rs')">
            <i class="fas fa-times"></i>
        </button>
        <div class="modal-title">Tambah Rumah Sakit</div>
        <form method="post" action="admin-panel1.php">
            <div class="form-group">
                <label class="form-label">Nama Rumah Sakit <span style="color:var(--accent)">*</span></label>
                <input type="text" name="rs_nama" class="form-input" placeholder="Contoh: RSUP Dr. Kariadi" required>
            </div>
            <div class="form-group">
                <label class="form-label">Alamat</label>
                <input type="text" name="rs_alamat" class="form-input" placeholder="Jl. ...">
            </div>
            <div class="form-group">
                <label class="form-label">Telepon</label>
                <input type="text" name="rs_telepon" class="form-input" placeholder="024-...">
            </div>
            <div style="background:var(--card2);border:1px solid var(--border2);border-radius:10px;padding:12px 16px;margin-bottom:4px;">
                <div style="font-size:11px;font-weight:700;color:var(--muted);letter-spacing:.8px;text-transform:uppercase;margin-bottom:6px;">
                    <i class="fas fa-info-circle" style="margin-right:4px;"></i> Info
                </div>
                <div style="font-size:12px;color:var(--muted);line-height:1.6;">
                    Setelah rumah sakit ditambahkan, 8 golongan darah standar (A+, A–, B+, B–, AB+, AB–, O+, O–) akan otomatis dibuat dengan jumlah 0.
                </div>
            </div>
            <div class="form-actions">
                <button type="button" class="btn btn-ghost" onclick="closeModal('modal-tambah-rs')">Batal</button>
                <button type="submit" name="tambah_rs" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Tambah RS
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ═══════════════════════════════════════════════════════
     MODAL: TAMBAH GOLONGAN DARAH
═══════════════════════════════════════════════════════ -->
<div class="modal-overlay" id="modal-tambah-golongan">
    <div class="modal">
        <button class="modal-close" onclick="closeModal('modal-tambah-golongan')">
            <i class="fas fa-times"></i>
        </button>
        <div class="modal-title">Tambah Golongan Darah</div>
        <div style="font-size:13px;color:var(--muted);margin-bottom:20px;">
            Rumah sakit: <strong style="color:var(--text)" id="modal-gol-rs-name">–</strong>
        </div>
        <form method="post" action="admin-panel1.php">
            <input type="hidden" name="rs_id" id="modal-gol-rs-id" value="">
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Golongan Darah <span style="color:var(--accent)">*</span></label>
                    <select name="golongan_baru" class="form-select" required>
                        <option value="" disabled selected>Pilih...</option>
                        <optgroup label="Standar">
                            <option value="A+">A+</option>
                            <option value="A-">A-</option>
                            <option value="B+">B+</option>
                            <option value="B-">B-</option>
                            <option value="AB+">AB+</option>
                            <option value="AB-">AB-</option>
                            <option value="O+">O+</option>
                            <option value="O-">O-</option>
                        </optgroup>
                        <optgroup label="Kustom">
                            <option value="custom">— Ketik sendiri —</option>
                        </optgroup>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Jumlah Awal (Kantong)</label>
                    <input type="number" name="jumlah_baru" class="form-input" value="0" min="0" placeholder="0">
                </div>
            </div>
            <div class="form-group" id="custom-gol-wrap" style="display:none;">
                <label class="form-label">Nama Golongan Kustom</label>
                <input type="text" id="custom-gol-input" class="form-input" placeholder="Contoh: Bombay, A2, dsb." maxlength="10">
            </div>
            <div class="form-actions">
                <button type="button" class="btn btn-ghost" onclick="closeModal('modal-tambah-golongan')">Batal</button>
                <button type="submit" name="tambah_golongan" class="btn btn-primary" onclick="return handleTambahGol(this)">
                    <i class="fas fa-plus"></i> Tambah
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Form tersembunyi untuk hapus golongan -->
<form method="post" action="admin-panel1.php" id="form-hapus-golongan" style="display:none;">
    <input type="hidden" name="stok_id"       id="hg-stok-id"  value="">
    <input type="hidden" name="hapus_golongan" value="1">
</form>


<script>
/* ── Tab switching ─────────────────────────────────── */
function showTab(name, el) {
    var panes = document.querySelectorAll('.tab-pane');
    for (var i = 0; i < panes.length; i++) panes[i].classList.remove('active');
    var navs = document.querySelectorAll('.nav-item');
    for (var i = 0; i < navs.length; i++) navs[i].classList.remove('active');
    var pane = document.getElementById('tab-' + name);
    if (pane) pane.classList.add('active');
    el.classList.add('active');
    var titles = { dashboard:'Dashboard', stok:'Kelola Stok Darah', feedback:'Umpan Balik' };
    var t = document.getElementById('topbar-title');
    if (t) t.textContent = titles[name] || '';
}

/* ── Modal ─────────────────────────────────────────── */
function openModal(id) {
    var m = document.getElementById(id);
    if (m) m.classList.add('open');
}
function closeModal(id) {
    var m = document.getElementById(id);
    if (m) m.classList.remove('open');
}
// Tutup modal klik di luar
document.addEventListener('click', function(e) {
    if (e.target.classList.contains('modal-overlay')) {
        e.target.classList.remove('open');
    }
});

/* ── Tambah Golongan ───────────────────────────────── */
function openTambahGolongan(rsId, rsName) {
    document.getElementById('modal-gol-rs-id').value   = rsId;
    document.getElementById('modal-gol-rs-name').textContent = rsName;
    // Reset form
    var sel = document.querySelector('#modal-tambah-golongan select[name="golongan_baru"]');
    if (sel) sel.value = '';
    document.getElementById('custom-gol-wrap').style.display = 'none';
    var ci = document.getElementById('custom-gol-input');
    if (ci) ci.value = '';
    openModal('modal-tambah-golongan');
}

// Tampilkan input kustom saat pilih "Ketik sendiri"
var golSelect = document.querySelector('#modal-tambah-golongan select[name="golongan_baru"]');
if (golSelect) {
    golSelect.addEventListener('change', function() {
        var wrap = document.getElementById('custom-gol-wrap');
        wrap.style.display = this.value === 'custom' ? 'block' : 'none';
    });
}

// Sebelum submit: ganti value select jika custom
function handleTambahGol(btn) {
    var sel = document.querySelector('#modal-tambah-golongan select[name="golongan_baru"]');
    if (sel && sel.value === 'custom') {
        var ci = document.getElementById('custom-gol-input');
        if (!ci || ci.value.trim() === '') {
            alert('Masukkan nama golongan kustom!');
            return false;
        }
        sel.innerHTML += '<option value="' + ci.value.trim() + '" selected>' + ci.value.trim() + '</option>';
        sel.value = ci.value.trim();
    }
    return true;
}

/* ── Hapus Golongan ────────────────────────────────── */
function hapusGolongan(stokId, namaGol) {
    if (confirm('Hapus golongan darah ' + namaGol + ' dari RS ini?')) {
        document.getElementById('hg-stok-id').value = stokId;
        document.getElementById('form-hapus-golongan').submit();
    }
}

/* ── Live badge ────────────────────────────────────── */
function updateBadge(input) {
    var val  = parseInt(input.value) || 0;
    var cell = input.closest ? input.closest('.blood-cell') : null;
    if (!cell) return;
    var badge = cell.querySelector('.badge');
    if (!badge) return;
    badge.className = 'badge';
    if (val === 0)       { badge.classList.add('badge-red');   badge.textContent = 'Habis'; }
    else if (val < 10)   { badge.classList.add('badge-amber'); badge.textContent = 'Tipis'; }
    else                 { badge.classList.add('badge-green'); badge.textContent = 'Aman';  }
}
</script>

</body>
</html>