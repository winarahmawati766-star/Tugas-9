
<?php
require_once 'Database.php';

trait MencatatAktivitas
{
    private array $riwayatAktivitas = [];

    public function catatAktivitas($aktivitas)
    {
        $this->riwayatAktivitas[] = $aktivitas;
    }

    public function tampilkanRiwayatAktivitas()
    {
        echo "<ul>";

        foreach ($this->riwayatAktivitas as $aktivitas) {
            echo "<li>" . htmlspecialchars($aktivitas) . "</li>";
        }

        echo "</ul>";
    }
}

class Product
{
    use MencatatAktivitas;

    private $conn;

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->connect();

        $this->catatAktivitas("Objek Product dibuat");
    }

    public function create($nama, $ukuran, $harga, $stok, $deskripsi)
    {
        $sql = "INSERT INTO baju (nama, ukuran, harga, stok, deskripsi)
                VALUES (?, ?, ?, ?, ?)";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssiis", $nama, $ukuran, $harga, $stok, $deskripsi);

        if ($stmt->execute()) {
            $this->catatAktivitas("Menambahkan produk: " . $nama);
            return true;
        }

        return false;
    }

    public function getAll()
    {
        $this->catatAktivitas("Melihat semua data produk");

        $sql = "SELECT * FROM baju ORDER BY id DESC";
        $result = $this->conn->query($sql);

        return $result;
    }

    public function find($id)
    {
        $sql = "SELECT * FROM baju WHERE id = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();

        $result = $stmt->get_result();
        $this->catatAktivitas("Mencari produk dengan ID: " . $id);

        return $result->fetch_assoc();
    }

    public function update($id, $nama, $ukuran, $harga, $stok, $deskripsi)
    {
        $sql = "UPDATE baju
                SET nama = ?, ukuran = ?, harga = ?, stok = ?, deskripsi = ?
                WHERE id = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssiisi", $nama, $ukuran, $harga, $stok, $deskripsi, $id);

        if ($stmt->execute()) {
            $this->catatAktivitas("Mengubah produk: " . $nama);
            return true;
        }

        return false;
    }

    public function delete($id)
    {
        $sql = "DELETE FROM baju WHERE id = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);

        if ($stmt->execute()) {
            $this->catatAktivitas("Menghapus produk dengan ID: " . $id);
            return true;
        }

        return false;
    }
}
