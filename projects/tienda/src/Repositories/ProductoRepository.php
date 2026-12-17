<?php
declare(strict_types=1);
namespace App\Repositories;
use App\Core\DataBase;
use App\Models\Producto;
final class ProductoRepository implements ProductoRepositoryInterface
{
    private const COLUMNAS = 'id, categoria_id, nombre, descripcion, precio, precio_oferta, stock, activo, imagen';
    private DataBase $db;
    public function __construct(?DataBase $db = null)
    {
        if ($db == null)
            $this->db = DataBase::getInstancia();
        else
            $this->db = $db;
        // TODO: guarda $db, o DataBase::getInstancia() si es null
    }
    /** @return Producto[] */
    public function findAllActivos(): array
    {
        $productos = [];

        $sql = 'SELECT ' . self::COLUMNAS . ' FROM productos WHERE activo = 1 ORDER BY nombre';
        $this->db->execute($sql);
        $filas = $this->db->fetchAll();

        foreach ($filas as $fila) {
            $productos[] = $this->hidratar($fila);
        }
        return $productos;
    }
    public function findById(int $id): ?Producto
    {
        $sql = 'SELECT ' . self::COLUMNAS . ' FROM productos WHERE id = :id';
        $this->db->execute($sql, ['id' => ['value' => $id]]);
        $row = $this->db->fetchRow();

        if(!$row)
            return null;

        return $this->hidratar($row);
        // TODO: ejecuta con el parámetro :id, lee las filas y devuelve el Producto o null
    }
    /** Convierte una fila de la base de datos en un objeto Producto. */
    private function hidratar(array $fila): Producto
    {

        return new Producto(
            id: (int) $fila['id'],
            categoriaId: (int) $fila['categoria_id'],
            nombre: $fila['nombre'],
            descripcion: $fila['descripcion'],
            precio: $fila['precio'],
            precioOferta: $fila['precio_oferta'],
            stock: $fila['stock'],
            activo: (bool) $fila['activo'],
            imagen: $fila['imagen']
        );
        // TODO: new Producto(...) con argumentos con nombre
    }

    /** CREATE: inserta un producto y devuelve su id. */
    public function create(Producto $producto): int
    {
        $sql = 'INSERT INTO productos (categoria_id, nombre, descripcion, precio, precio_oferta, stock, activo, imagen) VALUES (:categoria_id, :nombre, :descripcion, :precio, :precio_oferta, :stock, :activo, :imagen)';
        // TODO: $this->db->execute($sql, [ ... ocho parámetros con la forma ['value' => ...] ... ]);
        $this->db->execute(
            $sql,
            [
                'categoria_id' => ['value' => $producto->categoriaId],
                'nombre' => ['value' => $producto->nombre],
                'descripcion' => ['value' => $producto->descripcion],
                'precio' => ['value' => $producto->precio],
                'precio_oferta' => ['value' => $producto->precioOferta],
                'stock' => ['value' => $producto->stock],
                'activo' => ['value' => $producto->activo],
                'imagen' => ['value' => $producto->imagen]
            ]
        );
        // TODO: devuelve el id generado
        return $this->db->lastInsertId();
    }

    /** UPDATE: modifica un producto y devuelve las filas modificadas. */
    public function update(Producto $producto): int
    {
        $sql = 'UPDATE productos
        SET categoria_id = :categoria_id, nombre = :nombre, descripcion = :descripcion,
        precio = :precio, precio_oferta = :precio_oferta, stock = :stock,
        activo = :activo, imagen = :imagen
        WHERE id = :id';

        $this->db->execute($sql, [
            'id' => ['value' => $producto->id],
            'categoria_id' => ['value' => $producto->categoriaId],
            'nombre' => ['value' => $producto->nombre],
            'descripcion' => ['value' => $producto->descripcion],
            'precio' => ['value' => $producto->precio],
            'precio_oferta' => ['value' => $producto->precioOferta],
            'stock' => ['value' => $producto->stock],
            'activo' => ['value' => $producto->activo],
            'imagen' => ['value' => $producto->imagen]
        ]);

        return $this->db->affectedRows();

        // TODO: ejecuta con los nueve parámetros (los ocho de create() más :id)
// TODO: devuelve las filas afectadas
    }

    /** DELETE: borra un producto y devuelve las filas borradas. */
    public function delete(int $id): int
    {
        $sql = 'DELETE FROM productos WHERE id = :id';
        // TODO

        $this->db->execute($sql, ['id' => ['value' => $id]]);

        return $this->db->affectedRows();
    }


}