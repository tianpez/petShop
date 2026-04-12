<?php

require_once __DIR__ . "/../libs/Auth.php";


class AppController
{
    protected View $view;
    protected Auth $auth;

    public function __construct()
    {
        // Auth inicia sesión automáticamente
        $this->auth = new Auth();

        // Instanciar vista
        $this->view = new View();

        // Cargar modelo base
        $this->loadModel("UsuarioModel");
    }

    /* ============================================================
       Cargar modelos
    ============================================================ */
    protected function loadModel(string $model)
    {
        $path = "models/{$model}.php";

        if (!file_exists($path)) {
            throw new Exception("No se encuentra el modelo: $model en $path");
        }

        require_once $path;
    }

    /* ============================================================
       Helper de redirección
    ============================================================ */
    protected function redirect(string $route)
    {
        header("Location: index.php?$route");
        exit;
    }

    /* ============================================================
       Mostrar vista
    ============================================================ */
    protected function view(string $template, array $data = [])
    {
        $this->view->show($template, $data);
    }

    /* ============================================================
       LOGIN
    ============================================================ */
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

                    // Guardar sesión con Auth
                    $this->auth->login([
                        'id'    => $usuario->getIdUsuario(),
                        'email' => $usuario->getEmail(),
                        'rol'   => $usuario->getRol(),
                        'name'  => $usuario->getNombre()
                    ]);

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

    /* ============================================================
       Validación del login
    ============================================================ */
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

    /* ============================================================
       LOGOUT
    ============================================================ */
    public function logout()
    {
        $this->auth->logout();
        $this->redirect("controlador=App&accion=home");
    }

    /* ============================================================
       HOME
    ============================================================ */
    public function home()
    {
        $this->view("homeView.php");
    }

    /* ============================================================
       MENÚ ADMIN
    ============================================================ */
    public function homeAdmin()
    {
        $this->auth->requireAdmin();
        $this->view("admin/homeAdmView.php");
    }

    /* ============================================================
       MENÚ USUARIO
    ============================================================ */
    public function homeUser()
    {
        $this->auth->requireLogin();
        $this->view("user/homeUsrView.php");
    }
}