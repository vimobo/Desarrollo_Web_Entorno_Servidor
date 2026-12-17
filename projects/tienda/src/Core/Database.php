<?php
declare(strict_types=1);
namespace App\Core;

use Dotenv\Dotenv;
use InvalidArgumentException;
use PDO;
use PDOException;
use PDOStatement;
use RuntimeException;

final class DataBase
{
    private ?PDO $connection = null;
    private ?PDOStatement $stmt = null;
    private static ?DataBase $instance = null;

    private readonly string $host;
    private readonly string $user;
    private readonly string $password;
    private readonly string $db;
    private readonly string $charset;

    private function __construct(

    ) {

        $this->host = $_ENV["DB_HOST"];
        $this->user = $_ENV["DB_USER"];
        $this->password = $_ENV["DB_PASSWORD"];
        $this->db = $_ENV["DB_DATABASE"];
        $this->charset = $_ENV["DB_CHARSET"];
        
        $this->connection = $this->connect();
    }

    private function connect(): PDO
    {
        try {
            $dsn = 'mysql:host=' . $this->host . ';dbname=' . $this->db . ';charset=' . $this->charset;

            $opciones = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ];

            return new PDO($dsn, $this->user, $this->password, $opciones);
        } catch (PDOException $e) {
            // Mensaje genérico para el usuario; el detalle queda en "previous" para el log
            throw new RuntimeException('Connection failed', previous: $e);
        }
    }

    public static function getInstancia(): static
    {
        return self::$instance ??= new static();
    }

    /** Devuelve la conexión o lanza una excepción clara si ya se cerró. */
    private function conexion(): PDO
    {
        return $this->connection ?? throw new RuntimeException('La conexión está cerrada.');
    }

    // ------------------------------------------------------------
    // Paso 2: ejecutar
    // ------------------------------------------------------------

    /**
     * Ejecuta una sentencia con parámetros.
     * Formato: [':id' => ['value' => 5], ':n' => ['value' => 'x', 'type' => PDO::PARAM_STR]]
     */
    public function execute(string $sql, array $params = []): bool
    {
        $this->stmt = $this->conexion()->prepare($sql);

        foreach ($params as $key => $data) {
            // array_key_exists y no isset: null es un valor válido
            if (!is_array($data) || !array_key_exists('value', $data)) {
                throw new InvalidArgumentException("Parámetro '$key' no válido: debe ser un array con la clave 'value'.");
            }

            $value = $data['value'];

            $type = $data['type'] ?? match (true) {
                is_null($value) => PDO::PARAM_NULL,
                is_bool($value) => PDO::PARAM_BOOL,
                is_int($value) => PDO::PARAM_INT,
                default => PDO::PARAM_STR,
            };

            $this->stmt->bindValue($key, $value, $type);
        }

        return $this->stmt->execute();
    }

    // ------------------------------------------------------------
    // Paso 3: leer resultados
    // ------------------------------------------------------------

    /** Todos los registros del último execute() como array asociativo. */
    public function fetchAll(): array
    {
        if ($this->stmt === null) {
            return [];
        }

        $filas = $this->stmt->fetchAll();
        $this->stmt->closeCursor();
        $this->stmt = null;

        return $filas;
    }

    /** Siguiente registro del último execute(), o null si no quedan. */
    public function fetchRow(): array|null
    {
        if ($this->stmt === null) {
            return null;
        }

        $fila = $this->stmt->fetch();

        if ($fila === false) {
            $this->stmt->closeCursor();
            $this->stmt = null;
            return null;
        }

        return $fila;
    }

    // ------------------------------------------------------------
    // Paso 4: último id y filas afectadas
    // ------------------------------------------------------------

    /** ID del último registro insertado (PDO lo devuelve como string). */
    public function lastInsertId(): int
    {
        return (int) $this->conexion()->lastInsertId();
    }

    /** Número de filas afectadas por el último execute(); 0 si no hay sentencia activa. */
    public function affectedRows(): int
    {
        return $this->stmt?->rowCount() ?? 0;
    }

    // ------------------------------------------------------------
    // Paso 5: transacciones
    // ------------------------------------------------------------

    public function beginTransaction(): void
    {
        try {
            $this->conexion()->beginTransaction();
        } catch (PDOException $e) {
            throw new RuntimeException('Error al iniciar la transacción.', previous: $e);
        }
    }

    public function commit(): void
    {
        try {
            $this->conexion()->commit();
        } catch (PDOException $e) {
            throw new RuntimeException('Error al confirmar la transacción.', previous: $e);
        }
    }

    public function rollBack(): void
    {
        try {
            $this->conexion()->rollBack();
        } catch (PDOException $e) {
            throw new RuntimeException('Error al revertir la transacción.', previous: $e);
        }
    }

    public function inTransaction(): bool
    {
        return $this->connection !== null && $this->connection->inTransaction();
    }

    // ------------------------------------------------------------
    // Paso 6: cerrar
    // ------------------------------------------------------------

    public function close(): void
    {
        $this->stmt = null;
        $this->connection = null;

        // Si no se reinicia, getInstancia() devolvería esta instancia ya cerrada
        if (self::$instance === $this) {
            self::$instance = null;
        }
    }
}
