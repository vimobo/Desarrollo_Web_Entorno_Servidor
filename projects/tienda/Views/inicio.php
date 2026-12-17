<h1>Hola</h1>
<table >
    <tr>
        <td>Categoria</td>
        <td>Nombre</td>
        <td>Descripcion</td>
        <td>Precio</td>
        <td>Stock</td>
        <td>Activo</td>
        <td>Imagen</td>
    </tr>

    <?php foreach ($info as $row): ?>

        <tr>

            <td> <?= $row->categoriaId ?></td>
            <td> <?= $row->nombre ?></td>
            <td> <?= $row->descripcion ?></td>
            <td> <?= $row->precio ?></td>
            <td> <?= $row->stock ?></td>
            <td> <?= $row->activo ?></td>
            <td><?= $row->imagen ?? "" ?></td>
        </tr>
    <?php endforeach; ?>
</table>