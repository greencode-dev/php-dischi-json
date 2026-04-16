<?php

function getDiscs() {
    if (!file_exists("./discs.json")) {
        return [];
    }
    $discs_json = file_get_contents("./discs.json");

    return json_decode($discs_json, true) ?: [];
}

?>