<?php
declare(strict_types=1);
namespace App\Repositories;
use App\Models\Producto;
interface ProductoRepositoryInterface
{
    /** @return Producto[] */
    public function findAllActivos(): array;
    /** Devuelve null si el producto no existe. */
    public function findById(int $id): ?Producto;
    public function create(Producto $producto): int;
    public function update(Producto $producto): int;
    public function delete(int $id): int;
}