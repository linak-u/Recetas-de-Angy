<?php

declare(strict_types=1);

const DB_HOST = '127.0.0.1';
const DB_PORT = 3307;
const DB_NAME = 'recetas_angy';
const DB_USER = 'root';
const DB_PASS = '123456';
const DB_CHARSET = 'utf8mb4';

function getDbConnection(): PDO
{
    static $pdo = null;

    if ($pdo === null) {
        $dsn = sprintf('mysql:host=%s;port=%d;dbname=%s;charset=%s', DB_HOST, DB_PORT, DB_NAME, DB_CHARSET);

        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
        } catch (PDOException $e) {
            http_response_code(500);
            echo 'Error de conexión a la base de datos: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8');
            exit;
        }
    }

    return $pdo;
}

function fetchAllNews(): array
{
    return getDbConnection()
        ->query('SELECT n.idNoticia, n.titulo, n.imagen, n.texto, n.fecha, u.nombre AS autor_nombre, u.apellidos AS autor_apellidos FROM noticias n JOIN users_data u ON n.idUser = u.idUser ORDER BY n.fecha DESC')
        ->fetchAll();
}

function getUserByEmail(string $email): ?array
{
    $stmt = getDbConnection()->prepare('SELECT * FROM users_data WHERE email = :email LIMIT 1');
    $stmt->execute([':email' => $email]);
    $user = $stmt->fetch();
    return $user === false ? null : $user;
}

function getUserByUsername(string $usuario): ?array
{
    $stmt = getDbConnection()->prepare('SELECT * FROM users_login WHERE usuario = :usuario LIMIT 1');
    $stmt->execute([':usuario' => $usuario]);
    $user = $stmt->fetch();
    return $user === false ? null : $user;
}

function createUserData(array $data): int
{
    $sql = 'INSERT INTO users_data (nombre, apellidos, email, telefono, fecha_nacimiento, direccion, sexo) VALUES (:nombre, :apellidos, :email, :telefono, :fecha_nacimiento, :direccion, :sexo)';
    $stmt = getDbConnection()->prepare($sql);
    $stmt->execute([
        ':nombre' => $data['nombre'],
        ':apellidos' => $data['apellidos'],
        ':email' => $data['email'],
        ':telefono' => $data['telefono'],
        ':fecha_nacimiento' => $data['fecha_nacimiento'],
        ':direccion' => $data['direccion'],
        ':sexo' => $data['sexo'],
    ]);

    return (int)getDbConnection()->lastInsertId();
}

function createUserLogin(array $data): bool
{
    $sql = 'INSERT INTO users_login (idUser, usuario, password, rol) VALUES (:idUser, :usuario, :password, :rol)';
    $stmt = getDbConnection()->prepare($sql);
    return $stmt->execute([
        ':idUser' => $data['idUser'],
        ':usuario' => $data['usuario'],
        ':password' => $data['password'],
        ':rol' => $data['rol'],
    ]);
}

function registerUser(array $userData, array $loginData): int
{
    $pdo = getDbConnection();
    $pdo->beginTransaction();

    try {
        $idUser = createUserData($userData);
        $loginData['idUser'] = $idUser;

        if (!createUserLogin($loginData)) {
            throw new Exception('No se pudo crear la cuenta de acceso.');
        }

        $pdo->commit();
        return $idUser;
    } catch (Throwable $e) {
        $pdo->rollBack();
        throw $e;
    }
}

function authenticateUser(string $usuario, string $password): ?array
{
    $stmt = getDbConnection()->prepare('SELECT l.idLogin, l.idUser, l.usuario, l.password, l.rol, u.nombre, u.apellidos FROM users_login l JOIN users_data u ON l.idUser = u.idUser WHERE l.usuario = :usuario LIMIT 1');
    $stmt->execute([':usuario' => $usuario]);
    $user = $stmt->fetch();

    if ($user === false) {
        return null;
    }

    return password_verify($password, $user['password']) ? $user : null;
}

