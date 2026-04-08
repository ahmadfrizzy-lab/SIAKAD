<?php include 'config/session.php'; ?>

<?php
$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';
?>

<!DOCTYPE html>
<html>
<head>
<title>SIAKAD APP</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{margin:0;}
.sidebar{
    width:220px;
    height:100vh;
    position:fixed;
    background:#1e293b;
    color:white;
    padding:20px;
}
.sidebar a{
    display:block;
    color:white;
    padding:10px;
    text-decoration:none;
    border-radius:5px;
}
.sidebar a:hover{background:#334155;}

.main{
    margin-left:220px;
    padding:20px;
    background:#f1f5f9;
    min-height:100vh;
}
</style>

</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
<h4>SIAKAD</h4>
<a href="dashboard.php">Dashboard</a>
<a href="dashboard.php?page=mahasiswa">Mahasiswa</a>
<a href="dashboard.php?page=matkul">Mata Kuliah</a>
<a href="dashboard.php?page=nilai">Nilai</a>
<a href="logout.php">Logout</a>
</div>

<!-- MAIN -->
<div class="main">

<?php if($page == 'dashboard'): ?>

<h3>Dashboard</h3>
<p>Selamat datang di Sistem Akademik</p>

<?php elseif($page == 'mahasiswa'): ?>

<h3>Mahasiswa</h3>

<form method="POST">
<input type="text" name="nama" class="form-control mb-2" placeholder="Nama" required>
<input type="text" name="nim" class="form-control mb-2" placeholder="NIM" required>
<button name="simpan" class="btn btn-primary">Simpan</button>
</form>

<?php
$file = 'data/mahasiswa.json';
if(!file_exists($file)){ file_put_contents($file, json_encode([])); }
$data = json_decode(file_get_contents($file), true);

if(isset($_POST['simpan'])){
    $data[] = ['nama'=>$_POST['nama'],'nim'=>$_POST['nim']];
    file_put_contents($file, json_encode($data));
}

echo "<table class='table mt-3'><tr><th>Nama</th><th>NIM</th></tr>";
foreach($data as $d){
    echo "<tr><td>{$d['nama']}</td><td>{$d['nim']}</td></tr>";
}
echo "</table>";
?>

<button onclick="window.print()" class="btn btn-secondary">Print</button>

<?php elseif($page == 'matkul'): ?>

<h3>Mata Kuliah</h3>

<form method="POST">
<input type="text" name="matkul" class="form-control mb-2" placeholder="Nama Matkul">
<button name="simpan_matkul" class="btn btn-success">Simpan</button>
</form>

<?php
$file = 'data/matkul.json';
if(!file_exists($file)){ file_put_contents($file, json_encode([])); }
$data = json_decode(file_get_contents($file), true);

if(isset($_POST['simpan_matkul'])){
    $data[] = $_POST['matkul'];
    file_put_contents($file, json_encode($data));
}

foreach($data as $m){
    echo "<p>$m</p>";
}
?>

<?php elseif($page == 'nilai'): ?>

<h3>Nilai</h3>

<form method="POST">
<input type="text" name="nama" class="form-control mb-2" placeholder="Nama">
<input type="number" name="nilai" class="form-control mb-2" placeholder="Nilai">
<button name="simpan_nilai" class="btn btn-warning">Simpan</button>
</form>

<?php
$file = 'data/nilai.json';
if(!file_exists($file)){ file_put_contents($file, json_encode([])); }
$data = json_decode(file_get_contents($file), true);

if(isset($_POST['simpan_nilai'])){
    $data[] = ['nama'=>$_POST['nama'],'nilai'=>$_POST['nilai']];
    file_put_contents($file, json_encode($data));
}

foreach($data as $n){
    echo "<p>{$n['nama']} - {$n['nilai']}</p>";
}
?>

<?php endif; ?>

</div>
</body>
</html>