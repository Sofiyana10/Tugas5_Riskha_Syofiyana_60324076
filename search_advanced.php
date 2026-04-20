<?php
// =======================
// DATA BUKU (MIN 10)
// =======================
$buku_list = [
    ["kode" => "BK001", "judul" => "Belajar PHP", "kategori" => "Programming", "pengarang" => "Budi", "penerbit" => "Informatika", "tahun" => 2023, "harga" => 75000, "stok" => 10],
    ["kode" => "BK002", "judul" => "Mastering MySQL", "kategori" => "Database", "pengarang" => "Andi", "penerbit" => "Graha Ilmu", "tahun" => 2022, "harga" => 95000, "stok" => 5],
    ["kode" => "BK003", "judul" => "Laravel Advanced", "kategori" => "Programming", "pengarang" => "Siti", "penerbit" => "Informatika", "tahun" => 2024, "harga" => 125000, "stok" => 8],
    ["kode" => "BK004", "judul" => "Web Design Basics", "kategori" => "Web Design", "pengarang" => "Dedi", "penerbit" => "Andi", "tahun" => 2023, "harga" => 85000, "stok" => 15],
    ["kode" => "BK005", "judul" => "Network Security", "kategori" => "Networking", "pengarang" => "Rina", "penerbit" => "Erlangga", "tahun" => 2023, "harga" => 110000, "stok" => 0],
    ["kode" => "BK006", "judul" => "PHP OOP", "kategori" => "Programming", "pengarang" => "Budi", "penerbit" => "Informatika", "tahun" => 2022, "harga" => 90000, "stok" => 12],
    ["kode" => "BK007", "judul" => "PostgreSQL", "kategori" => "Database", "pengarang" => "Ahmad", "penerbit" => "Graha Ilmu", "tahun" => 2024, "harga" => 115000, "stok" => 7],
    ["kode" => "BK008", "judul" => "JavaScript Modern", "kategori" => "Programming", "pengarang" => "Siti", "penerbit" => "Informatika", "tahun" => 2023, "harga" => 80000, "stok" => 0],
    ["kode" => "BK009", "judul" => "UI UX Design", "kategori" => "Web Design", "pengarang" => "Dewi", "penerbit" => "Andi", "tahun" => 2021, "harga" => 70000, "stok" => 9],
    ["kode" => "BK010", "judul" => "Cyber Security", "kategori" => "Networking", "pengarang" => "Rudi", "penerbit" => "Erlangga", "tahun" => 2020, "harga" => 105000, "stok" => 3],
];

// =======================
// AMBIL PARAMETER GET
// =======================
$keyword = $_GET['keyword'] ?? '';
$kategori = $_GET['kategori'] ?? '';
$min_harga = $_GET['min_harga'] ?? '';
$max_harga = $_GET['max_harga'] ?? '';
$tahun = $_GET['tahun'] ?? '';
$status = $_GET['status'] ?? 'semua';
$sort = $_GET['sort'] ?? 'judul';
$page = $_GET['page'] ?? 1;

// =======================
// VALIDASI
// =======================
$errors = [];

if (!empty($min_harga) && !empty($max_harga)) {
    if ($min_harga > $max_harga) {
        $errors[] = "Harga minimum tidak boleh lebih besar dari harga maksimum";
    }
}

if (!empty($tahun)) {
    if ($tahun < 1900 || $tahun > date('Y')) {
        $errors[] = "Tahun tidak valid";
    }
}

// =======================
// FILTER DATA
// =======================
$hasil = [];

foreach ($buku_list as $buku) {
    $match = true;

    // keyword
    if (!empty($keyword)) {
        if (
            stripos($buku['judul'], $keyword) === false &&
            stripos($buku['pengarang'], $keyword) === false
        ) {
            $match = false;
        }
    }

    // kategori
    if (!empty($kategori) && $buku['kategori'] != $kategori) {
        $match = false;
    }

    // harga
    if (!empty($min_harga) && $buku['harga'] < $min_harga) {
        $match = false;
    }

    if (!empty($max_harga) && $buku['harga'] > $max_harga) {
        $match = false;
    }

    // tahun
    if (!empty($tahun) && $buku['tahun'] != $tahun) {
        $match = false;
    }

    // status
    if ($status == 'tersedia' && $buku['stok'] <= 0) {
        $match = false;
    }
    if ($status == 'habis' && $buku['stok'] > 0) {
        $match = false;
    }

    if ($match) {
        $hasil[] = $buku;
    }
}

