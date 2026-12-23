<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? "MyShop Admin" ?></title>
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/admin.css">
</head>
<body class="d-flex flex-column min-vh-100">
    <?php require __DIR__ . "/header.php"; ?>

    <div class="container-fluid flex-grow-1 d-flex flex-column">
        <div class="row flex-grow-1">
            <aside class="col-md-3 col-lg-2 sidebar">
                <?php require __DIR__ . "/sidebar.php"; ?>
            </aside>
            <main class="col-md-9 col-lg-10 p-4">
                <?= $content ?? "" ?>
            </main>
        </div>
    </div>

    <?php require __DIR__ . "/footer.php"; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
