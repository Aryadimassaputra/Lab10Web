<?php
/**
 * Class library Database (MySQLi + prepared statement).
 * Nama tabel/kolom dibatasi lewat whitelist karena identifier
 * tidak bisa dijadikan parameter prepared statement.
 */
class Database
{
    protected $conn;

    // whitelist tabel => kolom yang boleh di-insert/update
    private $schema = [
        "users"       => ["nama", "email"],
        "artikel"     => ["judul", "kategori", "status", "tag", "isi"],
        "data_barang" => ["nama", "kategori", "harga_beli", "harga_jual", "stok"]
    ];

    public function __construct()
    {
        require __DIR__ . '/../config.php';
        mysqli_report(MYSQLI_REPORT_OFF);
        $this->conn = @new mysqli(
            $config["host"], $config["username"],
            $config["password"], $config["db_name"]
        );
        if ($this->conn->connect_error) {
            error_log($this->conn->connect_error);
            throw new RuntimeException("Koneksi database gagal.");
        }
        $this->conn->set_charset("utf8mb4");
    }

    public function query($sql)
    {
        return $this->conn->query($sql);
    }

    // ---------- method bawaan modul (tabel users) ----------
    public function getAllUsers()
    {
        $result = $this->conn->query("SELECT id, nama, email FROM users");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function insertUser($nama, $email)
    {
        $stmt = $this->conn->prepare("INSERT INTO users (nama, email) VALUES (?, ?)");
        $stmt->bind_param("ss", $nama, $email);
        return $stmt->execute();
    }

    public function deleteUser($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    // ---------- method generik (CRUD semua tabel di whitelist) ----------
    private function checkTable($table)
    {
        if (!isset($this->schema[$table])) {
            throw new InvalidArgumentException("Tabel tidak diizinkan.");
        }
    }

    private function types(array $values)
    {
        $t = "";
        foreach ($values as $v) {
            $t .= is_int($v) ? "i" : (is_float($v) ? "d" : "s");
        }
        return $t;
    }

    public function getAll($table)
    {
        $this->checkTable($table);
        $result = $this->conn->query("SELECT * FROM `$table` ORDER BY id DESC");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getById($table, $id)
    {
        $this->checkTable($table);
        $stmt = $this->conn->prepare("SELECT * FROM `$table` WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        return $row ?: null;
    }

    public function insert($table, array $data)
    {
        $this->checkTable($table);
        $cols = $this->schema[$table];
        $values = [];
        foreach ($cols as $c) $values[] = $data[$c] ?? "";
        $ph  = implode(",", array_fill(0, count($cols), "?"));
        $sql = "INSERT INTO `$table` (`" . implode("`,`", $cols) . "`) VALUES ($ph)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param($this->types($values), ...$values);
        return $stmt->execute();
    }

    public function update($table, $id, array $data)
    {
        $this->checkTable($table);
        $cols = $this->schema[$table];
        $values = [];
        foreach ($cols as $c) $values[] = $data[$c] ?? "";
        $set = implode(",", array_map(function ($c) { return "`$c` = ?"; }, $cols));
        $stmt = $this->conn->prepare("UPDATE `$table` SET $set WHERE id = ?");
        $values[] = (int)$id;
        $stmt->bind_param($this->types($values), ...$values);
        return $stmt->execute();
    }

    public function delete($table, $id)
    {
        $this->checkTable($table);
        $stmt = $this->conn->prepare("DELETE FROM `$table` WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function close()
    {
        $this->conn->close();
    }
}
?>
