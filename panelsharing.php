<?php
session_start();
require "config.php"; // file koneksi database

// ==============================
// CEK LOGIN
// ==============================
if (!isset($_SESSION["login"]) || !isset($_SESSION["login"]["account_id"])) {
    header("Location: login.php");
    exit;
}

// ==============================
// PROSES INPUT SHARING
// ==============================
if (isset($_POST["submit"])) {

    $judul      = $_POST["judul"];
    $deskripsi  = $_POST["deskripsi"];

    // upload gambar
    $fileName = $_FILES["gambar"]["name"];
    $tmpName  = $_FILES["gambar"]["tmp_name"];

    // folder upload
    $folder = "uploads/sharing/" . $fileName;

    move_uploaded_file($tmpName, $folder);

    // simpan database
    $query = mysqli_query($conn, "INSERT INTO tbl_sharing (gambar, judul, deskripsi)
                                  VALUES ('$fileName', '$judul', '$deskripsi')");

    if ($query) {
        echo "<script>alert('Konten sharing berhasil ditambahkan!');</script>";
    } else {
        echo "<script>alert('Gagal menambah konten sharing');</script>";
    }
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Rumboy — Admin Panel (Sharing)</title>

  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;800&display=swap" rel="stylesheet">

  <style>
    /* ============ CSS TETAP DARI HTML ANDA ============ */
    :root{
      --sidebar-bg: #6A00FF;
      --main-bg: #3C0099;
      --card-bg: #6A00FF;
      --table-bg: #6A00FF;
      --input-bg: rgba(0,0,0,0.9);
      --accent: #A85AFF;
      --text-light: #ffffff;
    }

    *{box-sizing:border-box}
    html,body{
      height:100%;
      margin:0;
      font-family:"Montserrat",sans-serif;
      background:white;
      color:var(--text-light);
    }

    .frame{
      width:100%;
      height:620px;
      margin:0 auto;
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
      align-items:center;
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
      color:var(--text-light);
      text-transform:uppercase;
      width:100%;
      text-align:center;
    }

    .divider{
      width:100%;
      height:2px;
      background:rgba(255,255,255,0.25);
      margin:14px 0 12px 0;
    }

    .nav{
      display:flex;
      flex-direction:column;
      gap:10px;
      width:100%;
    }

    .nav a{
      width:100%;
      padding:10px 14px;
      border-radius:8px;
      color:#fff;
      text-decoration:none;
      font-size:15px;
      font-weight:500;
      transition:0.25s ease;
    }

    .nav a:hover{ background:rgba(0,0,0,0.18); }
    .nav a.active{ background:rgba(0,0,0,0.3); font-weight:700; }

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
      border-radius:10px;
      padding:26px;
      width:900px;
      max-width:100%;
    }

    .file-row{
      display:flex;
      gap:14px;
      align-items:center;
    }

    .file-input{
      flex:1;
      padding:10px 12px;
      background:var(--input-bg);
      border-radius:6px;
      border:none;
      color:#bfbfbf;
      font-size:13px;
    }

    .file-btn{
      min-width:120px;
      text-align:center;
      padding:10px 12px;
      border-radius:6px;
      background:rgba(0,0,0,0.25);
      color:#fff;
      font-weight:600;
      cursor:pointer;
      border:none;
    }

    input[type="text"], textarea{
      width:100%;
      padding:12px;
      border-radius:6px;
      background:var(--input-bg);
      border:none;
      color:#fff;
      font-size:14px;
      margin-top:10px;
    }

    textarea{
      min-height:80px;
    }

    .btn{
      width:100%;
      padding:10px 14px;
      margin-top:12px;
      background:var(--accent);
      border-radius:6px;
      border:none;
      color:#fff;
      font-weight:700;
      cursor:pointer;
    }

    .table-head{
      margin-top:25px;
      width:900px;
      max-width:100%;
      display:grid;
      grid-template-columns:2fr 1fr 3fr .8fr;
      background:var(--table-bg);
      padding:10px 12px;
      border-radius:6px;
      font-size:14px;
      color:#fff;
    }
  </style>
</head>

<body>
  <div class="frame">
    <aside class="sidebar">

      <div class="logo">
        <img src="ASSETS/logo.png" alt="logo">
      </div>

      <div class="admin-title">Admin Panel</div>
      <div class="divider"></div>

      <nav class="nav">
        <a href="paneleditdatadiri.php">Data Diri</a>
        <a href="panelprojects.php">Projects</a>
        <a href="panelcertificates.php">Certificates</a>
        <a href="panelsharing.php" class="active">Sharing</a>
        <a href="logout.php">Logout</a>
      </nav>
    </aside>

    <section class="main">
      <h1>SHARING</h1>
      <div class="mini-pill"></div>

      <div class="card">

        <form action="" method="POST" enctype="multipart/form-data">

          <input type="file" name="gambar" id="realFile" hidden>

          <div class="file-row">
            <button type="button" class="file-btn" id="fakeBtn">pilih file</button>
            <input class="file-input" id="fileText" type="text" readonly value="Tidak ada file yang dipilih">
          </div>

          <input type="text" name="judul" placeholder="Judul konten">

          <textarea name="deskripsi" placeholder="Deskripsi konten"></textarea>

          <button class="btn" type="submit" name="submit">Tambah konten</button>
        </form>

      </div>

      <div class="table-head">
        <div>Gambar</div>
        <div>Judul</div>
        <div>Deskripsi</div>
        <div style="text-align:center;">Aksi</div>
      </div>

    </section>
  </div>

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
