<?php 
//funtion untuk membaca data
function readData()
    {
        //Menentekuna nama file
        $file = "inventory_obat.json";
        // Cek file json apakah sudah ada
        if (!file_exists($file)) {
            //jika belum ada -> buat file kosong
            file_put_contents($file, json_encode([]));
        }
        // Membaca data dari inventory.json disimpan ke variabel $data
        $data = file_get_contents($file);
        // mengembalikan nilai berbentuk array dari object
        return json_decode($data, true);
    }

// Function untuk menyimpan data
function saveData($data)
    {
        //menambahkan data ke file inventori_obat.json
        file_put_contents(
            "inventory_obat.json",
            //mengubah array menjadi format JSON
            json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)
        );
    }

    $errors = [];
    //cek apakah form sudah disubmit
    if (isset($_POST["tambah"])) {
        // Ambil semua nilai di dalam input
        $nama = $_POST["nama"];
        $foto = $_POST["foto"];
        $kategori = $_POST["kategori"];

        // Validasi Input Nama obat
        if ($nama == "") {
            $errors[] = "Nama Obat wajib diisi.";
        }

        // Validasi Input untuk url foto
        if ($foto == "") {
            $errors[] = "URL foto wajib diisi.";
        } elseif (!filter_var($foto, FILTER_VALIDATE_URL)) {
            $errors[] = "Format URL tidak valid.";
        } else {
            // Validasi ekstensi gambar
            $allowedExtensions = ["jpg"];
            // Mendapatkan ekstensi dari sebuah url
            $ext = strtolower(
                pathinfo(
                    parse_url($foto, PHP_URL_PATH),
                    PATHINFO_EXTENSION
                )
            );

            // untuk fungsi ini untuk memperingati kalo URL harus file gambar .jpg
            if (!in_array($ext, $allowedExtensions)) {
                $errors[] = "URL harus berupa file gambar .jpg";
            }
        }

    if (empty($errors)) {
        $data = readData();
        $data[] = [
            "id" => time(),
            "nama" => $nama,
            "deskripsi" => $deskripsi,
            "foto" => $foto,
            "kategori" => $kategori,
            "status" => "Belum Selesai" // Status awal
        ];
        saveData($data);
        header("Location: index.php");
        exit;
    }
}

// Proses Hapus
if (isset($_GET["hapus"])) {
    $id = $_GET["hapus"];
    $data = readData();
    $data = array_filter($data, function ($item) use ($id) {
        return $item["id"] != $id;
    });
    saveData($data);
    header("Location: index.php");
    exit;
}

// Proses Ganti Status (Toggle)
if (isset($_GET["toggle_status"])) {
    $id = $_GET["toggle_status"];
    $data = readData();
    foreach ($data as &$item) {
        if ($item["id"] == $id) {
            $item["status"] = ($item["status"] == "Selesai") ? "Belum Selesai" : "Selesai";
        }
    }
    saveData($data);
    header("Location: index.php");
    exit;
}

$data = readData();
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>TASK MANAGER</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5">
        <h1 class="mb-4 text-center">Mini Task Manager</h1>

        <div class="card mb-4 border-0 shadow-sm">
            <div class="card-body">
                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            <?php foreach ($errors as $error): ?>
                                <li><?= $error ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form action="" method="POST">
                    <div class="row">
                        <div class="mb-3">
                            <input type="text" name="nama" class="form-control" placeholder="Nama Tugas">
                        </div>
                        <div class="mb-3">
                            <input type="text" name="deskripsi" class="form-control" placeholder="Deskripsi Singkat">
                        </div>
                        <div class="mb-3">
                            <input type="text" name="foto" class="form-control" placeholder="Link Gambar .jpg">
                        </div>
                        <div class="mb-3">
                            <select name="kategori" class="form-select">
                                <option value="">Pilih Kategori</option>
                                <option value="Sekolah">Sekolah</option>
                                <option value="Pribadi">Pribadi</option>
                                <option value="Lainnya">Lainnya</option>
                            </select>
                        </div>
                    </div>
                    <button type="submit" name="tambah" class="btn btn-success w-100 mb-3">Tambah Tugas</button>
                </form>

                 <div class="mb-3">
                    <button class="btn btn-primary filter-btn" data-filter="Semua">Semua</button>
                    <button class="btn btn-primary filter-btn" data-filter="Sekolah">Sekolah</button>
                    <button class="btn btn-primary filter-btn" data-filter="Pribadi">Pribadi</button>
                    <button class="btn btn-primary filter-btn" data-filter="Lainnya">Lainnya</button>
                </div>

            </div>
        </div>

       

        <div class="row">
            <?php foreach ($data as $item): ?>
                <div class="col-md-4 mb-4 card-item" data-kategori="<?= $item['kategori'] ?>">
                    <div class="card h-100 shadow-sm border-0">
                        <img src="<?= $item["foto"] ?>" class="card-img-top" style="height: 180px; object-fit: cover;">
                        <div class="card-body text-center">
                            <?php 
                                $statusSekarang = $item["status"] ?? "Belum Selesai";
                                // Menentukan warna teks: Hijau untuk Selesai, Merah untuk Belum Selesai
                                $warnaTeks = ($statusSekarang == "Selesai") ? "text-success" : "text-danger";
                            ?>
                            <p class="fw-bold mb-1 <?= $warnaTeks ?>">
                                Status: <?= $statusSekarang ?>
                            </p>

                            <span class="badge bg-info text-dark mb-2"><?= $item["kategori"] ?></span>
                            
                            <h5 class="fw-bold"><?= $item["nama"] ?></h5>
                            <p class="text-muted small"><?= $item["deskripsi"] ?></p>
                            
                            <hr>

                            <?php if ($statusSekarang == "Selesai"): ?>
                                <a href="?toggle_status=<?= $item['id'] ?>" class="btn btn-danger btn-sm w-100 mb-2">
                                    Belum Selesai (Reset?)
                                </a>
                            <?php else: ?>
                                <a href="?toggle_status=<?= $item['id'] ?>" class="btn btn-success btn-sm w-100 mb-2">
                                    Sudah Selesai (Klik Selesai)
                                </a>
                            <?php endif; ?>

                            <a href="?hapus=<?= $item['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus tugas ini?')">Hapus Tugas</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <script>
        //  Event Listener untuk Klik Tombol (Filter)
        document.querySelectorAll(".filter-btn").forEach((button) => {
            button.addEventListener("click", function () {
                let kategori = this.dataset.filter;
                document.querySelectorAll(".card-item").forEach((card) => {
                    card.style.display = (kategori === "Semua" || card.dataset.kategori === kategori) ? "block" : "none";
                });
            });
        });
    </script>
</body>
</html>