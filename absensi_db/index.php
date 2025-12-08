<?php include('koneksi.php');

$search_keyword = "";
$where_clause = "";

if (isset($_GET['keyword'])) {
    $search_keyword = mysqli_real_escape_string($koneksi, $_GET['keyword']);
    $where_clause = " WHERE nama_mahasiswa LIKE '%$search_keyword%' OR npm LIKE '%$search_keyword%' ";
}


$query = "SELECT * FROM absensi_ukri " . $where_clause . " ORDER BY id ASC";
$result = mysqli_query($koneksi, $query)
?>

<!DOCTYPE html>
<html>
<head>
    <title>ABSENSI MAHASISWA</title>
    <style>
        body{
            font-family: sans-serif; 
            background-color: #f4f4f4; 
            padding: 0; 
            margin:0;
            flex-direction: column;
            min-height: 100vh;
            display: flex;
        }
        .header-container{
            background-color: blue;
            width:100%;
            margin-bottom: 20px;
            padding: 25px;
            box-shadow: 0 4px 8px 0 rgba(0,0,0,0.2);
            justify-content: space-between;
            display: flex;
            align-items: center;
            

        }
        .header-container h2 {
            margin: 0; 
            color: white;
            font-size: 24px;
            font-weight: 600;
        }
        .navbar {
            display: flex; 
            gap: 15px;     
            margin-right: 30px;
        }
        .navbar a {
            color: white;            
            text-decoration: none;    
            padding: 8px 12px;        
            border-radius: 4px;
            transition: background-color 0.3s ease; 
        }
        table { 
            border-collapse: collapse; 
            width: 100%; 
            box-shadow: 0 4px 8px 0 rgba(0,0,0,0.2);
        }
        th, td { 
            border: 1px solid #ddd; 
            padding: 8px; 

        }
        th { 
            background-color: blue;
            color:white;
            font-weight:bold 
        }
        tr:nth-child(odd) { 
            background-color: #f2f2f2; 
        }
        tr:hover {
            background-color: #ddd; 
        }
        .container{
            background-color: white;
            width: 85%;
            margin: auto;
            padding: 20px;
            box-shadow: 0 4px 8px 0 rgba(0,0,0,0.2);
            border-radius: 5px;
            overflow: hidden;
            flex-grow: 1;
        }
        h1{
            text-align: center;
        }
        .toolbar {
            display: flex;
            justify-content: space-between; 
            align-items: center; 
            margin-bottom: 15px;
        }
        .btn-wrapper{
            text-align: right;
        }
        .btn{
            display: inline-block; 
            background-color: #27ae60; 
            color: white;          
            text-decoration: none;    
            padding: 10px 15px;       
            border: 1px solid #2ecc71; 
            border-radius: 5px;
            font-weight: bold;
            font-size: 14px;
           
            
        }
        .search-btn {
            display: flex;
            align-items: center; 
            gap: 10px; 
            
        }
        .search-btn input[type="text"] {
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            width: 250px; 
            box-sizing: border-box; 
        }
        .search-btn button[type="submit"] {
            padding: 10px 15px;
            background-color: #3498db; 
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
        }
        .action-links{
            display: flex;
            justify-content: center;
            gap: 5px;
            align-items: center;
        }
        .action-links a {
            display: inline-block;
            padding: 5px 8px;
            text-decoration: none;
            border-radius: 3px;
            font-size: 12px;
            font-weight: 600;
            color: white;
            
        }
        .action-links a:nth-child(1) { 
            background-color: #3498db; 
        }
        .action-links a:nth-child(2) {
            background-color: #f39c12; 
        }
        .action-links a:nth-child(3) { 
            background-color: #e74c3c; 
        }
        .footer{
            width: 100%;
            color: black;             
            padding: 20px 0;
            text-align: center; 
            border-top: 1px solid #ddd;
        }
        
    </style>
</head>
<body>
        <div class="header-container">
            <h2>Absensi Mahasiswa</h2>
            <div class="navbar">
                <a href="index.php">Beranda</a>
                <a href="tambah.php">Tambah Absensi</a>
            </div>
        </div>


    <div class="container" >
        <h1>Data Mahasiswa</h1>
        <hr>
        <div class="toolbar">
            <div class="search-btn">
           <form action="index.php" method="GET" class="search-form">
        <input 
            type="text" 
            name="keyword" 
            placeholder="Cari Nama Mahasiswa atau NPM..." 
            value="<?php echo htmlspecialchars($search_keyword); ?>"
        >
        <button type="submit">Cari</button>
        <?php if (!empty($search_keyword)): ?>
            <a href="index.php" class="btn">Reset</a> 
                 <?php endif; ?>
            </form>
        </div>
        <div class="btn-wrapper">
            <a href="tambah.php" class="btn">+ Tambah Absensi</a>
        </div>
        </div>
    <br><br>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Mahasiswa</th>
                <th>NPM</th>
                <th>Kelas</th>
                <th>Status Kehadiran</th>
                <th>Bukti Foto</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            
            $no = 1;
            while($row = mysqli_fetch_assoc($result)) {
            ?>
            <tr>
                <td><?php echo $no; ?></td>
                <td><?php echo htmlspecialchars($row['nama_mahasiswa']); ?></td>
                <td><?php echo htmlspecialchars($row['npm']); ?></td>
                <td><?php echo htmlspecialchars($row['kelas']); ?></td>
                <td><?php echo htmlspecialchars($row['status_kehadiran']); ?></td>
                <td style="text-align: center;">
                    <img src="gambar/<?php echo $row['bukti_foto']; ?>" style="width: 80px;">
                </td>
                <td>
                    <div class="action-links">
                        <a href="detail.php?id=<?php echo $row['id']; ?>">Detail</a>
                    
                        <a href="edit.php?id=<?php echo $row['id']; ?>">Edit</a>
                        <a href="hapus.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Yakin hapus data?')">Hapus</a>
                    </div>
                </td>
            </tr>
            <?php
                $no++;
            }
            ?>
        </tbody>
    </table>
    </div>

    <div class="footer">
        <hr>
        <p>Copyright &copy 2025 Muhammad Akmal Palqah</p>
    </div>

</body>
</html>

