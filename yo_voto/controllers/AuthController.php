<?php
require_once 'models/User.php';

class AuthController {
    private $userModel;
    
    public function __construct() {
        $this->userModel = new User();
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }
    
    public function login() {
        if (!isset($_SESSION['captcha_resultado'])) {
            $this->generarCaptcha();
        }
        
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';
            $captcha_usuario = $_POST['captcha'] ?? '';
            
            if ($captcha_usuario != $_SESSION['captcha_resultado']) {
                $error = "❌ Código de seguridad incorrecto";
                $this->generarCaptcha();
            } else {
                $user = $this->userModel->login($email, $password);
                if ($user && $user['rol'] == 'admin') {
                    $_SESSION['user'] = $user;
                    header("Location: /yo_voto/admin/dashboard");
                    exit();
                } else {
                    $error = "❌ Email o contraseña incorrectos";
                    $this->generarCaptcha();
                }
            }
        }
        require_once 'views/auth/login.php';
    }
    
    public function loginVotante() {
        if ($_SERVER['REQUEST_METHOD'] != 'POST') {
            header("Location: /yo_voto/");
            exit();
        }
        
        $carnet = $_POST['carnet'] ?? '';
        $password = $_POST['password'] ?? '';
        $captcha_usuario = $_POST['captcha'] ?? '';
        
        if (!isset($_SESSION['captcha_resultado']) || intval($captcha_usuario) != intval($_SESSION['captcha_resultado'])) {
            $_SESSION['error_login'] = "❌ Código de seguridad incorrecto";
            header("Location: /yo_voto/");
            exit();
        }
        
        if (strlen($carnet) !== 8 || !ctype_digit($carnet)) {
            $_SESSION['error_login'] = "❌ El carnet debe tener 8 dígitos numéricos";
            header("Location: /yo_voto/");
            exit();
        }
        
        $user = $this->userModel->loginByCarnet($carnet, $password);
        
        if ($user && $user['rol'] == 'usuario') {
            if ($user['habilitado_voto'] != 1) {
                $_SESSION['error_login'] = "⚠️ Su cuenta aún no ha sido habilitada para votar.";
                header("Location: /yo_voto/");
                exit();
            }
            
            $_SESSION['user'] = $user;
            header("Location: /yo_voto/mi-perfil");
            exit();
        } else {
            $_SESSION['error_login'] = "❌ Carnet o contraseña incorrectos";
            header("Location: /yo_voto/");
            exit();
        }
    }
    
    private function generarCaptcha() {
        $num1 = rand(1, 10);
        $num2 = rand(1, 10);
        $_SESSION['captcha_resultado'] = $num1 + $num2;
        $_SESSION['captcha_texto'] = "$num1 + $num2 = ?";
    }
    
    public function logout() {
        session_destroy();
        header("Location: /yo_voto/login");
        exit();
    }
}
?>