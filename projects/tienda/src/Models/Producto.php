<?php
namespace Models;

final class Producto
{
    public function __construct(
        public ?int $id,
        public int $categoriaId,
        public string $nombre,
        public string $descripcion,

        // TODO: descripcion (puede ser NULL)
        // TODO: precio (¡un DECIMAL llega como string!)
        public string $precio,
        public ?string $precioOferta = null,
        public int $stock,
        // TODO: precioOferta (puede ser NULL)
        // TODO: stock
        public bool $activo = true,
        public ?string $imagen = null,
    ) {
    }
    /** El precio de oferta si existe; si no, el precio normal. */
    public function precioFinal(): string
    {
        if($this->enOferta())
            return $this->precioOferta;
        else
            return $this->precio;

        // TODO
    }
    public function enOferta(): bool
    {
        return $this->precioOferta != null;

        // TODO
    }
}