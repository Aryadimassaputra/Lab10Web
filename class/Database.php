<?php
<<<<<<< HEAD
require_once __DIR__ . '/../config.php';

class Database
{
    private mysqli $conn;

    public function __construct()
    {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        $this->conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        $this->conn->set_charset('utf8mb4');
    }

    public function findUserByEmail(string $email): ?array
    {
        $stmt = $this->conn->prepare('SELECT id, nama, email, password_hash, role FROM users WHERE email = ? LIMIT 1');
        $stmt->bind_param('s', $email);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc() ?: null;
    }

    public function registerUser(string $nama, string $email, string $passwordHash): bool
    {
        $role = 'user';
        $stmt = $this->conn->prepare('INSERT INTO users (nama, email, password_hash, role) VALUES (?, ?, ?, ?)');
        $stmt->bind_param('ssss', $nama, $email, $passwordHash, $role);
        return $stmt->execute();
    }

    public function allArticles(): array
    {
        return $this->conn->query(
            'SELECT a.*, u.nama AS penulis FROM articles a JOIN users u ON u.id = a.user_id ORDER BY a.created_at DESC'
        )->fetch_all(MYSQLI_ASSOC);
    }

    public function article(int $id): ?array
    {
        $stmt = $this->conn->prepare('SELECT * FROM articles WHERE id = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc() ?: null;
    }

    public function createArticle(string $judul, string $isi, int $userId): bool
    {
        $stmt = $this->conn->prepare('INSERT INTO articles (judul, isi, user_id) VALUES (?, ?, ?)');
        $stmt->bind_param('ssi', $judul, $isi, $userId);
        return $stmt->execute();
    }

    public function updateArticle(int $id, string $judul, string $isi): bool
    {
        $stmt = $this->conn->prepare('UPDATE articles SET judul = ?, isi = ? WHERE id = ?');
        $stmt->bind_param('ssi', $judul, $isi, $id);
        return $stmt->execute();
    }

    public function deleteArticle(int $id): bool
    {
        $stmt = $this->conn->prepare('DELETE FROM articles WHERE id = ?');
        $stmt->bind_param('i', $id);
        return $stmt->execute();
    }

    /* ---------- Method API REST (Praktikum 12) ---------- */

    public function getAllArticles(): array
    {
        $result = $this->conn->query(
            'SELECT a.id, a.judul, a.isi, a.user_id, u.nama AS penulis, a.created_at, a.updated_at '
            . 'FROM articles a LEFT JOIN users u ON u.id = a.user_id ORDER BY a.id DESC'
        );
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getArticleById(int $id): ?array
    {
        $stmt = $this->conn->prepare(
            'SELECT a.id, a.judul, a.isi, a.user_id, u.nama AS penulis, a.created_at, a.updated_at '
            . 'FROM articles a LEFT JOIN users u ON u.id = a.user_id WHERE a.id = ? LIMIT 1'
        );
        $stmt->bind_param('i', $id);
=======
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
>>>>>>> origin/main
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        return $row ?: null;
    }

<<<<<<< HEAD
    public function insertArticle(string $judul, string $isi, int $userId): int
    {
        $stmt = $this->conn->prepare('INSERT INTO articles (judul, isi, user_id) VALUES (?, ?, ?)');
        $stmt->bind_param('ssi', $judul, $isi, $userId);
        $stmt->execute();
        return (int) $this->conn->insert_id;
    }

    public function updateArticleRows(int $id, string $judul, string $isi): int
    {
        $stmt = $this->conn->prepare('UPDATE articles SET judul = ?, isi = ? WHERE id = ?');
        $stmt->bind_param('ssi', $judul, $isi, $id);
        $stmt->execute();
        return $stmt->affected_rows;
    }

    public function deleteArticleRows(int $id): int
    {
        $stmt = $this->conn->prepare('DELETE FROM articles WHERE id = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        return $stmt->affected_rows;
    }
}
=======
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
>>>>>>> origin/main
