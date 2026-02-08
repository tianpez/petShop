<?php

class AppController
{
    protected View $view;

    public function __construct()
    {
        // Iniciar sesión si no existe
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Instanciar vista
        $this->view = new View();

        // Cargar modelo base
        $this->loadModel("UsuarioModel");
    }

    /**
     * Carga modelos de forma centralizada
     */
    protected function loadModel(string $model)
    {
        $path = "models/{$model}.php";

        if (!file_exists($path)) {
            throw new Exception("No se encuentra el modelo: $model en $path");
        }

        require_once $path;
    }

    /**
     * Redireccionamiento helper
     */
    protected function redirect(string $route)
    {
        header("Location: index.php?$route");
        exit;
    }

    /**
     * Mostrar vista
     */
    protected function view(string $template, array $data = [])
    {
        $this->view->show($template, $data);
    }

    /**
     * LOGIN
     */
    public function login()
    {
        $errores = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $email = trim($_POST['email'] ?? '');
            $password = trim($_POST['password'] ?? '');

            // Validación
            $errores = $this->validarLogin($email, $password);

            if (empty($errores)) {

                $usuarioModel = new UsuarioModel();
                $usuario = $usuarioModel->getByLogin($email);

                if ($usuario && $usuarioModel->autenticar($email, $password)) {

                    $_SESSION['usr_app'] = [
                        'usr_codigo' => $usuario->getIdUsuario(),
                        'usr_email'  => $usuario->getEmail(),
                        'usr_rol'    => $usuario->getRol()
                    ];

                    // Redirección según rol
                    return $this->redirect(
                        $usuario->getRol() === 'admin'
                            ? "controlador=App&accion=homeAdmin"
                            : "controlador=App&accion=homeUser"
                    );
                }

                $errores['auth'] = "Credenciales incorrectas.";
            }
        }

        $this->view("loginView.php", compact("errores"));
    }

    /**
     * Validaciones del login
     */
    private function validarLogin(string $email, string $password): array
    {
        $errores = [];

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errores['email'] = "El email no es válido.";
        }

        if (strlen($password) < 4) {
            $errores['password'] = "La contraseña debe tener al menos 4 caracteres.";
        }

        return $errores;
    }

  

    /**
     * LOGOUT
     */
    public function logout()
    {
        session_destroy();
        $this->redirect("controlador=App&accion=home");
    }

    /**
     * HOME
     */
    public function home()
    {
        $this->view("homeView.php");
    }

    // Protección de rutas para admin checkear si es admin
      private function checkAdmin()
    {
        if (!isset($_SESSION['usr_app']) || $_SESSION['usr_app']['usr_rol'] !== 'admin') {
            header("Location: index.php?controlador=App&accion=login");
            exit();
        }
    }

    /**
     * MENÚ ADMIN
     */
    public function homeAdmin()
    {
        $this->protegerRuta("admin");
        $this->view("admin/homeAdmView.php");
    }

    /**
     * MENÚ USUARIO
     */
    public function homeUser()
    {
        $this->protegerRuta();
        $this->view("user/homeUsrView.php");
    }

    /**
     * Protección de rutas según rol
     */
    private function protegerRuta(?string $rol = null)
    {
        // No autenticado
        if (!isset($_SESSION['usr_app'])) {
            return $this->redirect("controlador=App&accion=login");
        }

        // Revisar rol si se requiere uno concreto
        if ($rol && $_SESSION['usr_app']['usr_rol'] !== $rol) {
            return $this->redirect("controlador=App&accion=home");
        }
    }
}