// =======================
// SORTING
// =======================
usort($hasil, function ($a, $b) use ($sort) {
    return $a[$sort] <=> $b[$sort];
});

// =======================
// PAGINATION
// =======================
$limit = 10;
$total = count($hasil);
$total_pages = ceil($total / $limit);
$start = ($page - 1) * $limit;
$hasil = array_slice($hasil, $start, $limit);

// =======================
// HIGHLIGHT FUNCTION
// =======================
function highlight($text, $keyword)
{
    if (empty($keyword))
        return $text;
    return preg_replace("/($keyword)/i", "<mark>$1</mark>", $text);
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Search Buku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <div class="container mt-4">

        <h3>Pencarian Buku</h3>

        <!-- ERROR -->
        <?php if (count($errors) > 0): ?>
            <div class="alert alert-danger">
                <?php foreach ($errors as $e)
                    echo $e . "<br>"; ?>
            </div>
        <?php endif; ?>

        <!-- FORM -->
        <form method="GET">

            <input type="text" name="keyword" placeholder="Keyword" value="<?php echo $keyword; ?>">

            <select name="kategori">
                <option value="">Semua</option>
                <option value="Programming" <?php echo ($kategori == 'Programming') ? 'selected' : ''; ?>>Programming</option>
                <option value="Database" <?php echo ($kategori == 'Database') ? 'selected' : ''; ?>>Database</option>
                <option value="Web Design" <?php echo ($kategori == 'Web Design') ? 'selected' : ''; ?>>Web Design</option>
                <option value="Networking" <?php echo ($kategori == 'Networking') ? 'selected' : ''; ?>>Networking</option>
            </select>

            <input type="number" name="min_harga" placeholder="Min" value="<?php echo $min_harga; ?>">
            <input type="number" name="max_harga" placeholder="Max" value="<?php echo $max_harga; ?>">

            <input type="number" name="tahun" placeholder="Tahun" value="<?php echo $tahun; ?>">

            <br>

            <input type="radio" name="status" value="semua" <?php if ($status == 'semua')
                echo 'checked'; ?>> Semua
            <input type="radio" name="status" value="tersedia" <?php if ($status == 'tersedia')
                echo 'checked'; ?>>
            Tersedia
            <input type="radio" name="status" value="habis" <?php if ($status == 'habis')
                echo 'checked'; ?>> Habis

            <br>

            <select name="sort">
                <option value="judul">Judul</option>
                <option value="harga">Harga</option>
                <option value="tahun">Tahun</option>
            </select>

            <button type="submit">Cari</button>

        </form>

        <hr>

        <h5>Jumlah hasil: <?php echo $total; ?></h5>

        <table class="table table-bordered">
            <tr>
                <th>Kode</th>
                <th>Judul</th>
                <th>Kategori</th>
                <th>Pengarang</th>
                <th>Tahun</th>
                <th>Harga</th>
                <th>Stok</th>
            </tr>

            <?php foreach ($hasil as $b): ?>
                <tr>
                    <td><?php echo $b['kode']; ?></td>
                    <td><?php echo highlight($b['judul'], $keyword); ?></td>
                    <td><?php echo $b['kategori']; ?></td>
                    <td><?php echo highlight($b['pengarang'], $keyword); ?></td>
                    <td><?php echo $b['tahun']; ?></td>
                    <td><?php echo $b['harga']; ?></td>
                    <td><?php echo $b['stok']; ?></td>
                </tr>
            <?php endforeach; ?>
        </table>

        <!-- PAGINATION -->
        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
            <a href="?page=<?php echo $i; ?>&keyword=<?php echo $keyword; ?>">
                <?php echo $i; ?>
            </a>
        <?php endfor; ?>

    </div>
</body>

</html>