function getUserDataById(int $idUser): ?array
{
    $stmt = getDbConnection()->prepare('SELECT * FROM users_data WHERE idUser = :idUser LIMIT 1');
    $stmt->execute([':idUser' => $idUser]);
    $user = $stmt->fetch();
    return $user === false ? null : $user;
}

function getLoginByUserId(int $idUser): ?array
{
    $stmt = getDbConnection()->prepare('SELECT * FROM users_login WHERE idUser = :idUser LIMIT 1');
    $stmt->execute([':idUser' => $idUser]);
    $login = $stmt->fetch();
    return $login === false ? null : $login;
}

function updateUserData(int $idUser, array $data): bool
{
    $sql = 'UPDATE users_data SET nombre = :nombre, apellidos = :apellidos, email = :email, telefono = :telefono, fecha_nacimiento = :fecha_nacimiento, direccion = :direccion, sexo = :sexo WHERE idUser = :idUser';
    $stmt = getDbConnection()->prepare($sql);

    return $stmt->execute([
        ':nombre' => $data['nombre'],
        ':apellidos' => $data['apellidos'],
        ':email' => $data['email'],
        ':telefono' => $data['telefono'],
        ':fecha_nacimiento' => $data['fecha_nacimiento'],
        ':direccion' => $data['direccion'],
        ':sexo' => $data['sexo'],
        ':idUser' => $idUser,
    ]);
}

function updateUserPassword(int $idUser, string $passwordHash): bool
{
    $sql = 'UPDATE users_login SET password = :password WHERE idUser = :idUser';
    $stmt = getDbConnection()->prepare($sql);
    return $stmt->execute([':password' => $passwordHash, ':idUser' => $idUser]);
}

function fetchAllUsersWithLogin(): array
{
    return getDbConnection()
        ->query('SELECT u.idUser, u.nombre, u.apellidos, u.email, u.telefono, u.fecha_nacimiento, u.direccion, u.sexo, l.usuario, l.rol FROM users_data u JOIN users_login l ON u.idUser = l.idUser ORDER BY u.nombre, u.apellidos')
        ->fetchAll();
}

function getUserWithLoginById(int $idUser): ?array
{
    $stmt = getDbConnection()->prepare('SELECT u.idUser, u.nombre, u.apellidos, u.email, u.telefono, u.fecha_nacimiento, u.direccion, u.sexo, l.usuario, l.rol FROM users_data u JOIN users_login l ON u.idUser = l.idUser WHERE u.idUser = :idUser LIMIT 1');
    $stmt->execute([':idUser' => $idUser]);
    $user = $stmt->fetch();
    return $user === false ? null : $user;
}

function updateUserLogin(int $idUser, string $usuario): bool
{
    $sql = 'UPDATE users_login SET usuario = :usuario WHERE idUser = :idUser';
    $stmt = getDbConnection()->prepare($sql);
    return $stmt->execute([':usuario' => $usuario, ':idUser' => $idUser]);
}

function updateUserRole(int $idUser, string $rol): bool
{
    $sql = 'UPDATE users_login SET rol = :rol WHERE idUser = :idUser';
    $stmt = getDbConnection()->prepare($sql);
    return $stmt->execute([':rol' => $rol, ':idUser' => $idUser]);
}

function deleteUserById(int $idUser): bool
{
    $stmt = getDbConnection()->prepare('DELETE FROM users_data WHERE idUser = :idUser');
    return $stmt->execute([':idUser' => $idUser]);
}

function getNoticiaById(int $idNoticia): ?array
{
    $stmt = getDbConnection()->prepare('SELECT * FROM noticias WHERE idNoticia = :idNoticia LIMIT 1');
    $stmt->execute([':idNoticia' => $idNoticia]);
    $noticia = $stmt->fetch();
    return $noticia === false ? null : $noticia;
}

function getNoticiaByTitle(string $titulo): ?array
{
    $stmt = getDbConnection()->prepare('SELECT * FROM noticias WHERE titulo = :titulo LIMIT 1');
    $stmt->execute([':titulo' => $titulo]);
    $noticia = $stmt->fetch();
    return $noticia === false ? null : $noticia;
}

