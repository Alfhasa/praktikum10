<?php
/**
 * 08_tugas_pegawai.php
 * Latihan OOP PHP: Inheritance, Overriding, Final, Polymorphism
 * Output ditampilkan dalam bentuk tabel HTML.
 */

// ============================================================
// Parent class: Pegawai
// ============================================================
class Pegawai
{
    private string $nip;
    private string $nama;

    public function __construct(string $nip, string $nama)
    {
        $this->nip  = $nip;
        $this->nama = $nama;
    }

    // Getter & Setter nama
    public function getNama(): string
    {
        return $this->nama;
    }

    public function setNama(string $nama): void
    {
        $this->nama = $nama;
    }

    // Setter NIP
    public function setNip(string $nip): void
    {
        $this->nip = $nip;
    }

    // final: tidak boleh di-override oleh child class
    final public function getNip(): string
    {
        return $this->nip;
    }

    // Method yang akan di-override oleh child class
    public function hitungGaji(): float
    {
        return 0;
    }

    public function getJenis(): string
    {
        return "Pegawai";
    }
}

// ============================================================
// Child class: PegawaiTetap
// ============================================================
class PegawaiTetap extends Pegawai
{
    private float $gajiPokok;
    private float $tunjangan;

    public function __construct(string $nip, string $nama, float $gajiPokok, float $tunjangan)
    {
        parent::__construct($nip, $nama);
        $this->gajiPokok = $gajiPokok;
        $this->tunjangan = $tunjangan;
    }

    // Overriding
    public function hitungGaji(): float
    {
        return $this->gajiPokok + $this->tunjangan;
    }

    public function getJenis(): string
    {
        return "Pegawai Tetap";
    }
}

// ============================================================
// Child class: PegawaiKontrak
// ============================================================
class PegawaiKontrak extends Pegawai
{
    private float $upahPerHari;
    private int $jumlahHariKerja;

    public function __construct(string $nip, string $nama, float $upahPerHari, int $jumlahHariKerja)
    {
        parent::__construct($nip, $nama);
        $this->upahPerHari     = $upahPerHari;
        $this->jumlahHariKerja = $jumlahHariKerja;
    }

    // Overriding
    public function hitungGaji(): float
    {
        return $this->upahPerHari * $this->jumlahHariKerja;
    }

    public function getJenis(): string
    {
        return "Pegawai Kontrak";
    }
}

// ============================================================
// Final class: LaporanPegawai (tidak boleh di-extend)
// ============================================================
final class LaporanPegawai
{
    /**
     * @param Pegawai[] $daftarPegawai
     */
    public function tampilkan(array $daftarPegawai): void
    {
        $no    = 1;
        $total = 0;

        echo "<table>\n";
        echo "  <caption>Laporan Gaji Pegawai</caption>\n";
        echo "  <thead>\n";
        echo "    <tr><th>No</th><th>NIP</th><th>Nama</th><th>Jenis</th><th>Gaji</th></tr>\n";
        echo "  </thead>\n";
        echo "  <tbody>\n";

        // Polymorphism: hitungGaji() dan getJenis() dipanggil sesuai tipe objek asli
        foreach ($daftarPegawai as $pegawai) {
            $gaji   = $pegawai->hitungGaji();
            $total += $gaji;

            echo "    <tr>\n";
            echo "      <td class=\"center\">" . $no++ . "</td>\n";
            echo "      <td>" . htmlspecialchars($pegawai->getNip()) . "</td>\n";
            echo "      <td>" . htmlspecialchars($pegawai->getNama()) . "</td>\n";
            echo "      <td>" . htmlspecialchars($pegawai->getJenis()) . "</td>\n";
            echo "      <td class=\"right\">Rp " . number_format($gaji, 0, ',', '.') . "</td>\n";
            echo "    </tr>\n";
        }

        echo "  </tbody>\n";
        echo "  <tfoot>\n";
        echo "    <tr><td colspan=\"4\">Total Gaji</td>";
        echo "<td class=\"right\">Rp " . number_format($total, 0, ',', '.') . "</td></tr>\n";
        echo "  </tfoot>\n";
        echo "</table>\n";
    }
}

// ============================================================
// Program utama
// ============================================================

// Simpan objek dalam array
$daftarPegawai = [
    new PegawaiTetap("P001", "Budi Santoso", 5000000, 1500000),
    new PegawaiKontrak("K001", "Siti Aminah", 150000, 22),
    new PegawaiTetap("P002", "Andi Wijaya", 6000000, 2000000),
    new PegawaiKontrak("K002", "Dewi Lestari", 175000, 20),
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tugas Pegawai</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; background: #f5f6fa; }
        table { border-collapse: collapse; width: 100%; max-width: 800px; background: #fff; }
        caption { font-size: 1.3em; font-weight: bold; margin-bottom: 10px; text-align: left; }
        th, td { border: 1px solid #ccc; padding: 10px 12px; text-align: left; }
        thead th { background: #2f5d9e; color: #fff; }
        tbody tr:nth-child(even) { background: #f0f4fa; }
        tfoot td { font-weight: bold; background: #e3e9f5; }
        .center { text-align: center; }
        .right { text-align: right; }
    </style>
</head>
<body>
    <?php
    $laporan = new LaporanPegawai();
    $laporan->tampilkan($daftarPegawai);
    ?>
</body>
</html>