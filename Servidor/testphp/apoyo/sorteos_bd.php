<?php
// PHP https://www.php.net/manual/es/ref.pdo-mysql.php
// PHP https://www.php.net/manual/es/pdo.prepare.php
// MySQL https://dev.mysql.com/doc/refman/8.4/en/insert-on-duplicate.html

declare(strict_types=1);

function abrirBD(): PDO
{
    if (!class_exists(PDO::class) || !in_array('mysql', PDO::getAvailableDrivers(), true)) {
        throw new RuntimeException('Falta la extensión pdo_mysql.');
    }

    // Valores de ejemplo para desarrollo local. Ajusta aquí los de tu instalación
    // o define CHULETA_MYSQL_DSN, CHULETA_MYSQL_USUARIO y CHULETA_MYSQL_CLAVE.
    $dsn = getenv('CHULETA_MYSQL_DSN') ?: 'mysql:host=127.0.0.1;port=3306;dbname=euromillones;charset=utf8mb4';
    $usuario = getenv('CHULETA_MYSQL_USUARIO') ?: 'root';
    $clave = (string) getenv('CHULETA_MYSQL_CLAVE');

    return new PDO($dsn, $usuario, $clave, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
}

function guardarSorteo(PDO $pdo, string $fecha, array $sorteo): void
{
    // fecha es clave primaria. Si ya hay sorteo para esa fecha, conserva sus valores.
    $sql = 'INSERT INTO sorteos (fecha, n1, n2, n3, n4, n5, e1, e2, reintegro)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
            ON DUPLICATE KEY UPDATE fecha = fecha';
    $consulta = $pdo->prepare($sql);
    $consulta->execute([
        $fecha,
        ...$sorteo['numeros'],
        ...$sorteo['estrellas'],
        $sorteo['reintegro'],
    ]);
}

function buscarSorteo(PDO $pdo, string $fecha): ?array
{
    $consulta = $pdo->prepare(
        'SELECT n1, n2, n3, n4, n5, e1, e2, reintegro FROM sorteos WHERE fecha = ?'
    );
    $consulta->execute([$fecha]);
    $fila = $consulta->fetch();
    if ($fila === false) {
        return null;
    }

    // Deja todos los resultados como enteros para las comparaciones de PHP.
    return [
        'numeros' => [(int) $fila['n1'], (int) $fila['n2'], (int) $fila['n3'], (int) $fila['n4'], (int) $fila['n5']],
        'estrellas' => [(int) $fila['e1'], (int) $fila['e2']],
        'reintegro' => (int) $fila['reintegro'],
    ];
}
