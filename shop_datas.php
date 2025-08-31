<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "jiraikei_core";
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$query = null;
$res = null;
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $action = $_POST["action"] ?? '';
    if ($action == "skirt") {
        $query = "SELECT * FROM shop_info WHERE type='skirt'";
    } elseif ($action == "dress") {
        $query = "SELECT * FROM shop_info WHERE type='dress'";
    } elseif ($action == "socks") {
        $query = "SELECT * FROM shop_info WHERE type='socks'";
    }
    $res = $conn->query($query);
}
else {
    $res = $conn->query("SELECT * FROM shop_info WHERE type='skirt'");
}
if ($res->num_rows > 0) {
    while ($row = $res->fetch_assoc()) {
        echo '
            <div class="card staggering shoppe-card" style="width: 18rem;">
                <img src="images/pics-data/'.$row['id'].'.jpg" class="card-img-top">
                <div class="card-body card-pink">
                    <h5 class="card-title">'.$row['title_name'].'</h5>
                    <p class="card-text"><span class="fw-bold">Price: </span>₱'.$row['price'].'.00</p>
                    <form method="GET">
                        <button type="submit" class="btn btn-pinkdark" style="color: white;" name="id" value="'.$row['id'].'">
                            Check it here
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="white" class="bi bi-cart-dash" viewBox="0 0 16 16">
                                <path d="M6.5 7a.5.5 0 0 0 0 1h4a.5.5 0 0 0 0-1z"/>
                                <path d="M.5 1a.5.5 0 0 0 0 1h1.11l.401 1.607 1.498 7.985A.5.5 0 0 0 4 12h1a2 2 0 1 0 0 4 2 2 0 0 0 0-4h7a2 2 0 1 0 0 4 2 2 0 0 0 0-4h1a.5.5 0 0 0 .491-.408l1.5-8A.5.5 0 0 0 14.5 3H2.89l-.405-1.621A.5.5 0 0 0 2 1zm3.915 10L3.102 4h10.796l-1.313 7zM6 14a1 1 0 1 1-2 0 1 1 0 0 1 2 0m7 0a1 1 0 1 1-2 0 1 1 0 0 1 2 0"/>
                            </svg>
                        </button>
                    </form>
                </div>
            </div>
        ';
    }
}?>