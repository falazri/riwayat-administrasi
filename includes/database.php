<?php
/**
 * ============================================
 * Database Helper Class
 * ============================================
 */

class Database {
    private $conn;
    
    public function __construct($connection) {
        $this->conn = $connection;
    }
    
    /**
     * menyiapkan dan menjalankan query SELECT
     */
    public function select($table, $columns = '*', $where = [], $orderBy = null, $limit = null) {
        $sql = "SELECT $columns FROM $table";
        
        if (!empty($where)) {
            $conditions = [];
            foreach ($where as $key => $value) {
                $conditions[] = "$key = ?";
            }
            $sql .= " WHERE " . implode(' AND ', $conditions);
        }
        
        if ($orderBy) {
            $sql .= " ORDER BY $orderBy";
        }
        
        if ($limit) {
            $sql .= " LIMIT $limit";
        }
        
        $stmt = mysqli_prepare($this->conn, $sql);
        
        if ($stmt && !empty($where)) {
            $types = str_repeat('s', count($where));
            mysqli_stmt_bind_param($stmt, $types, ...array_values($where));
        }
        
        if ($stmt) {
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
            mysqli_stmt_close($stmt);
            return $result;
        }
        
        return false;
    }
    
    /**
     * menyiapkan dan menjalankan query INSERT
     */
    public function insert($table, $data) {
        $columns = implode(', ', array_keys($data));
        $placeholders = str_repeat('?,', count($data) - 1) . '?';
        
        $sql = "INSERT INTO $table ($columns) VALUES ($placeholders)";
        $stmt = mysqli_prepare($this->conn, $sql);
        
        if ($stmt) {
            $types = str_repeat('s', count($data));
            mysqli_stmt_bind_param($stmt, $types, ...array_values($data));
            $result = mysqli_stmt_execute($stmt);
            $insertId = mysqli_insert_id($this->conn);
            mysqli_stmt_close($stmt);
            
            return $result ? $insertId : false;
        }
        
        return false;
    }
    
    /**
     * menyiapkan dan menjalankan query UPDATE
     */
    public function update($table, $data, $where) {
        $sets = [];
        foreach ($data as $key => $value) {
            $sets[] = "$key = ?";
        }
        
        $conditions = [];
        foreach ($where as $key => $value) {
            $conditions[] = "$key = ?";
        }
        
        $sql = "UPDATE $table SET " . implode(', ', $sets) . " WHERE " . implode(' AND ', $conditions);
        $stmt = mysqli_prepare($this->conn, $sql);
        
        if ($stmt) {
            $allValues = array_merge(array_values($data), array_values($where));
            $types = str_repeat('s', count($allValues));
            mysqli_stmt_bind_param($stmt, $types, ...$allValues);
            $result = mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
            
            return $result;
        }
        
        return false;
    }
    
    /**
     *  menyiapkan dan menjalankan query DELETE
     */
    public function delete($table, $where) {
        $conditions = [];
        foreach ($where as $key => $value) {
            $conditions[] = "$key = ?";
        }
        
        $sql = "DELETE FROM $table WHERE " . implode(' AND ', $conditions);
        $stmt = mysqli_prepare($this->conn, $sql);
        
        if ($stmt) {
            $types = str_repeat('s', count($where));
            mysqli_stmt_bind_param($stmt, $types, ...array_values($where));
            $result = mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
            
            return $result;
        }
        
        return false;
    }
    
    /**
     *  Menjalankan query kustom
     */
    public function query($sql, $params = []) {
        if (empty($params)) {
            return mysqli_query($this->conn, $sql);
        }
        
        $stmt = mysqli_prepare($this->conn, $sql);
        
        if ($stmt && !empty($params)) {
            $types = str_repeat('s', count($params));
            mysqli_stmt_bind_param($stmt, $types, ...$params);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
            mysqli_stmt_close($stmt);
            return $result;
        }
        
        return false;
    }
    
    /**
     *  mendapatkan satu baris
     */
    public function getOne($table, $columns = '*', $where = []) {
        $result = $this->select($table, $columns, $where, null, 1);
        if ($result && mysqli_num_rows($result) > 0) {
            return mysqli_fetch_assoc($result);
        }
        return null;
    }
    
    /**
     * mendapatkan semua baris
     */
    public function getAll($table, $columns = '*', $where = [], $orderBy = null, $limit = null) {
        $result = $this->select($table, $columns, $where, $orderBy, $limit);
        $rows = [];
        
        if ($result) {
            while ($row = mysqli_fetch_assoc($result)) {
                $rows[] = $row;
            }
        }
        
        return $rows;
    }
    
    /**
     *  menghitung jumlah baris
     */
    public function count($table, $where = []) {
        $result = $this->select($table, 'COUNT(*) as total', $where);
        if ($result) {
            $row = mysqli_fetch_assoc($result);
            return (int) $row['total'];
        }
        return 0;
    }
    
    /**
     *  cek keberadaan data
     */
    public function exists($table, $where) {
        return $this->count($table, $where) > 0;
    }
}
