<?php
// ==========================
// AREA PROSES PHP (opsional)
// ==========================

// Contoh jika nanti ingin memakai session login:
// session_start();
// if (!isset($_SESSION['admin'])) {
//     header("Location: login.php");
//     exit;
// }

// Jika nanti ingin load data dari database, kodenya akan diletakkan di sini.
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
      --sidebar-bg: #6A00FF;
      --main-bg: #3C0099;
      --text-light: #ffffff;
      --input-bg: rgba(0,0,0,0.9);
      --accent: #A85AFF;
    }

    *{box-sizing:border-box;}
    body,html{
      margin:0;
      height:100%;
      font-family:"Montserrat",sans-serif;
      color:var(--text-light);
    }

    .frame{
      width:100%;
      min-height:100vh;
      display:flex;
      overflow:hidden;
      background:var(--main-bg);
    }

    .sidebar{
      width:280px;
      background:var(--sidebar-bg);
      padding:32px 28px;
      display:flex;
      flex-direction:column;
      align-items:center;
      transition:0.3s;
    }

    .logo img{
      width:70px;
      height:70px;
      object-fit:contain;
    }

    .brand-title{
      margin-top:10px;
      font-size:20px;
      font-weight:800;
      text-align:center;
      letter-spacing:1px;
    }

    .admin-title{
      margin-top:10px;
      font-weight:700;
      font-size:15px;
      color:var(--text-light);
      text-transform:uppercase;
      text-align:center;
      letter-spacing:1px;
    }

    .divider{
      width:100%;
      height:2px;
      background:rgba(255,255,255,0.25);
      margin:14px 0 18px 0;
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
      transition:.25s;
    }

    .nav a:hover{ background:rgba(0,0,0,0.18); }
    .nav a.active{ background:rgba(0,0,0,0.3); font-weight:700; }

    .main{
      flex:1;
      padding:60px 80px;
      transition:0.3s;
    }

    .main h1{
      margin:0;
      font-size:20px;
      font-weight:800;
      letter-spacing:1px;
    }

    .mini-pill{
      width:30px;
      height:4px;
      background:rgba(255,255,255,0.3);
      margin-top:10px;
      border-radius:3px;
    }

    .table-wrapper{
      margin-top:35px;
      background:#1d1d1d;
      padding:0;
      border-radius:8px;
      overflow:hidden;
      width:900px;
      max-width:100%;
    }

    .table-head{
      display:grid;
      grid-template-columns:1.5fr 2fr 2fr .8fr;
      background:#6A00FF;
      padding:14px 20px;
      font-weight:700;
      font-size:14px;
    }

    .table-row{
      display:grid;
      grid-template-columns:1.5fr 2fr 2fr .8fr;
      padding:12px 20px;
      border-bottom:1px solid #333;
      font-size:13px;
    }

    .table-row:last-child{border-bottom:none;}

    .edit{color:#6bf; cursor:pointer; font-weight:600;}
    .delete{color:#ff5a5a; cursor:pointer; font-weight:600;}

    @media(max-width:900px){
      .main{ padding:30px 20px; }
      .sidebar{ width:220px; padding:25px 18px; }
      .table-head, .table-row{
        grid-template-columns:1fr 1fr .6fr;
      }
      .table-head div:nth-child(3),
      .table-row div:nth-child(3){
        display:none;
      }
    }

    @media(max-width:700px){
      .frame{ flex-direction:column; }
      .sidebar{
        width:100%;
        flex-direction:row;
        justify-content:space-between;
        padding:15px 20px;
      }
      .nav{ flex-direction:row; overflow-x:auto; }
      .main{ padding:20px; }
    }

    .modal{
      position:fixed;
      top:0; left:0;
      width:100%; height:100%;
      background:rgba(0,0,0,0.6);
      display:none;
      justify-content:center;
      align-items:center;
    }

    .modal-box{
      background:#ffffff;
      padding:20px;
      width:320px;
      border-radius:8px;
      color:#000;
      text-align:center;
    }

    .modal-box button{
      margin-top:15px;
      padding:8px 18px;
      border:none;
      background:#6A00FF;
      color:white;
      border-radius:5px;
      cursor:pointer;
    }
  </style>
</head>

<body>

<div class="frame">

  <aside class="sidebar">
    <div class="logo"><img src="ASSETS/logo.png"></div>
    <div class="brand-title"></div>
    <div class="admin-title">ADMIN PANEL</div>
    <div class="divider"></div>

    <nav class="nav">
      <a href="paneleditdatadiri.php" class="active">Data Diri</a>
      <a href="panelprojects.php">Projects</a>
      <a href="panelcertificates.php">Certificates</a>
      <a href="panelsharing.php">Sharing</a>
      <a href="home.php">Logout</a>
    </nav>
  </aside>

  <section class="main">

      <h1>EDIT DATA DIRI</h1>
      <div class="mini-pill"></div>

      <div class="table-wrapper">

        <div class="table-head">
          <div>Field</div>
          <div>Isi</div>
          <div></div>
          <div>Aksi</div>
        </div>

        <!-- DATA STATIC (bisa dibuat dinamis dari database nanti) -->
        <div class="table-row">
          <div>Nama</div><div>Wira</div><div></div><div><span class="edit">Edit</span> | <span class="delete">Delete</span></div>
        </div>

        <div class="table-row">
          <div>Email</div><div>wira@gmail.com</div><div></div><div><span class="edit">Edit</span> | <span class="delete">Delete</span></div>
        </div>

        <div class="table-row">
          <div>Telepon</div><div>081265380804</div><div></div><div><span class="edit">Edit</span> | <span class="delete">Delete</span></div>
        </div>

        <div class="table-row">
          <div>LinkedIn</div><div>linkedin</div><div></div><div><span class="edit">Edit</span> | <span class="delete">Delete</span></div>
        </div>

        <div class="table-row">
          <div>Instagram</div><div>wirandikah.</div><div></div><div><span class="edit">Edit</span> | <span class="delete">Delete</span></div>
        </div>

        <div class="table-row">
          <div>Youtube</div><div>wirarumahorbo</div><div></div><div><span class="edit">Edit</span> | <span class="delete">Delete</span></div>
        </div>

        <div class="table-row">
          <div>Tiktok</div><div>wiraa</div><div></div><div><span class="edit">Edit</span> | <span class="delete">Delete</span></div>
        </div>

      </div>

  </section>
</div>

<div class="modal" id="modalBox">
  <div class="modal-box">
    <h3 id="modalTitle">Aksi</h3>
    <p id="modalDesc"></p>
    <button onclick="closeModal()">Tutup</button>
  </div>
</div>

<script>
  const modal = document.getElementById("modalBox");
  const modalTitle = document.getElementById("modalTitle");
  const modalDesc = document.getElementById("modalDesc");

  function closeModal(){
    modal.style.display = "none";
  }

  document.querySelectorAll(".edit").forEach(btn=>{
    btn.onclick = ()=>{
      modalTitle.innerText = "Edit Data";
      modalDesc.innerText = "Form edit akan tampil pada implementasi PHP database.";
      modal.style.display = "flex";
    };
  });

  document.querySelectorAll(".delete").forEach(btn=>{
    btn.onclick = ()=>{
      modalTitle.innerText = "Hapus Data";
      modalDesc.innerText = "Data akan dihapus setelah backend PHP selesai dibuat.";
      modal.style.display = "flex";
    };
  });
</script>

</body>
</html>
