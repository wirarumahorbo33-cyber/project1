<?php
// Jika nanti ingin menambahkan proses upload atau CRUD,
// taruh kodenya di bagian atas sebelum <html>

// Contoh sesi login (opsional):
// session_start();
// if (!isset($_SESSION['admin'])) {
//     header("Location: login.php");
//     exit;
// }
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Rumboy — Admin Panel</title>

  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;800&display=swap" rel="stylesheet">

  <style>
    :root{
      --sidebar-bg: #7000FF;
      --main-bg: #2A0077;
      --card-bg: #7000FF;
      --table-bg: #7200FF;
      --input-bg: #0E0E0E;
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
      width:100%;
      display:flex;
      justify-content:center;
    }

    .logo img{
      width:70px;
      height:70px;
      object-fit:contain;
    }

    .admin-title{
      margin-top:8px;
      font-weight:700;
      font-size:15px;
      letter-spacing:1px;
      text-transform:uppercase;
      width:100%;
      text-align:center;
    }

    .divider{
      width:100%;
      height:2px;
      background:rgba(255,255,255,0.25);
      margin:14px 0;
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

    .nav a:hover{
      background:rgba(0,0,0,0.18);
    }

    .nav a.active{
      background:rgba(0,0,0,0.3);
      font-weight:700;
    }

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
      color:#cfcfcf;
      font-size:13px;
    }

    .file-btn{
      min-width:120px;
      padding:10px 12px;
      border-radius:6px;
      background:#5100CC;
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
      padding:12px;
      margin-top:14px;
      background:#8A2FFF;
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
      grid-template-columns:2fr 1fr 1.3fr .8fr;
      background:var(--table-bg);
      padding:10px 12px;
      border-radius:8px;
      font-size:14px;
      font-weight:600;
      text-align:center;
    }

    @media (max-width: 992px){
      .frame{ flex-direction:column; }
      .sidebar{
        width:100%;
        padding:20px;
        flex-direction:row;
        justify-content:space-between;
        align-items:center;
      }
      .nav{
        flex-direction:row;
        gap:12px;
        justify-content:flex-end;
      }
      .main{ padding:30px; }
    }

    @media (max-width: 768px){
      .file-row{ flex-direction:column; }
      .file-btn{ width:100%; }
      .table-head{
        grid-template-columns:1fr 1fr;
        row-gap:10px;
      }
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
        <a href="panelcertificates.php" class="active">Certificates</a>
        <a href="panelsharing.php">Sharing</a>
        <a href="home.php">Logout</a>
      </nav>
    </aside>

    <section class="main">
      <h1>CERTIFICATES</h1>
      <div class="mini-pill"></div>

      <div class="card">

        <!-- FORM (siap dibuatkan proses upload) -->
        <form method="POST" enctype="multipart/form-data">

          <div class="file-row">
            <button type="button" class="file-btn" id="pilihFileBtn">Pilih File</button>
            <input class="file-input" type="text" readonly value="Tidak ada file yang dipilih" id="fileInfo">
            <input type="file" id="hiddenFile" name="gambar" style="display:none;">
          </div>

          <input type="text" name="judul" placeholder="Judul konten">
          <textarea name="deskripsi" placeholder="Deskripsi konten"></textarea>

          <button type="submit" name="tambah" class="btn">Tambah konten</button>
        </form>
      </div>

      <div class="table-head">
        <div>Gambar</div>
        <div>Judul</div>
        <div>Deskripsi</div>
        <div>Aksi</div>
      </div>

    </section>
  </div>

  <script>
    const pilihBtn = document.getElementById("pilihFileBtn");
    const fileInput = document.getElementById("hiddenFile");
    const fileInfo = document.getElementById("fileInfo");

    pilihBtn.addEventListener("click", () => {
      fileInput.click();
    });

    fileInput.addEventListener("change", () => {
      fileInfo.value = fileInput.files.length > 0
        ? fileInput.files[0].name
        : "Tidak ada file yang dipilih";
    });
  </script>

</body>
</html>
