<?php
session_start();

// Ruta corregida: Sube a 'app/' y encuentra 'database.php'
require_once dirname(__DIR__) . '/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    // Ruta corregida:
    header("Location: ../../public/register.html");
    exit();
}

// Crear conexión directamente
$servername = "127.0.0.1";
$username = "root";
$password = "";
$database = "algebra_game";

$conn = new mysqli($servername, $username, $password, $database);

// Verificar conexión
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

try {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    // Validaciones básicas
    if (empty($username) || empty($email) || empty($password)) {
        $_SESSION['error'] = "Todos los campos son obligatorios";
        // Ruta corregida:
        header("Location: ../../public/register.html");
        exit();
    }

    if ($password !== $confirm_password) {
        $_SESSION['error'] = "Las contraseñas no coinciden";
        // Ruta corregida:
        header("Location: ../../public/register.html");
        exit();
    }

    if (strlen($password) < 6) {
        $_SESSION['error'] = "La contraseña debe tener al menos 6 caracteres";
        // Ruta corregida:
        header("Location: ../../public/register.html");
        exit();
    }

    // Verificar si el email ya existe
    $check_email = $conn->prepare("SELECT id FROM usuarios WHERE email = ?");
    $check_email->bind_param("s", $email);
    $check_email->execute();
    $check_email->store_result();

    if ($check_email->num_rows > 0) {
        $_SESSION['error'] = "Este email ya está registrado";
        // Ruta corregida:
        header("Location: ../../public/register.html");
        exit();
    }

    // Verificar si el username ya existe
    $check_username = $conn->prepare("SELECT id FROM usuarios WHERE username = ?");
    $check_username->bind_param("s", $username);
    $check_username->execute();
    $check_username->store_result();

    if ($check_username->num_rows > 0) {
        $_SESSION['error'] = "Este nombre de usuario ya está en uso";
        // Ruta corregida:
        header("Location: ../../public/register.html");
        exit();
    }

    // Hash de la contraseña
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Insertar nuevo usuario
    $stmt = $conn->prepare("INSERT INTO usuarios (username, email, password, fecha_registro, activo) VALUES (?, ?, ?, NOW(), 1)");
    $stmt->bind_param("sss", $username, $email, $hashed_password);

    if ($stmt->execute()) {
        $_SESSION['success'] = "¡Cuenta creada exitosamente! Ahora puedes iniciar sesión";
        // Ruta corregida:
        header("Location: ../../public/login.html");
        exit();
    } else {
        $_SESSION['error'] = "Error al crear la cuenta. Intenta nuevamente.";
        // Ruta corregida:
        header("Location: ../../public/register.html");
        exit();
    }
    
} catch (Exception $e) {
    error_log("Error en register_handler: " . $e->getMessage());
    $_SESSION['error'] = "Error del servidor. Intenta más tarde.";
    // Ruta corregida:
    header("Location: ../../public/register.html");
    exit();
} finally {
    // Cerrar conexión
    if (isset($conn)) {
        $conn->close();
    }
}