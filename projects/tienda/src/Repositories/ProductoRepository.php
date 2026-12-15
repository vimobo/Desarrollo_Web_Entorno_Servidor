<?php
declare(strict_types=1);
namespace Repositories;
use Core\DataBase;
use Models\Producto;
final class ProductoRepository implements ProductoRepositoryInterface
{
    private const COLUMNAS = 'id, categoria_id, nombre, descripcion, precio, precio_oferta, stock, activo, imagen';
    private DataBase $db;
    public function __construct(?DataBase $db = null)
    {
        if ($db == null)
            $this->db = DataBase::getInstancia();
        // TODO: guarda $db, o DataBase::getInstancia() si es null
    }
    /** @return Producto[] */
    public function findAllActivos(): array
    {
        $sql = 'SELECT ' . self::COLUMNAS . ' FROM productos WHERE activo = 1 ORDER BY nombre';
        $this->db->execute($sql);

        $filas = $this->db->fetchAll();

        foreach ($filas as $fila) {
            $productos[] = $this->hidratar($fila);
        }
    }
    public function findById(int $id): ?Producto
    {
        $sql = 'SELECT ' . self::COLUMNAS . ' FROM productos WHERE id = :id';
        $this->db->execute($sql, [$id]);
        $this->db->fetchRow();
        // TODO: ejecuta con el parámetro :id, lee las filas y devuelve el Producto o null
    }
    /** Convierte una fila de la base de datos en un objeto Producto. */
    private function hidratar(array $fila): Producto
    {

        return new Producto(
            id: $fila['id'],
            categoriaId: $fila['categoria_id'],
            nombre: $fila['nombre'],
            descripcion: $fila['descripcion'],
            precio: $fila['precio'],
            precioOferta: $fila['precio_oferta'],
            stock: $fila['stock'],
            activo: $fila['activo'],
            imagen: $fila['imagen']
        );
        // TODO: new Producto(...) con argumentos con nombre
    }
}