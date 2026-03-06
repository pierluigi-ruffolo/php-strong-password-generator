<?php session_start(); ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

</head>

<body class="bg-dark vh-100 d-flex align-items-center">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 text-center">

                <h1 class="mb-4 text-secondary fw-bold">Ecco la tua Password Sicura</h1>

                <div class="card shadow-lg border-0">
                    <div class="card-body p-5">
                        <p class="text-muted mb-4">Copia e conserva la tua password in un luogo sicuro:</p>

                        <div class="p-4 mb-4 bg-light border rounded-3">
                            <h2 class="display-6 font-monospace text-primary mb-0">
                                <?php echo $_SESSION["password"];; ?>
                            </h2>
                        </div>

                        <div class="d-grid gap-2 d-sm-block">
                            <a href="index.php" class="btn btn-primary btn-lg px-5">Genera un'altra password</a>
                        </div>
                    </div>
                </div>

                <p class="mt-4 text-secondary small opacity-75">
                    La sicurezza prima di tutto: non condividere mai la tua password.
                </p>
            </div>
        </div>
    </div>

</body>

</html>