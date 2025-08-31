<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "jiraikei_core";
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$res = $conn->query("SELECT * FROM blogs_info");
if ($res->num_rows > 0) {
    while ($row = $res->fetch_assoc()) {
        echo '
            <div class="card staggering shoppe-card pink-card-border" style="width: 18rem;">
                <img src="images/blogs-data/'.$row['blog_id'].'.jpg" class="card-img-top">
                <div class="card-body card-pinkdark">
                    <h5 class="card-title">'.$row['blog_title'].'</h5>
                    <div class="d-flex align-items-center gap-3">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-calendar-heart" viewBox="0 0 16 16">
                            <path fill-rule="evenodd" d="M4 .5a.5.5 0 0 0-1 0V1H2a2 2 0 0 0-2 2v11a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V3a2 2 0 0 0-2-2h-1V.5a.5.5 0 0 0-1 0V1H4zM1 14V4h14v10a1 1 0 0 1-1 1H2a1 1 0 0 1-1-1m7-6.507c1.664-1.711 5.825 1.283 0 5.132-5.825-3.85-1.664-6.843 0-5.132"/>
                        </svg>
                        <p class="card-text">'.$row['date'].'.</p>
                    </div>
                </div>
            </div>
        ';
    }
}
?>