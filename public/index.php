
<?php
$archivo = __DIR__ . '/../storage/comentarios.json';
$comentarios = [];

if (file_exists($archivo)) {
    $datos = json_decode(file_get_contents($archivo), true);

    if (is_array($datos)) {
        $comentarios = $datos;
    }
}

function escapar($texto) {
    return htmlspecialchars(
        (string)$texto,
        ENT_QUOTES,
        'UTF-8'
    );
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Sistema de Comentarios</title>

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">

    <link rel="stylesheet" href="estilos.css">
</head>
<body>

<nav class="navbar bg-white border-bottom">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">
            Comentarios Web
        </a>
        <a href="#comentarios" class="nav-link">
            Comentarios
        </a>
    </div>
</nav>

<main class="container py-5">
    <div class="contenido mx-auto">

        <h1>Su opinión es importante</h1>

        <p class="text-muted">
            Comparte tu opinión con nosotros.
        </p>

        <?php if (isset($_GET['enviado'])): ?>
            <div class="alert alert-success">
                Comentario enviado correctamente.
            </div>
        <?php endif; ?>

        <form id="formulario" action="guardar.php" method="POST">

            <div class="mb-3">
                <label for="nombre" class="form-label">
                    Su nombre
                </label>

                <input type="text"
                       id="nombre"
                       name="nombre"
                       class="form-control"
                       maxlength="60"
                       required>
            </div>

            <div class="mb-3">
                <label for="comentario" class="form-label">
                    Comentario
                </label>

                <textarea id="comentario"
                          name="comentario"
                          class="form-control"
                          rows="5"
                          maxlength="1000"
                          required></textarea>
            </div>

            <button type="submit" class="btn btn-primary">
                Enviar
            </button>
        </form>

        <section id="comentarios" class="mt-5">

            <span class="badge bg-secondary mb-2">
                <?= count($comentarios) ?> comentarios
            </span>

            <h2>Comentarios recibidos</h2>

            <?php if (empty($comentarios)): ?>
                <p class="text-muted">
                    Todavía no hay comentarios.
                </p>
            <?php endif; ?>

            <?php foreach ($comentarios as $item): ?>
                <div class="comentario">
                    <strong>
                        <?= escapar($item['nombre'] ?? '') ?>
                    </strong>

                    <small class="d-block text-muted">
                        <?= escapar($item['fecha'] ?? '') ?>
                    </small>

                    <p class="mb-0 mt-2">
                        <?= nl2br(escapar($item['comentario'] ?? '')) ?>
                    </p>
                </div>
            <?php endforeach; ?>

        </section>
    </div>
</main>

<script src="validacion.js"></script>

</body>
</html>
