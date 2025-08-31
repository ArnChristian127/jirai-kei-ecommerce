<?php
session_start();
if (isset($_GET['id'])) {
    header("Location: buy_info.php");
    $_SESSION['id'] = $_GET['id'];
    exit();
}
if (isset($_GET['query'])) {
    header("Location: search.php");
    $getSession = $_GET['query'];
    $_SESSION['query'] = $getSession;
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&family=Nunito:ital,wght@0,200..1000;1,200..1000&family=Roboto:ital,wght@0,100..900;1,100..900&family=Winky+Sans:ital,wght@0,300..900;1,300..900&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="styles.css">
    <title>Jirei Kei</title>
</head>
<body>
    <nav class="navbar navbar-dark bg-pink">
        <div class="container d-flex align-items-center gap-2">
            <a class="navbar-brand" href="#">
                <img src="images/logo/jiraikei.png" alt="jirai-kei" width="120" height="50">
            </a>
            <div class="d-flex flex-grow-1" style="max-width: 500px;">
                <form class="d-flex w-100">
                    <div class="input-group">
                        <input class="form-control" type="search" name="query" placeholder="What do you need?">
                        <button class="btn btn-pinkdark" type="submit">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="white" class="bi bi-search-heart" viewBox="0 0 16 16">
                                <path d="M6.5 4.482c1.664-1.673 5.825 1.254 0 5.018-5.825-3.764-1.664-6.69 0-5.018"/>
                                <path d="M13 6.5a6.47 6.47 0 0 1-1.258 3.844q.06.044.115.098l3.85 3.85a1 1 0 0 1-1.414 1.415l-3.85-3.85a1 1 0 0 1-.1-.115h.002A6.5 6.5 0 1 1 13 6.5M6.5 12a5.5 5.5 0 1 0 0-11 5.5 5.5 0 0 0 0 11"/>
                            </svg>
                        </button>
                    </div>
                </form>
            </div>
            <div class="d-flex align-items-center">
                <a href="#">
                    <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="#805360" class="bi bi-facebook me-3" viewBox="0 0 16 16">
                        <path d="M16 8.049c0-4.446-3.582-8.05-8-8.05C3.58 0-.002 3.603-.002 8.05c0 4.017 2.926 7.347 6.75 7.951v-5.625h-2.03V8.05H6.75V6.275c0-2.017 1.195-3.131 3.022-3.131.876 0 1.791.157 1.791.157v1.98h-1.009c-.993 0-1.303.621-1.303 1.258v1.51h2.218l-.354 2.326H9.25V16c3.824-.604 6.75-3.934 6.75-7.951"/>
                    </svg>
                </a>
                <a href="#">
                    <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="#805360" class="bi bi-twitter-x me-3" viewBox="0 0 16 16">
                        <path d="M12.6.75h2.454l-5.36 6.142L16 15.25h-4.937l-3.867-5.07-4.425 5.07H.316l5.733-6.57L0 .75h5.063l3.495 4.633L12.601.75Zm-.86 13.028h1.36L4.323 2.145H2.865z"/>
                    </svg>
                </a>
                <a href="#">
                    <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="#805360" class="bi bi-instagram me-3" viewBox="0 0 16 16">
                        <path d="M8 0C5.829 0 5.556.01 4.703.048 3.85.088 3.269.222 2.76.42a3.9 3.9 0 0 0-1.417.923A3.9 3.9 0 0 0 .42 2.76C.222 3.268.087 3.85.048 4.7.01 5.555 0 5.827 0 8.001c0 2.172.01 2.444.048 3.297.04.852.174 1.433.372 1.942.205.526.478.972.923 1.417.444.445.89.719 1.416.923.51.198 1.09.333 1.942.372C5.555 15.99 5.827 16 8 16s2.444-.01 3.298-.048c.851-.04 1.434-.174 1.943-.372a3.9 3.9 0 0 0 1.416-.923c.445-.445.718-.891.923-1.417.197-.509.332-1.09.372-1.942C15.99 10.445 16 10.173 16 8s-.01-2.445-.048-3.299c-.04-.851-.175-1.433-.372-1.941a3.9 3.9 0 0 0-.923-1.417A3.9 3.9 0 0 0 13.24.42c-.51-.198-1.092-.333-1.943-.372C10.443.01 10.172 0 7.998 0zm-.717 1.442h.718c2.136 0 2.389.007 3.232.046.78.035 1.204.166 1.486.275.373.145.64.319.92.599s.453.546.598.92c.11.281.24.705.275 1.485.039.843.047 1.096.047 3.231s-.008 2.389-.047 3.232c-.035.78-.166 1.203-.275 1.485a2.5 2.5 0 0 1-.599.919c-.28.28-.546.453-.92.598-.28.11-.704.24-1.485.276-.843.038-1.096.047-3.232.047s-2.39-.009-3.233-.047c-.78-.036-1.203-.166-1.485-.276a2.5 2.5 0 0 1-.92-.598 2.5 2.5 0 0 1-.6-.92c-.109-.281-.24-.705-.275-1.485-.038-.843-.046-1.096-.046-3.233s.008-2.388.046-3.231c.036-.78.166-1.204.276-1.486.145-.373.319-.64.599-.92s.546-.453.92-.598c.282-.11.705-.24 1.485-.276.738-.034 1.024-.044 2.515-.045zm4.988 1.328a.96.96 0 1 0 0 1.92.96.96 0 0 0 0-1.92m-4.27 1.122a4.109 4.109 0 1 0 0 8.217 4.109 4.109 0 0 0 0-8.217m0 1.441a2.667 2.667 0 1 1 0 5.334 2.667 2.667 0 0 1 0-5.334"/>
                    </svg>
                </a>
                <button class="btn btn-pinkdark" type="button" style="color: white; padding: 5px 30px;">Login</button>
            </div>
        </div>
    </nav>
    <nav class="navbar navbar-expand-lg bg-pinkdark navbar-dark">
        <div class="container">
            <button class="navbar-toggler ms-auto" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link me-3" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link me-3" href="#">Shop</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link me-3" href="#">Blog</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link me-3" href="#">Gallery</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Contact</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <div id="carouselExample" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#carouselExample" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#carouselExample" data-bs-slide-to="1" aria-label="Slide 2"></button>
            <button type="button" data-bs-target="#carouselExample" data-bs-slide-to="2" aria-label="Slide 3"></button>
        </div>
        <div class="carousel-inner" style="box-shadow: 0px 0px 15px rgb(85, 85, 85);">
            <div class="carousel-item active" data-bs-interval="2000">
                <div class="carrousel-bg-1"></div>
            </div>
            <div class="carousel-item" data-bs-interval="2000">
                <div class="carrousel-bg-2"></div>
            </div>
            <div class="carousel-item" data-bs-interval="2000">
                <div class="carrousel-bg-3"></div>
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>
    <section style="box-shadow: 0px 0px 15px rgb(105, 105, 105);">
        <div class="container py-5 overflow-hidden">
            <div class="row">
                <div class="col-12">
                    <p class="fs-1 fw-bold text-center">Jirai Kei Outfits</p>
                </div>
            </div>
            <div class="row mb-5">
                <div class="col-12 d-flex justify-content-center align-items-center">
                    <form class="d-flex gap-3" id="selectionShop">
                        <button class="btn btn-pinkdark" name="action" value="skirt" type="submit" style="color: white;">Skirt</button>
                        <button class="btn btn-pinkdark" name="action" value="socks" type="submit" style="color: white;">Socks</button>
                        <button class="btn btn-pinkdark" name="action" value="dress" type="submit" style="color: white;">Dress</button>
                    </form>
                </div>
            </div>
            <div class="row">
                <div id="productContainer" class="col-12 col-md-12 d-flex align-items-center justify-content-center gap-5 flex-wrap">
                    <?php include 'shop_datas.php'; ?>
                </div>
            </div>
        </div>
    </section>
    <section style="background-color: #e4b9c3;">
        <div class="container py-5 overflow-hidden">
            <div class="row">
                <div class="col-12">
                    <p class="fs-1 fw-bold text-center">From the blogs</p>
                </div>
            </div>
            <div class="row">
                <div id="blogContainer" class="col-12 col-md-12 d-flex align-items-center justify-content-center gap-5 flex-wrap">
                    <?php include 'blog_datas.php'; ?>
                </div>
            </div>
        </div>
    </section>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/animejs/3.2.1/anime.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="animation.js"></script>
    <script src="ajax.js"></script>
    <script src="functions.js"></script>
</body>
</html>