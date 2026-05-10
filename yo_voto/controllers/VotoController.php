<?php
require_once 'models/Voto.php';
require_once 'models/User.php';
require_once 'models/Candidato.php';

class VotoController {
    private $votoModel;
    private $userModel;
    private $candidatoModel;
    
    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        $this->votoModel = new Voto();
        $this->userModel = new User();
        $this->candidatoModel = new Candidato();
    }
    
    public function votar() {
        if (!isset($_SESSION['user']) || $_SESSION['user']['rol'] != 'usuario') {
            header("Location: /yo_voto/");
            exit();
        }
        
        $user = $_SESSION['user'];
        $yaVoto = $this->userModel->yaVoto($user['id']);
        
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && !$yaVoto) {
            $id_candidato = $_POST['id_candidato'];
            
            if ($this->votoModel->registrar($user['id'], $id_candidato)) {
                $this->userModel->marcarComoVotado($user['id']);
                $_SESSION['user']['ya_voto'] = 1;
                $mensaje = " ¡Gracias por votar! Su voto ha sido registrado exitosamente.";
                $yaVoto = true;
            } else {
                $error = " Error al registrar su voto.";
            }
        }
        
        $candidatos = $this->candidatoModel->getAllActivos();
        require_once 'views/public/votar.php';
    }
}
?>