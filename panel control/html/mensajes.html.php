<h1>Mensajes</h1>

<table class="table">
    <tr>
        <th>Nombre Completo</th>
        <th>Email</th>
        <th>Asunto</th>
        <th>Mensaje</th>
    </tr>
    <?php foreach($mensajes as $mensaje): ?>
    <tr class="table-<?= $mensaje['visto'] ? 'success' : 'danger' ?>">
        <td><?= htmlspecialchars($mensaje['nombre_completo']) ?></td>
        <td><?= $mensaje['correo'] ?></td>
        <td><?= $mensaje['asunto'] ?></td>
        <td><?= htmlspecialchars($mensaje['mensaje']) ?></td>
    </tr>
    <?php endforeach; ?>
</table>
