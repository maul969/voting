<?php
require_once __DIR__ . '/../model/adminmodel.php';

class AdminController {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    private function ok($data, $msg = 'success') {
        echo json_encode([
            'status' => 'success',
            'message' => $msg,
            'data' => $data
        ]);
    }

    private function fail($msg) {
        echo json_encode([
            'status' => 'error',
            'message' => $msg
        ]);
    }

    private function input() {
        return json_decode(
            file_get_contents('php://input'),
            true
        );
    }


    public function getSiswa() {
        $model = new AdminModel($this->conn);
        $this->ok($model->getSiswa());
    }

    public function getGuru() {
        $model = new AdminModel($this->conn);
        $this->ok($model->getGuru());
    }

    public function getKandidat() {
        $model = new AdminModel($this->conn);
        $this->ok($model->getKandidatAdmin());
    }

    public function getPeriode() {
        $model = new AdminModel($this->conn);
        $this->ok($model->getPeriode());
    }

    public function getProgresVoting() {
        $model = new AdminModel($this->conn);

        $data = $model->getProgresVoting();

        if (empty($data)) {
            $this->fail(
                'Belum ada data progres voting'
            );
            return;
        }

        $this->ok($data);
    }

    public function getTotalVoting() {
        $model = new AdminModel($this->conn);

        $data = $model->getTotalVoting();

        if (!$data) {
            $this->fail(
                'Belum ada data total voting'
            );
            return;
        }

        $this->ok($data);
    }


    public function tambahSiswa() {

        $data = $this->input();

        if (
            !$data ||
            empty($data['nipd']) ||
            empty($data['nama'])
        ) {
            $this->fail(
                'NIPD dan Nama wajib diisi'
            );
            return;
        }

        $data['jenis_kelamin'] =
            $data['jenis_kelamin'] ?? 'L';

        $data['tempat_lahir'] =
            $data['tempat_lahir'] ?? '';

        $data['tanggal_lahir'] =
            $data['tanggal_lahir'] ?? null;

        $data['telepon'] =
            $data['telepon'] ?? '';

        $data['is_active'] =
            $data['is_active'] ?? 'Y';

        $data['id_jurusan'] =
            $data['id_jurusan'] ?? 1;

        $model = new AdminModel($this->conn);

        $result = $model->tambahSiswa($data);

        if ($result === true) {

            $this->ok(
                null,
                'Siswa berhasil ditambahkan'
            );

        } else {

            $this->fail(
                'Gagal tambah siswa: ' . $result
            );
        }
    }


    public function updateSiswa() {

        $data = $this->input();

        if (
            !$data ||
            empty($data['id'])
        ) {
            $this->fail(
                'ID siswa tidak ditemukan'
            );
            return;
        }

        $data['jenis_kelamin'] =
            $data['jenis_kelamin'] ?? 'L';

        $data['tempat_lahir'] =
            $data['tempat_lahir'] ?? '';

        $data['tanggal_lahir'] =
            $data['tanggal_lahir'] ?? null;

        $data['telepon'] =
            $data['telepon'] ?? '';

        $data['is_active'] =
            $data['is_active'] ?? 'Y';

        $data['id_jurusan'] =
            $data['id_jurusan'] ?? 1;

        $model = new AdminModel($this->conn);

        $result = $model->updateSiswa($data);

        if ($result === true) {

            $this->ok(
                null,
                'Data siswa berhasil diperbarui'
            );

        } else {

            $this->fail(
                'Gagal update siswa: ' . $result
            );
        }
    }


    public function hapusSiswa() {

        $data = $this->input();

        if (
            !$data ||
            empty($data['id'])
        ) {
            $this->fail(
                'ID siswa tidak ditemukan'
            );
            return;
        }

        $model = new AdminModel($this->conn);

        $result = $model->hapusSiswa(
            $data['id']
        );

        if ($result === true) {

            $this->ok(
                null,
                'Siswa berhasil dihapus'
            );

        } else {

            $this->fail(
                'Gagal hapus siswa: ' . $result
            );
        }
    }


    public function setPeriode() {

        $data = $this->input();

        if (
            !$data ||
            empty($data['id'])
        ) {
            $this->fail(
                'ID periode tidak ditemukan'
            );
            return;
        }

        $model = new AdminModel($this->conn);

        $result = $model->setPeriode(
            $data['id']
        );

        if ($result === true) {

            $this->ok(
                null,
                'Status periode berhasil diubah'
            );

        } else {

            $this->fail(
                'Gagal mengubah periode: ' . $result
            );
        }
    }
}
?>