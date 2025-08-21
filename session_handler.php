<?php
class MySessionHandler implements SessionHandlerInterface {
    private $db;
    private $table = 'sessions';

    public function __construct($mysqli) {
        $this->db = $mysqli;
    }

    public function open($savePath, $sessionName) {
        // No action needed here
        return true;
    }

    public function close() {
        // No action needed here
        return true;
    }

    public function read($id) {
        $stmt = $this->db->prepare("SELECT data FROM {$this->table} WHERE id = ?");
        $stmt->bind_param('s', $id);
        if ($stmt->execute()) {
            $stmt->bind_result($data);
            if ($stmt->fetch()) {
                return $data;
            }
        }
        return ""; // Empty string means no session data
    }

    public function write($id, $data) {
        $stmt = $this->db->prepare("REPLACE INTO {$this->table} (id, data, last_access) VALUES (?, ?, NOW())");
        $stmt->bind_param('ss', $id, $data);
        return $stmt->execute();
    }

    public function destroy($id) {
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE id = ?");
        $stmt->bind_param('s', $id);
        return $stmt->execute();
    }

    public function gc($maxlifetime) {
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE last_access < DATE_SUB(NOW(), INTERVAL ? SECOND)");
        $stmt->bind_param('i', $maxlifetime);
        return $stmt->execute();
    }
}
