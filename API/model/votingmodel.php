<?php
class VotingModel {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function insert($data) {
        $stmt = $this->conn->prepare("CALL sp_voting(?, ?, ?)");
        $stmt->bind_param(
            'iii',
            $data['id_user'],
            $data['id_kandidat'],
            $data['id_periode']
        );

        if (!$stmt->execute()) {
            return ['status' => 'error', 'message' => $stmt->error];
        }
        return ['status' => 'success'];
    }

    public function get_kandidat() {
        $result = $this->conn->query("SELECT * FROM view_kandidat");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

public function cekVote($id_user, $id_periode) {
    $stmt = $this->conn->prepare("
        SELECT id_pemilihan
        FROM trs_pemilihan
        WHERE id_user = ? AND id_periode = ?
        LIMIT 1
    ");
    $stmt->bind_param("ii", $id_user, $id_periode);
    $stmt->execute();
    return $stmt->get_result()->num_rows > 0;
}

}
?>