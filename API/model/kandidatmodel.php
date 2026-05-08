<?php
class kandidatmodel {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function insert($data) {
        $stmt = $this->conn->prepare("CALL sp_insert_kandidat(?, ?, ?, ?, ?, ?, ?)");

        $stmt->bind_param(
            "iisssss",
            $data['id_periode'],        
            $data['id_siswa_ketua'],   
            $data['nama_pasangan'],
            $data['visi'],
            $data['misi'],
            $data['foto_ketua'],
            $data['organisasi']
        );

        $stmt->execute();

        return $stmt->affected_rows > 0;
    }

    public function insertBanyak($dataArray) {
        $berhasil = 0;

        foreach ($dataArray as $data) {
            if ($this->insert($data)) $berhasil++;
        }

        return $berhasil;
    }
}
?>