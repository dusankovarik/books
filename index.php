<?php

require('DbConnect.php');
require('validation.php');

$message = '';

if ($_POST) {
    $isbn  = $_POST['isbn'] ?? null;
    $firstname = $_POST['firstname'] ?? null;
    $surname = $_POST['surname'] ?? null;
    $title = $_POST['title'] ?? null;
    $description = $_POST['description'] ?? null;

    if (validateInput($isbn) &&
        validateInput($firstname) &&
        validateInput($surname) &&
        validateInput($title) &&
        validateInput($description)) {
        $db = new DbConnect();
        $conn = $db->Connect();
        $sql = '
            INSERT INTO books (isbn, firstname, surname, title, description)
            VALUES (:isbn, :firstname, :surname, :title, :description)
        ';
        if ($stmt = $conn->prepare($sql)) {
            $stmt->bindValue(':isbn', trim($isbn), PDO::PARAM_STR);
            $stmt->bindValue(':firstname', trim($firstname), PDO::PARAM_STR);
            $stmt->bindValue(':surname', trim($surname), PDO::PARAM_STR);
            $stmt->bindValue(':title', trim($title), PDO::PARAM_STR);
            $stmt->bindValue(':description', trim($description), PDO::PARAM_STR);

            $stmt->execute();
            $message = 'Kniha byla úspěšně vložena.';
        } else {
            exit('Error: Could not prepare statement');
        }
    } else {
        $message = 'Vyplňte prosím všechna formulářová pole.';
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="css/bootstrap.min.css" />
    <title>Vkládání knih</title>
</head>
<body>
    <header class="d-flex justify-content-center py-3">
        <ul class="nav nav-pills">
            <li class="nav-item">
                <a href="index.php" class="nav-link active">Vkládání knih</a>
            </li>
            <li class="nav-item">
                <a href="overview.php" class="nav-link">Všechny knihy</a>
            </li>
            <li class="nav-item">
                <a href="search.php" class="nav-link">Vyhledávání</a>
            </li>
        </ul>
    </header>
    <main class="container">
        <h1 class="my-4">Vkládání knih</h1>
        <?php
        if ($message) {
            echo('<p>' . htmlspecialchars($message) . '</p>');
        }
        ?>
        <form method="post">
            <div class="mb-3">
                <label for="isbn" class="form-label">ISBN</label>
                <input type="text" class="form-control" id="isbn" name="isbn" required />
            </div>
            <div class="mb-3">
                <label for="firstname" class="form-label">Jméno autora</label>
                <input type="text" class="form-control" id="firstname" name="firstname" required />
            </div>
            <div class="mb-3">
                <label for="surname" class="form-label">Příjmení autora</label>
                <input type="text" class="form-control" id="surname" name="surname" required />
            </div>
            <div class="mb-3">
                <label for="title" class="form-label">Název knihy</label>
                <input type="text" class="form-control" id="title" name="title" required />
            </div>
            <div class="mb-3">
                <label for="description">Popis</label>
                <textarea class="form-control" id="description" name="description" required></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Vložit</button>
        </form>
    </main>
    <footer class="container-fluid">
        <p class="text-center">&copy; 2025 Dušan Kovářík</p>
    </footer>
    <script src="js/bootstrap.bundle.min"></script>
</body>
</html>