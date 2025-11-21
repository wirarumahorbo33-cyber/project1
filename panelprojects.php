<?php
session_start();
require "config.php"; // koneksi database

// ==============================
// CEK LOGIN
// ==============================
if (!isset($_SESSION["login"]) || !isset($_SESSION["login"]["account_id"])) {
    header("Location: login.php");
    exit;
}

// ==============================
// PROSES FORM TAMBAH PROJECT
// ==============================
if (isset($_POST["submit"])) {

    $judul      = $_POST["judul"];
    $durasi     = $_POST["durasi"];
    $tanggal    = $_POST["tanggal"];
    $tipe       = $_POST["tipe"];
    $link       = $_POST["link"];
    $deskripsi  = $_POST["deskripsi"];

    // upload gambar
    $fileName   = $_FILES["gambar"]["name"];
    $tmpName    = $_FILES["gambar"]["tmp_name"];

    // folder penyimpanan
    $folder = "uploads/projects/" . $fileName;

    move_uploaded_file($tmpName, $folder);

    // simpan database
    $query = mysqli_query($conn, "INSERT INTO tbl_projects 
        (gambar, judul, durasi, tanggal, tipe, link, deskripsi) 
        VALUES 
        ('$fileName', '$judul', '$durasi', '$tanggal', '$tipe', '$link', '$deskripsi')
    ");

    if ($query) {
        echo "<script>alert('Project berhasil ditambahkan');</script>";
    } else {
        echo "<script>alert('Gagal menambah project');</script>";
    }
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Rumboy — Admin Panel (Projects)</title>

  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;800&display=swap" rel="stylesheet">

  <style>
    /* ==================================  
       CSS TETAP (sama dengan HTML awal)
       ================================== */

    :root{
      --sidebar-bg: #6A00FF;
      --main-bg: #3C0099;
      --card-bg: #6A00FF;
      --input-bg: #0A0A0A;
      --accent: #8A2FFF;
      --muted-white: rgba(255,255,255,0.85);
    }

    *{ box-sizing:border-box }
    html,body{
      margin:0;
      height:100%;
      font-family:"Montserrat",sans-serif;
      background:var(--main-bg);
      color:var(--muted-white);
    }

    .frame{
      width:100%;
      min-height:100vh;
      display:flex;
      overflow:hidden;
    }

    .sidebar{
      width:280px; 
      background:var(--sidebar-bg);
      padding:32px 28px;
      display:flex;
      flex-direction:column;
      align-items:flex-start;
    }

    .logo{
      display:flex;
      justify-content:center;
      width:100%;
      margin-bottom:20px;
    }

    .logo img{
      width:70px;
      height:70px;
      object-fit:contain;
    }

    .admin-title{
      margin-top:5px;
      font-weight:700;
      letter-spacing:1px;
      font-size:15px;
      color:#fff;
      text-transform:uppercase;
      text-align:center;
      width:100%;
    }

    .divider{
      width:100%;
      height:2px;
      background:rgba(255,255,255,0.25);
      margin:14px 0 12px 0;
    }

    .nav{
      width:100%;
      display:flex;
      flex-direction:column;
      gap:10px;
    }

    .nav a{
      width:100%;
      padding:10px 14px;
      color:#fff;
      text-decoration:none;
      border-radius:8px;
      font-weight:500;
      font-size:15px;
      transition:.25s;
    }

    .nav a:hover{ background:rgba(0,0,0,0.18); }
    .nav a.active{ background:rgba(0,0,0,0.30); font-weight:700; }

    .main{
      flex:1;
      background:var(--main-bg);
      padding:40px 50px;
      display:flex;
      flex-direction:column;
    }

    .main h1{
      margin:0;
      font-size:18px;
      font-weight:800;
      text-transform:uppercase;
      letter-spacing:1px;
    }

    .mini-pill{
      width:18px;
      height:4px;
      background:rgba(255,255,255,0.25);
      border-radius:3px;
      margin-top:8px;
    }

    .card{
      margin-top:18px;
      background:var(--card-bg);
      padding:26px;
      border-radius:10px;
      width:900px;
      max-width:100%;
    }

    .file-row{
      display:flex;
      gap:14px;
      align-items:center;
    }

    .file-btn{
      min-width:120px;
      padding:10px 12px;
      border-radius:6px;
      background:rgba(0,0,0,0.25);
      color:#fff;
      font-weight:600;
      border:none;
      cursor:pointer;
    }

    .file-input{
      flex:1;
      padding:10px 12px;
      background:var(--input-bg);
      border:none;
      border-radius:6px;
      color:#bfbfbf;
      font-size:13px;
    }

    .row{
      display:flex;
      gap:16px;
      margin-top:12px;
    }

    .half{ width:50%; }
    .full{ width:100%; }

    input[type="text"], textarea{
      width:100%;
      padding:12px;
      background:var(--input-bg);
      border-radius:6px;
      border:none;
      color:#fff;
      margin-top:10px;
    }

    textarea{ min-height:80px; }

    .btn{
      width:100%;
      background:var(--accent);
      padding:10px 14px;
      border:none;
      border-radius:6px;
      margin-top:14px;
      color:#fff;
      font-weight:700;
      cursor:pointer;
    }

    .table-head{
      margin-top:25px;
      width:900px;
      max-width:100%;
      display:grid;
      grid-template-columns:2fr 1fr 1.3fr .8fr;
      background:var(--card-bg);
      padding:12px;
      border-radius:6px;
      font-size:14px;
      font-weight:600;
      color:#fff;
    }
  </style>
</head>

<body>
  <div class="frame">

    <!-- SIDEBAR -->
    <aside class="sidebar">
      <div class="logo">
        <img src="ASSETS/logo.png" alt="logo">
      </div>

      <div class="admin-title">Admin Panel</div>
      <div class="divider"></div>

      <nav class="nav">
        <a href="paneleditdatadiri.php">Data Diri</a>
        <a href="panelprojects.php" class="active">Projects</a>
        <a href="panelcertificates.php">Certificates</a>
        <a href="panelsharing.php">Sharing</a>
        <a href="logout.php">Logout</a>
      </nav>
    </aside>

    <!-- MAIN -->
    <main class="main">
      <h1>PROJECTS</h1>
      <div class="mini-pill"></div>

      <section class="card">

        <form action="" method="POST" enctype="multipart/form-data">

          <div class="file-row">
            <button type="button" class="file-btn" id="fakeBtn">pilih file</button>
            <input type="file" name="gambar" id="realFile" hidden>
            <input type="text" id="fileText" class="file-input" value="Tidak ada file yang dipilih" readonly>
          </div>

          <div class="row">
            <div class="half"><input type="text" name="judul" placeholder="Judul project"></div>
            <div class="half"><input type="text" name="durasi" placeholder="Durasi (mis. 1 bulan)"></div>
          </div>

          <div class="row">
            <div class="half"><input type="text" name="tanggal" placeholder="hh/bb/tttt"></div>
            <div class="half"><input type="text" name="tipe" placeholder="Kolaborasi/tim/mandiri"></div>
          </div>

          <div class="row">
            <div class="full"><input type="text" name="link" placeholder="Link project"></div>
          </div>

          <div class="row">
            <div class="full"><textarea name="deskripsi" placeholder="Deskripsi project"></textarea></div>
          </div>

          <button type="submit" name="submit" class="btn">Tambah project</button>
        </form>

      </section>

      <div class="table-head">
        <div>Gambar</div>
        <div>Judul</div>
        <div>Deskripsi</div>
        <div style="text-align:center;">Aksi</div>
      </div>
    </main>

  </div>

  <!-- SCRIPT -->
  <script>
    const realFile = document.getElementById("realFile");
    const fakeBtn  = document.getElementById("fakeBtn");
    const fileText = document.getElementById("fileText");

    fakeBtn.addEventListener("click", () => realFile.click());

    realFile.addEventListener("change", () => {
      fileText.value = realFile.files.length
        ? realFile.files[0].name
        : "Tidak ada file yang dipilih";
    });
  </script>

</body>
</html>
