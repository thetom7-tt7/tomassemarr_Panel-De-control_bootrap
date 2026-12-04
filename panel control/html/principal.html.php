<div class="bg-body-tertiary p-5 rounded">
    <h1>Bienvenido <?= $_SESSION['usuario'] ?></h1>
    <p class="lead">
        Último login: <?= $_SESSION['ultimo_login'] ?>
    </p>
    <a
        class="btn btn-lg btn-primary"
        href="../components/navbar"
        role="button">View navbar docs &raquo;</a>
</div>
