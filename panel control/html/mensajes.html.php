    <h1>Mensajes</h1>
<table class="table">
<tr>
    <th>Nombre Completo</th>
    <th>Correo Electronico</th>
    <th>Asunto</th>
    <th>Mensaje</th>

</tr>
<?php foreach($mensajes as $mensajes): ?>
<tr>
    <td><?= $mensajes["nombre_completo"] ?> </td>
    <td><?= $mensajes["correo"] ?> </td>
    <td><?= $mensajes["asunto"] ?> </td>
    <td><?= $mensajes["mensaje"] ?> </td>

</tr>
<?php endforeach; ?>
</table>