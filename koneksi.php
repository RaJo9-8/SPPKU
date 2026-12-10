<?php

try {
    $koneksi_database = mysqli_connect("localhost", "root", "", "sppku");

} catch ( Exception $e ) {

    include "database_error.html";
    die();
}