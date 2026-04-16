<?php

if(!empty($_POST["title"]) && !empty($_POST["artist"]) && !empty($_POST["release_date"]) && !empty($_POST["cover"]) && !empty($_POST["genre"])) {

    $title = $_POST["title"];
    $artist = $_POST["artist"];
    $release_date = $_POST["release_date"];
    $cover = $_POST["cover"];
    $genre = $_POST["genre"];

    $disc_json = file_exists("./discs.json") ? file_get_contents("./discs.json") : "[]";
    $discs = json_decode($disc_json, true) ?: [];

    $discs[] = [
        "title"=> $title,
        "artist"=> $artist,
        "release_date"=> $release_date,
        "cover"=> $cover,
        "genre"=> $genre
    ];

    $discs_json = json_encode($discs, JSON_PRETTY_PRINT);
    file_put_contents("./discs.json", $discs_json);
}

header("Location: ./index.php");

?>
    