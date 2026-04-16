<?php

require_once("./functions.php");

$discs = getDiscs();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vibely</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body class="bg-body-secondary pb-5">
    <nav class="navbar navbar-dark bg-dark shadow-sm mb-5">
        <div class="container">
            <span class="navbar-brand mb-0 h1 fw-bold text-uppercase">Vibely</span>
        </div>
    </nav>

    <div class="container">
    
        <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4">
        <?php foreach ($discs as $disc) { ?>
            <div class="col">
                <div class="card bg-light-subtle text-light-emphasis h-100 border-0 shadow-sm text-center overflow-hidden">
                    <div class="ratio ratio-1x1">
                        <img class="card-img-top object-fit-cover" src="<?php echo htmlspecialchars($disc['cover']) ?>" alt="<?php echo htmlspecialchars($disc['title']) ?>">
                    </div>
                    <div class="card-body d-flex flex-column justify-content-center">
                        <h6 class="card-title mb-1 fw-bold"><?php echo htmlspecialchars($disc['title']) ?></h6>
                        <p class="card-text mb-1 text-secondary small"><?php echo htmlspecialchars($disc['artist']) ?></p>
                        <p class="card-text mb-0 small text-muted"><?php echo htmlspecialchars($disc['release_date']) ?></p>
                        <div class="mt-3">
                            <span class="badge rounded-pill bg-primary-subtle text-primary border border-primary-subtle"><?php echo htmlspecialchars($disc['genre']) ?></span>
                        </div>
                    </div>
                </div>
            </div>
        <?php } ?>
        </div>
    </div>

    <section class="container mt-5 pt-4">
        <div class="card bg-light-subtle text-light-emphasis border-0 shadow-sm overflow-hidden">
            <div class="card-header bg-white py-3 border-0">
                <h5 class="mb-0 fw-bold">Aggiungi un nuovo album</h5>
            </div>
            <div class="card-body p-4">
            <form action="./server.php" method="POST" class="form">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="title" class="form-label">Titolo</label>
                        <input type="text" class="form-control" id="title" name="title" placeholder="Es: Abbey Road" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="artist" class="form-label">Artista</label>
                        <input type="text" class="form-control" id="artist" name="artist" placeholder="Es: The Beatles" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="release_date" class="form-label">Anno di uscita</label>
                        <input type="text" class="form-control" id="release_date" name="release_date" placeholder="Es: 1969" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="genre" class="form-label">Genere</label>
                        <input type="text" class="form-control" id="genre" name="genre" placeholder="Es: Rock" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="cover" class="form-label">URL Copertina</label>
                        <input type="url" class="form-control" id="cover" name="cover" placeholder="https://placehold.co/600x600" required>
                    </div>
                </div>
                <div class="text-end mt-3">
                    <button type="submit" class="btn btn-primary px-5">Salva album</button>
                </div>
            </form>
            </div>
        </div>
    </section>

</body>
</html>