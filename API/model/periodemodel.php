<?php
class PeriodeModel {
    private $conn;
    public function __construct($conn) { $this->conn = $conn; }

    public function insert($data) {
        $stmt = $this->conn->prepare("CALL sp_insert_periode(?, ?, ?, ?, ?)");
        $stmt->bind_param('sssss',
            $data['tahun'], $data['tanggal_mulai'],
            $data['tanggal_selesai'], $data['is_active'], $data['tipe_voting']
        );
        $stmt->execute();
        return $stmt->affected_rows > 0;
    }

    public function getPeriodeAktif() {
        $result = $this->conn->query("
            SELECT id_periode, tahun, tanggal_mulai, tanggal_selesai, tipe_voting
            FROM periode
            WHERE is_active = 'Y'
            ORDER BY id_periode DESC
            LIMIT 1
        ");
        if (!$result || $result->num_rows === 0) return null;
        return $result->fetch_assoc();
    }
}
?>