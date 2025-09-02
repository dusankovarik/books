<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="css/bootstrap.min.css" />
    <title>Přehled knih</title>
</head>
<body>
    <header class="d-flex justify-content-center py-3">
        <ul class="nav nav-pills">
            <li class="nav-item">
                <a href="index.php" class="nav-link">Vkládání knih</a>
            </li>
            <li class="nav-item">
                <a href="overview.php" class="nav-link active">Všechny knihy</a>
            </li>
            <li class="nav-item">
                <a href="search.php" class="nav-link">Vyhledávání</a>
            </li>
        </ul>
    </header>
    <main class="container">
        <h1 class="my-4">Všechny knihy</h1>
        <?php
        require 'DbConnect.php';
        $db = new DbConnect();
        $conn = $db->Connect();
        
        $sql = 'SELECT * FROM books';
        $stmt = $conn->prepare($sql);
        $stmt->execute();

        $books = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($books as $book) { ?>
            <div>
                <table class="table table-light table-striped">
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
        <?php } ?>
    </main>
    <footer class="container-fluid">
        <p class="text-center">&copy; 2025 Dušan Kovářík</p>
    </footer>
    <script src="js/bootstrap.bundle.min"></script>
</body>
</html>