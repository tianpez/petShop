<?php
function dd($data) {
    echo "<pre>";
    var_dump($data);
    echo "</pre>";
    die();
}


function formatDate($date) {
    $format = 'd/m/Y';
    $dateTime = new DateTime($date);
    return $dateTime->format($format);
}


function colorEstado($estado) {
    $estado = strtolower($estado);
    $colores = [
        "pendiente" => "warning",
        
        "pagado" => "success",
        "enviado" => "primary",
        "completado" => "dark",
        "cancelado" => "danger",
       
    ];
    return $colores[$estado] ?? "secondary";
}