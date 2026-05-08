<?php
class AdminModel {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }


    private function fetchAll($sql) {
        $result = $this->conn->query($sql);

        if (!$result) {
            return [
                'error' => $this->conn->error
            ];
        }

        $rows = [];

        while ($row = $result->fetch_assoc()) {
            $rows[] = $row;
        }

        return $rows;
    }


    public function getSiswa() {
        return $this->fetchAll("
            SELECT *
            FROM view_siswa
            ORDER BY nipd ASC
        ");
    }

    public function getGuru() {
        return $this->fetchAll("
            SELECT *
            FROM view_guru
            ORDER BY id_guru ASC
        ");
    }

    public function getKandidatAdmin() {
        return $this->fetchAll("
            SELECT *
            FROM view_kandidat
            ORDER BY id_kandidat ASC
        ");
    }

    public function getPeriode() {
        return $this->fetchAll("
            SELECT *
            FROM view_periode
            ORDER BY id_periode ASC
        ");
    }

    public function getProgresVoting() {
        return $this->fetchAll("
            SELECT *
            FROM view_progres_voting
            ORDER BY jumlah_suara DESC
        ");
    }

    public function getTotalVoting() {
        $rows = $this->fetchAll("
            SELECT *
            FROM view_total_voting
        ");

        return $rows[0] ?? [];
    }


public function tambahSiswa($data) {
    try {

        $stmt = $this->conn->prepare("
            CALL sp_create_siswa(
                ?, ?, ?, ?, ?, ?, ?, ?
            )
        ");

        $nipd           = $data['nipd'];
        $nama           = $data['nama'];
        $jk             = $data['jenis_kelamin'] ?? 'L';
        $tempat_lahir   = $data['tempat_lahir'] ?? '';
        $tanggal_lahir  = $data['tanggal_lahir'] ?? null;
        $telepon        = $data['telepon'] ?? '';
        $is_active      = 'Y';
        $id_jurusan     = $data['id_jurusan'] ?? 1;

        $stmt->bind_param(
            "sssssssi",
            $nipd,
            $nama,
            $jk,
            $tempat_lahir,
            $tanggal_lahir,
            $telepon,
            $is_active,
            $id_jurusan
        );

        $stmt->execute();

        return true;

    } catch (Exception $e) {
        return $e->getMessage();
    }
}

public function updateSiswa($data) {
    try {

        $stmt = $this->conn->prepare("
            CALL sp_update_siswa(
                ?, ?, ?, ?, ?, ?, ?, ?, ?
            )
        ");

        $id             = $data['id'];
        $nipd           = $data['nipd'];
        $nama           = $data['nama'];

        $jk             = $data['jenis_kelamin'] ?? 'L';
        $tempat_lahir   = $data['tempat_lahir'] ?? '';
        $tanggal_lahir  = $data['tanggal_lahir'] ?? null;
        $telepon        = $data['telepon'] ?? '';

        // PENTING
        $is_active = ($data['is_active'] ?? 'Y') === 'Y'
            ? 'Y'
            : 'N';

        $id_jurusan = $data['id_jurusan'] ?? 1;

        $stmt->bind_param(
            "isssssssi",
            $id,
            $nipd,
            $nama,
            $jk,
            $tempat_lahir,
            $tanggal_lahir,
            $telepon,
            $is_active,
            $id_jurusan
        );

        $stmt->execute();

        return true;

    } catch (Exception $e) {
        return $e->getMessage();
    }
}
public function hapusSiswa($id) {
    try {

        $stmt = $this->conn->prepare("
            CALL sp_delete_siswa(?)
        ");

        $stmt->bind_param("i", $id);

        $stmt->execute();

        return true;

    } catch (Exception $e) {
        return $e->getMessage();
    }
}

    public function setPeriode($id) {
        try {

            $this->conn->query("
                UPDATE periode
                SET is_active = 'N'
            ");

            $stmt = $this->conn->prepare("
                UPDATE periode
                SET is_active = 'Y'
                WHERE id_periode = ?
            ");

            $stmt->bind_param("i", $id);
            $stmt->execute();

            return true;

        } catch (Exception $e) {
            return $e->getMessage();
        }
    }
}
?>