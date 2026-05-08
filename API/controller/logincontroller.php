<?php
require_once __DIR__ . '/../model/periodemodel.php';
require_once __DIR__ . '/../model/votingmodel.php';

class LoginController {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function login() {
        header('Content-Type: application/json');
        $data = json_decode(file_get_contents('php://input'), true);

        $stmt = $this->conn->prepare("CALL sp_login(?, ?)");
        $stmt->bind_param("ss", $data['username'], $data['password']);
        $stmt->execute();
        $result = $stmt->get_result();

        if (!$result || $result->num_rows === 0) {
            echo json_encode([
                'status'  => 'error',
                'message' => 'Username atau password salah'
            ]);
            return;
        }

        $row       = $result->fetch_assoc();
        $row['nipd'] = $row['id_siswa'] ?? ($row['id_guru'] ?? '-');

        $stmt->free_result();
        while ($this->conn->more_results()) {
        $this->conn->next_result();
}

        if (($row['role'] ?? '') === 'admin') {
            echo json_encode(['status' => 'success', 'user' => $row]);
            return;
        }

        $periodeModel = new PeriodeModel($this->conn);
        $periode      = $periodeModel->getPeriodeAktif();

        if (!$periode) {
            echo json_encode(['status' => 'success', 'user' => $row]);
            return;
        }

        $votingModel = new VotingModel($this->conn);
        $sudahVote   = $votingModel->cekVote($row['id_user'], $periode['id_periode']);

if ($sudahVote) {
    $row['sudah_voting'] = true;
    echo json_encode(['status' => 'success', 'user' => $row]);
    return;
}
        $row['id_periode_aktif'] = $periode['id_periode'];
        echo json_encode(['status' => 'success', 'user' => $row]);
    }
}
?>