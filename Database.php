
<?php

class Database
{
    private $host = "localhost";
    private $user = "root";
    private $password = "";
    private $database = "toko_baju";

    public function connect()
    {
        $conn = new mysqli(
            $this->host,
            $this->user,
            $this->password,
            $this->database
        );

        if ($conn->connect_error) {
            die("Koneksi gagal: " . $conn->connect_error);
        }

        $conn->set_charset("utf8mb4");

        return $conn;
    }
}

?>
