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
       REGISTRO PÚBLICO (nuevos clientes)
    ============================================================ */
    public function registro()
    {
        require_once "models/UsuarioModel.php";
        $errores = [];
        $datos = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nombre = trim($_POST['nombre'] ?? '');
            $apellido = trim($_POST['apellido'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $password2 = $_POST['password2'] ?? '';

            $datos = [
                'nombre' => $nombre,
                'apellido' => $apellido,
                'email' => $email,
                'telefono' => trim($_POST['telefono'] ?? ''),
                'direccion' => trim($_POST['direccion'] ?? ''),
                'ciudad' => trim($_POST['ciudad'] ?? ''),
                'provincia' => trim($_POST['provincia'] ?? ''),
                'codigo_postal' => trim($_POST['codigo_postal'] ?? ''),
            ];

            // Validaciones básicas
            if ($nombre === '') $errores['nombre'] = 'El nombre es obligatorio.';
            if ($apellido === '') $errores['apellido'] = 'El apellido es obligatorio.';
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errores['email'] = 'Email no válido.';
            if (strlen($password) < 8) $errores['password'] = 'La contraseña debe tener al menos 8 caracteres.';
            if ($password !== $password2) $errores['password2'] = 'Las contraseñas no coinciden.';

            $usuarioModel = new UsuarioModel();
            if ($usuarioModel->comprobarEmail($email)) {
                $errores['email'] = 'El email ya está registrado.';
            }

            if (empty($errores)) {
                $usuarioModel->setNombre($nombre);
                $usuarioModel->setApellido($apellido);
                $usuarioModel->setEmail($email);
                $usuarioModel->setPassword($password);
                $usuarioModel->setTelefono($datos['telefono']);
                $usuarioModel->setDireccion($datos['direccion']);
                $usuarioModel->setCiudad($datos['ciudad']);
                $usuarioModel->setProvincia($datos['provincia']);
                $usuarioModel->setCodigoPostal($datos['codigo_postal']);
                $usuarioModel->setPais('España');
                $usuarioModel->setRol('cliente');
                $usuarioModel->setActivo(1);

                $usuarioModel->save();

                // Redirigir al login con mensaje de éxito (usando vista de login)
                return $this->view("loginView.php", ["exito" => "Registro completado. Ya puedes iniciar sesión."]);
            }
        }

        $this->view("user/registroView.php", ["errores" => $errores, "datos" => $datos]);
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

    /* ============================================================
       RECUPERAR CONTRASEÑA (paso 1: pedir el email)
       El usuario escribe su email y, si existe, generamos un token
       y le mostramos el enlace para restablecer la contraseña.
       (En un proyecto real ese enlace se enviaría por correo.)
    ============================================================ */
    public function recuperarPassword()
    {
        $datos = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $email = trim($_POST['email'] ?? '');
            $usuarioModel = new UsuarioModel();

            if ($usuarioModel->comprobarEmail($email)) {
                // Token aleatorio y caducidad a 1 hora
                $token  = bin2hex(random_bytes(16));
                $expira = date("Y-m-d H:i:s", time() + 3600);
                $usuarioModel->guardarToken($email, $token, $expira);

                // Enlace que normalmente iría en el correo
                $datos['enlace'] = "index.php?controlador=App&accion=restablecerPassword&token=$token";
            } else {
                $datos['error'] = "No existe ninguna cuenta con ese email.";
            }
        }

        $this->view("recuperarPasswordView.php", $datos);
    }

    /* ============================================================
       RESTABLECER CONTRASEÑA (paso 2: nueva contraseña)
       Se llega aquí desde el enlace con el token. Comprobamos que
       el token es válido y guardamos la nueva contraseña.
    ============================================================ */
    public function restablecerPassword()
    {
        $token = $_REQUEST['token'] ?? '';
        $usuarioModel = new UsuarioModel();
        $usuario = $usuarioModel->getByToken($token);

        // Token inexistente o caducado
        if (!$usuario) {
            return $this->view("restablecerPasswordView.php", [
                "error" => "El enlace no es válido o ha caducado. Solicita uno nuevo."
            ]);
        }

        $errores = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $password  = $_POST['password'] ?? '';
            $password2 = $_POST['password2'] ?? '';

            if (strlen($password) < 8) {
                $errores['password'] = "La contraseña debe tener al menos 8 caracteres.";
            }
            if ($password !== $password2) {
                $errores['password2'] = "Las contraseñas no coinciden.";
            }

            if (empty($errores)) {
                $usuarioModel->actualizarPassword($usuario->getIdUsuario(), $password);
                return $this->view("loginView.php", [
                    "exito" => "Contraseña actualizada. Ya puedes iniciar sesión."
                ]);
            }
        }

        $this->view("restablecerPasswordView.php", [
            "token"   => $token,
            "errores" => $errores
        ]);
    }
}