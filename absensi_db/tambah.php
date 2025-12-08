<!DOCTYPE html>
<html>
<head>
    <title>TAMBAH ABSENSI</title>
</head>

<style>
    body { 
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

    .container{
        background-color: white;
        width: 35%;
        margin: auto;
        padding: 20px;
        box-shadow: 0 4px 8px 0 rgba(0,0,0,0.2);
        border-radius: 5px;
        overflow: hidden;
        flex-grow: 1;
    }
    
    h1{
        text-align: center;
        margin-top: 10px;
        margin-bottom: 10px:
        
    }

    .form-container{
        margin-top: 10px;
        margin-bottom: 10px;
    }

    input[name="nama_mahasiswa"] {
        width:100% ;
        padding: 5px 5px;
    }

    input[name="npm"] {
        width: 100%;
        padding: 5px 5px;
    }

    input[name="kelas"] {
        width: 100%;
        padding: 5px 5px;
    }

    button{
        background-color: green;
        color: white;
        width: 100%;
        font-weight: bold;
        padding: 5px 5px;
        display: block;
    }
    label{
        font-weight: bold;
        font-size: 15px;
    }
    .footer{
            width: 100%;
            color: black;             
            padding: 20px 0;
            text-align: center; 
            border-top: 1px solid #ddd;
        }
</style>

<body>

    <div class="header-container">
        <h2>Absensi Mahasiswa</h2>
            <div class="navbar">
                <a href="index.php">Beranda</a>
                <a href="tambah.php">Tambah Absensi</a>
            </div>
    </div>
    <div class ="container" >
    <h1>Tambah Absensi</h1>
    <hr>
        <div class = "form-container" >
        <form method="POST" action="proses_tambah.php" enctype="multipart/form-data">
        <label>Nama Mahasiswa</label><br>
        <input type="text" name="nama_mahasiswa" placeholder="Masukan Nama Mahasiswa" required><br><br>
        
        <label>NPM</label><br>
        <input type="number" name="npm" placeholder="Contoh : 20241320054" required><br><br>

        <label>Kelas</label><br>
        <input type="text" name="kelas" placeholder="Contoh : A2" required><br><br>

        <label>Status Kehadiran</label><br>
        <label>
            <input type="radio" name="status_kehadiran" value="Hadir" required>
            Hadir
        </label>
        
        <label>
            <input type="radio" name="status_kehadiran" value="Sakit" required>
            Sakit
        </label>
        
        <label>
            <input type="radio" name="status_kehadiran" value="Izin" required>
            Izin
        </label><br><br>
        
        <label>Bukti Foto</label><br>
        <input type="file" name="bukti_foto" required><br><br>
        
        <button type="submit">Simpan</button>
    </form>
        </div>
    </div>

    <div class="footer">
        <hr>
        <p>Copyright &copy 2025 Muhammad Akmal Palqah</p>
    </div>

</body>
</html>