function createNoticia(array $data): bool
{
    $sql = 'INSERT INTO noticias (titulo, imagen, texto, fecha, idUser) VALUES (:titulo, :imagen, :texto, :fecha, :idUser)';
    $stmt = getDbConnection()->prepare($sql);
    return $stmt->execute([
        ':titulo' => $data['titulo'],
        ':imagen' => $data['imagen'],
        ':texto' => $data['texto'],
        ':fecha' => $data['fecha'],
        ':idUser' => $data['idUser'],
    ]);
}

function updateNoticia(int $idNoticia, array $data): bool
{
    $sql = 'UPDATE noticias SET titulo = :titulo, imagen = :imagen, texto = :texto, fecha = :fecha, idUser = :idUser WHERE idNoticia = :idNoticia';
    $stmt = getDbConnection()->prepare($sql);
    return $stmt->execute([
        ':titulo' => $data['titulo'],
        ':imagen' => $data['imagen'],
        ':texto' => $data['texto'],
        ':fecha' => $data['fecha'],
        ':idUser' => $data['idUser'],
        ':idNoticia' => $idNoticia,
    ]);
}

function deleteNoticia(int $idNoticia): bool
{
    $stmt = getDbConnection()->prepare('DELETE FROM noticias WHERE idNoticia = :idNoticia');
    return $stmt->execute([':idNoticia' => $idNoticia]);
}

function fetchCitasByUser(int $idUser): array
{
    $stmt = getDbConnection()->prepare('SELECT * FROM citas WHERE idUser = :idUser ORDER BY fecha_cita ASC');
    $stmt->execute([':idUser' => $idUser]);
    return $stmt->fetchAll();
}

function getCitaById(int $idCita): ?array
{
    $stmt = getDbConnection()->prepare('SELECT * FROM citas WHERE idCita = :idCita LIMIT 1');
    $stmt->execute([':idCita' => $idCita]);
    $cita = $stmt->fetch();
    return $cita === false ? null : $cita;
}

function createCita(array $data): bool
{
    $sql = 'INSERT INTO citas (idUser, fecha_cita, motivo_cita) VALUES (:idUser, :fecha_cita, :motivo_cita)';
    $stmt = getDbConnection()->prepare($sql);
    return $stmt->execute([
        ':idUser' => $data['idUser'],
        ':fecha_cita' => $data['fecha_cita'],
        ':motivo_cita' => $data['motivo_cita'],
    ]);
}

function updateCita(int $idCita, array $data): bool
{
    $sql = 'UPDATE citas SET fecha_cita = :fecha_cita, motivo_cita = :motivo_cita WHERE idCita = :idCita';
    $stmt = getDbConnection()->prepare($sql);
    return $stmt->execute([
        ':fecha_cita' => $data['fecha_cita'],
        ':motivo_cita' => $data['motivo_cita'],
        ':idCita' => $idCita,
    ]);
}

function deleteCita(int $idCita): bool
{
    $stmt = getDbConnection()->prepare('DELETE FROM citas WHERE idCita = :idCita');
    return $stmt->execute([':idCita' => $idCita]);
}

function fetchProducts(): array
{
    return getDbConnection()
        ->query('SELECT id, nombre, descripcion, precio, imagen, alt_text FROM productos ORDER BY id ASC')
        ->fetchAll();
}

function fetchGallery(): array
{
    return getDbConnection()
        ->query('SELECT id, nombre, descripcion, imagen FROM galeria ORDER BY id ASC')
        ->fetchAll();
}

function saveBudget(array $data): bool
{
    $sql = 'INSERT INTO presupuestos (nombre, apellidos, telefono, email, producto, plazo, extras, total, creado_en) VALUES (:nombre, :apellidos, :telefono, :email, :producto, :plazo, :extras, :total, NOW())';
    $stmt = getDbConnection()->prepare($sql);

    return $stmt->execute([
        ':nombre' => $data['nombre'],
        ':apellidos' => $data['apellidos'],
        ':telefono' => $data['telefono'],
        ':email' => $data['email'],
        ':producto' => $data['producto'],
        ':plazo' => $data['plazo'],
        ':extras' => $data['extras'],
        ':total' => $data['total'],
    ]);
}
