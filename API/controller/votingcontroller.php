<?php
require_once __DIR__ . '/../model/votingmodel.php';

class VotingController {
    private $model;

    public function __construct($conn) {
        $this->model = new VotingModel($conn);
    }

    public function insert() {
        header('Content-Type: application/json');

        $raw  = file_get_contents('php://input');
        $data = json_decode($raw, true);

        if (!$data) $data = $_POST;

        if (!$data) {
            echo json_encode(['status' => 'error', 'message' => 'Data kosong', 'raw' => $raw]);
            return;
        }

        if (empty($data['id_user']) || empty($data['id_kandidat']) || empty($data['id_periode'])) {
            echo json_encode(['status' => 'error', 'message' => 'Field tidak lengkap', 'debug' => $data]);
            return;
        }

        $result = $this->model->insert($data);

        echo json_encode($result);
    }

public function cekVote() {   
    header('Content-Type: application/json');

    $id_user    = $_GET['id_user']    ?? null;
    $id_periode = $_GET['id_periode'] ?? null;

    if (!$id_user || !$id_periode) {
        echo json_encode(['status' => 'error', 'message' => 'Parameter kurang']);
        return;
    }

    $result = $this->model->cekVote($id_user, $id_periode);
    echo json_encode(['sudah' => $result]);
}
    public function getKandidat() {
        header('Content-Type: application/json');

        $data = $this->model->get_kandidat();

        echo json_encode(['status' => 'success', 'data' => $data]);
    }
}
?>