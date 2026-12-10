<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu"
        crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css" />
    <!-- All-in-one (JS + CSS bundled) -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://code.jquery.com/ui/1.13.3/jquery-ui.js"
        integrity="sha256-J8ay84czFazJ9wcTuSDLpPmwpMXOm573OUtZHPQqpEU=" crossorigin="anonymous"></script>

    <style>
        :root {
            --theme-blue: #1769aa;
            --theme-blue-dark: #0c3268;
            --theme-blue-light: #edf5ff;
        }

        body {
            background-color: var(--theme-blue-light);
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        body>.container-fluid {
            display: flex;
            flex: 1;
            flex-direction: column;
        }

        body>.container-fluid>.row:last-child {
            margin-top: auto;
        }

        .app-header {
            background-color: var(--theme-blue-dark);
        }

        .shop-name {
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            font-weight: 700;
            letter-spacing: .04em;
        }

        .header-logo {
            width: 58px;
            height: 58px;
            border: 1px solid rgba(255, 255, 255, .55);
            border-radius: 50%;
            color: #1769aa;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            text-decoration: none;
        }

        .header-logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .app-sidebar {
            background-color: #e1efff;
        }

        .menu-style {
            list-style-type: none;
            padding: 0;
        }

        .menu-style li {
            margin-bottom: 10px;
        }

        .menu-style li a {
            background-color: var(--theme-blue);
            border-radius: 5px;
            color: #fff;
            display: block;
            font-weight: bold;
            padding: 8px;
            text-decoration: none;
        }

        .menu-style li a:hover {
            background-color: var(--theme-blue-dark);
            text-decoration: underline;
        }

        .app-content {
            background-color: #f7faff !important;
        }

        .app-footer {
            background-color: var(--theme-blue-dark);
        }

        .product-card {
            border-color: #d3e4f8;
        }

        .product-card-photo {
            height: 220px;
            width: 100%;
            object-fit: cover;
        }

        .product-photo-placeholder {
            height: 220px;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #e1efff;
            color: #496d96;
        }
    </style>

</head>

<body>
    <!--header-->
    <div class="container-fluid">
        <div class="row">
            <div
                class="col-lg-12 app-header p-3 text-light d-flex align-items-center justify-content-center position-relative">
                <a href="home.php" class="header-logo position-absolute start-0 ms-3">
                    <?php if (is_file(__DIR__ . '/img/logo1.png')) { ?>
                        <img src="img/logo1.png" alt="Logo">
                    <?php } else { ?>
                        <span>Logo</span>
                    <?php } ?>
                </a>
                <h1 class="shop-name mb-0">BandaiHobby</h1>
            </div>
        </div>