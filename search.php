<?php

require('DbConnect.php');
require('validation.php');

$wasSearching = false;

if ($_POST) {
    $db = new DbConnect();
    $conn = $db->Connect();

    $firstname = $_POST['firstname'] ?? null;
    $surname = $_POST['surname'] ?? null;
    $title = $_POST['title'] ?? null;
    $isbn  = $_POST['isbn'] ?? null;

    $conditions = [];
    $params = [];

    if (validateInput($isbn)) {
        $conditions[] = 'isbn = :isbn';
        $params[':isbn'] = trim($isbn);
    }
    if (validateInput($firstname)) {
        $conditions[] = 'firstname = :firstname';
        $params[':firstname'] = trim($firstname);
    }
    if (validateInput($surname)) {
        $conditions[] = 'surname = :surname';
        $params[':surname'] = trim($surname);
    }
    if (validateInput($title)) {
        $conditions[] = 'title = :title';
        $params[':title'] = trim($title);
    }

    if ($conditions) {
        $sql = 'SELECT * FROM books WHERE ' . implode(' OR ', $conditions);

        if ($stmt = $conn->prepare($sql)) {
            foreach ($params as $key => $value) {
                $stmt->bindValue($key, $value, PDO::PARAM_STR);
            }

            $stmt->execute();

            $books = $stmt->fetchAll(PDO::FETCH_ASSOC);
            $wasSearching = true;
        } else {
            exit('Error: Could not prepare statement');
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="css/bootstrap.min.css" />
    <title>Vyhledávání knih</title>
</head>
<body>
    <header class="d-flex justify-content-center py-3">
        <ul class="nav nav-pills">
            <li class="nav-item">
                <a href="index.php" class="nav-link">Vkládání knih</a>
            </li>
            <li class="nav-item">
                <a href="overview.php" class="nav-link">Všechny knihy</a>
            </li>
            <li class="nav-item">
                <a href="search.php" class="nav-link active">Vyhledávání</a>
            </li>
        </ul>
    </header>
    <main class="container">
        <h1 class="my-4">Vyhledávání</h1>
        <form method="post">
            <div class="mb-3">
                <label for="firstname" class="form-label">Jméno autora</label>
                <input type="text" class="form-control" id="firstname" name="firstname" />
            </div>
            <div class="mb-3">
                <label for="surname" class="form-label">Příjmení autora</label>
                <input type="text" class="form-control" id="surname" name="surname" />
            </div>
            <div class="mb-3">
                <label for="title" class="form-label">Název knihy</label>
                <input type="text" class="form-control" id="title" name="title" />
            </div>
            <div class="mb-3">
                <label for="isbn" class="form-label">ISBN</label>
                <input type="text" class="form-control" id="isbn" name="isbn" />
            </div>
            <button type="submit" class="btn btn-primary">Vyhledat</button>
        </form>
        <?php
        if ($wasSearching) {
            if ($books) { ?>
                <h2 class="my-4">Výsledky vyhledávání</h2>
                <?php
                foreach ($books as $book) { ?>
                <div>
                    <table class="table">
                        <tbody>
                            <tr>
                                <th>Název</th>
                                <th><?= htmlspecialchars($book['title']) ?></th>
                            </tr>
                            <tr>
                                <th>Autor</th>
                                <td><?= htmlspecialchars($book['firstname']) ?>
                                <?= htmlspecialchars($book['surname']) ?></td>
                            </tr>
                            <tr>
                                <th>Popis</th>
                                <td><?= htmlspecialchars($book['description']) ?></td>
                            </tr>
                            <tr>
                                <th>ISBN</th>
                                <td><?= htmlspecialchars($book['isbn']) ?></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <br />
                <?php
                }
            } else { ?>
                <p class="my-4">Nebyly nalezeny žádné knihy.</p>
            <?php
            } 
            ?>
        <?php
        }
        ?>
    </main>
    <footer class="container-fluid">
        <p class="text-center">&copy; 2025 Dušan Kovářík</p>
    </footer>
    <script src="js/bootstrap.bundle.min"></script>
</body>
</html>