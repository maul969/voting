<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

require_once 'config/database.php';

$action = $_GET['action'] ?? '';

switch ($action) {

    case 'insert_kandidat':
        require_once 'controller/kandidatcontroller.php';
        (new KandidatController($conn))->insert();
        break;

    case 'get_kandidat':
        require_once 'controller/votingcontroller.php';
        (new VotingController($conn))->getKandidat();
        break;

    case 'insert_periode':
        require_once 'controller/periodecontroller.php';
        (new PeriodeController($conn))->insert();
        break;

    case 'get_periode_aktif':
        require_once 'controller/periodecontroller.php';
        (new PeriodeController($conn))->getPeriodeAktif();
        break;

    case 'insert_user':
        require_once 'controller/usercontroller.php';
        (new UserController($conn))->insert();
        break;

    case 'login':
        require_once 'controller/logincontroller.php';
        (new LoginController($conn))->login();
        break;

    case 'insert_voting':
        require_once 'controller/votingcontroller.php';
        (new VotingController($conn))->insert();
        break;

    case 'cek_vote':
        require_once 'controller/votingcontroller.php';
        (new VotingController($conn))->cekVote();
        break;

    case 'siswa':
        require_once 'controller/admincontroller.php';
        (new AdminController($conn))->getSiswa();
        break;

    case 'guru':
        require_once 'controller/admincontroller.php';
        (new AdminController($conn))->getGuru();
        break;

    case 'kandidat':
        require_once 'controller/admincontroller.php';
        (new AdminController($conn))->getKandidat();
        break;

    case 'periode':
        require_once 'controller/admincontroller.php';
        (new AdminController($conn))->getPeriode();
        break;

    case 'progres_voting':
    case 'get_progres_voting':
        require_once 'controller/admincontroller.php';
        (new AdminController($conn))->getProgresVoting();
        break;

    case 'total_vote':
    case 'get_total_voting':
        require_once 'controller/admincontroller.php';
        (new AdminController($conn))->getTotalVoting();
        break;

    case 'tambah_siswa':
        require_once 'controller/admincontroller.php';
        (new AdminController($conn))->tambahSiswa();
        break;

    case 'update_siswa':
        require_once 'controller/admincontroller.php';
        (new AdminController($conn))->updateSiswa();
        break;

    case 'hapus_siswa':
        require_once 'controller/admincontroller.php';
        (new AdminController($conn))->hapusSiswa();
        break;

    case 'set_periode':
        require_once 'controller/admincontroller.php';
        (new AdminController($conn))->setPeriode();
        break;

    default:
        echo json_encode(['status' => 'error', 'message' => 'Action tidak ditemukan']);
}
?>
