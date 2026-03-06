<?php
session_start();
require_once __DIR__ . "/functions.php";

$error = "";

$use_letters = $_GET["use_letters"] ?? "";
$use_numbers = $_GET["use_numbers"] ?? "";
$use_symbols = $_GET["use_symbols"] ?? "";
if (isset($_GET["lengthPassword"])) {
    if ($_GET["lengthPassword"] === "") {
        $error = "Campo obbligatorio: inserisci la lunghezza della password.";
    } else if (!is_numeric($_GET["lengthPassword"])) {

        $error = "Errore: il valore inserito deve essere un numero intero.";
    } else if ($_GET["lengthPassword"] < 3 || $_GET["lengthPassword"] > 32) {

        $error = "La lunghezza deve essere compresa tra 3 e 32 caratteri.";
    } else {

        $_SESSION["password"] = generaPassword((int)$_GET["lengthPassword"], $use_letters, $use_numbers, $use_symbols);
        header("Location: result.php");
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link href="style.css" rel="stylesheet">
</head>

<body class="bg-dark text-white">
    <header class="py-5">
        <h1 class="text-center display-4 fw-bold text-secondary">Strong Password Generator</h1>
        <h2 class="text-center h3">Genera una password sicura</h2>
    </header>

    <div class="container">
        <?php if ($error != "") { ?>
            <div class="alert alert-info border-0 p-2 mb-4">
                <p class="text-center"> <?php echo $error; ?> </p>
            </div>

        <?php } ?>

        <div class="card text-dark shadow-sm">
            <div class="card-body p-5">

                <form action="index.php" method="GET">

                    <div class="row mb-4">
                        <div class="col-sm-8">
                            <label for="lengthPassword" class="form-label">Lunghezza password:</label>
                        </div>
                        <div class="col-sm-4">
                            <input type="number" name="lengthPassword" class="form-control" id="lengthPassword">
                        </div>
                    </div>
                    <div class="row mb-4">
                        <div class="col-sm-8">
                            <label class="form-label">Includi nel generatore:</label>
                        </div>
                        <div class="col-sm-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="use_letters" id="checkLetters" <?php echo ($use_letters === "on") ? "checked" : ""; ?>>
                                <label class="form-check-label" for="checkLetters">Lettere</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="use_numbers" id="checkNumbers" <?php echo ($use_numbers === "on") ? "checked" : ""; ?>>
                                <label class="form-check-label" for="checkNumbers">Numeri</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="use_symbols" id="checkSymbols" <?php echo ($use_symbols === "on") ? "checked" : ""; ?>>
                                <label class="form-check-label" for="checkSymbols">Simboli</label>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary px-4">Invia</button>
                        <a class="btn btn-primary px-4" href="index.php">Resetta</a>
                    </div>

                </form>

            </div>
        </div>

    </div>

</body>

</html>