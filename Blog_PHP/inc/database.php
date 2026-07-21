<?php
require_once 'config.php';

class Database {
    private static $instance = null;
    private $db;
    
    private function __construct() {
        try {
            $dbDir = dirname(DB_PATH);
            if (!file_exists($dbDir)) {
                mkdir($dbDir, 0777, true);
            }
            
            $this->db = new SQLite3(DB_PATH);
            $this->db->exec('PRAGMA foreign_keys = ON;');
            $this->db->exec('PRAGMA encoding = "UTF-8";');
            $this->createTables();
            
        } catch (Exception $e) {
            die("Error de conexión a SQLite: " . $e->getMessage());
        }
    }
    
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new Database();
        }
        return self::$instance;
    }
    
    public function getConnection() {
        return $this->db;
    }
    
    private function createTables() {
        $this->db->exec("
            CREATE TABLE IF NOT EXISTS visits (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                ip TEXT,
                page TEXT,
                visit_date TEXT,
                UNIQUE(ip, page, visit_date)
            )
        ");
        
        $this->db->exec("
            CREATE TABLE IF NOT EXISTS comments (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                page_name TEXT,
                author_name TEXT,
                author_email TEXT,
                comment TEXT,
                status TEXT DEFAULT 'approved',
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP
            )
        ");
        
        $this->db->exec("
            CREATE TABLE IF NOT EXISTS activities (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                user_ip TEXT,
                activity_type TEXT,
                activity_data TEXT,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP
            )
        ");
        
        $this->db->exec("
            CREATE TABLE IF NOT EXISTS settings (
                key TEXT PRIMARY KEY,
                value TEXT,
                updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
            )
        ");
        
        $result = $this->db->query("SELECT * FROM settings WHERE key = 'total_visits'");
        if (!$result->fetchArray()) {
            $this->db->exec("INSERT INTO settings (key, value) VALUES ('total_visits', '0')");
        }
    }
    
    public function addVisit($page, $ip) {
        $today = date('Y-m-d');
        $stmt = $this->db->prepare("INSERT OR IGNORE INTO visits (ip, page, visit_date) VALUES (:ip, :page, :date)");
        $stmt->bindValue(':ip', $ip, SQLITE3_TEXT);
        $stmt->bindValue(':page', $page, SQLITE3_TEXT);
        $stmt->bindValue(':date', $today, SQLITE3_TEXT);
        $stmt->execute();
        
        $this->db->exec("UPDATE settings SET value = value + 1 WHERE key = 'total_visits'");
    }
    
    public function getTotalVisits() {
        $result = $this->db->query("SELECT value FROM settings WHERE key = 'total_visits'");
        if ($row = $result->fetchArray()) {
            return $row['value'];
        }
        return 0;
    }
    
    public function addComment($page, $author, $email, $comment) {
        $stmt = $this->db->prepare("INSERT INTO comments (page_name, author_name, author_email, comment) VALUES (:page, :author, :email, :comment)");
        $stmt->bindValue(':page', $page, SQLITE3_TEXT);
        $stmt->bindValue(':author', $author, SQLITE3_TEXT);
        $stmt->bindValue(':email', $email, SQLITE3_TEXT);
        $stmt->bindValue(':comment', $comment, SQLITE3_TEXT);
        return $stmt->execute();
    }
    
    public function getComments($page, $limit = 50) {
        $stmt = $this->db->prepare("SELECT * FROM comments WHERE page_name = :page AND status = 'approved' ORDER BY created_at DESC LIMIT :limit");
        $stmt->bindValue(':page', $page, SQLITE3_TEXT);
        $stmt->bindValue(':limit', $limit, SQLITE3_INTEGER);
        $result = $stmt->execute();
        
        $comments = [];
        while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
            $comments[] = $row;
        }
        return $comments;
    }
    
    public function addActivity($ip, $type, $data) {
        $stmt = $this->db->prepare("INSERT INTO activities (user_ip, activity_type, activity_data) VALUES (:ip, :type, :data)");
        $stmt->bindValue(':ip', $ip, SQLITE3_TEXT);
        $stmt->bindValue(':type', $type, SQLITE3_TEXT);
        $stmt->bindValue(':data', json_encode($data), SQLITE3_TEXT);
        return $stmt->execute();
    }
}
?>