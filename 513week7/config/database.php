<?php
class Database {
    // ? 已修正为你的新数据库信息
    private $host = "sql205.infinityfree.com";  
    private $username = "if0_40654287";         
    private $password = "jDQZ7PP9RY4Au";        
    private $db_name = "if0_40654287_1";        

    public $conn;

    public function getConnection() {
        $this->conn = null;
        try {
            $this->conn = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->db_name, 
                $this->username, 
                $this->password
            );
            $this->conn->exec("set names utf8");
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $exception) {
            // 显示错误以便调试
            echo "Database Connection Error: " . $exception->getMessage();
        }
        return $this->conn;
    }
}
?>