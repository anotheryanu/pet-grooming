<!doctype html>
<html lang="en" data-bs-theme="auto">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="description" content="" />
    <meta
        name="author"
        content="Mark Otto, Jacob Thornton, and Bootstrap contributors" />
    <meta name="generator" content="Astro v5.13.2" />
    <title>Dashboard Template · Bootstrap v5.3</title>
    <link
        rel="canonical"
        href="https://getbootstrap.com/docs/5.3/examples/dashboard/" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <!-- Font Awesome (untuk ikon) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="<?= base_url('themes/global.css') ?>" rel="stylesheet">
    <link href="<?= base_url('themes/css/style.css') ?>" rel="stylesheet">
    <link href="<?= base_url('themes/css/sb-admin-2.css') ?>" rel="stylesheet">
    <link href="<?= base_url('themes/css/sb-admin-2.min.css') ?>" rel="stylesheet">

</head>


<body>
    <div id="wrapper">
        <?= $this->include('layout/navbar'); ?>
        <?= $this->renderSection('content'); ?>
    </div>

    <script src="<?= base_url('themes/js/dashboard.js') ?>"></script>
    <script src="<?= base_url('themes/js/jquery.min.js') ?>"></script>
    <script src="<?= base_url('themes/js/popper.js') ?>"></script>
    <script src="<?= base_url('themes/js/bootstrap.min.js') ?>"></script>
    <script src="<?= base_url('themes/js/main.js') ?> "></script>
</body>

</html>