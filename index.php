<?php

header("Content-Type application/json; charset=utf-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET");

require "config.php";
$rota = $_GET["rota"] ?? "teste";
   
function listarAnimais($con){
    $stmt = $con->query("SELECT * FROM Animais");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));

}
function listarEspecie($con){
    $stmt = $con->query("SELECT especie FROM Animais");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}
function listarRacas($con){
    $stmt = $con->query("SELECT raca FROM Animais");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));

}
function calcularIdadeMedia($con){
    $stmt = $con->query("SELECT AVG(idade) AS idade_media FROM Animais");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}

function teste(){
    echo json_encode(["mensagem"=> "Escolha uma rota valida."]);

}
function listarServicos($con){
    $stmt = $con->query("SELECT * FROM servicos");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}
function listarCategorias($con){
    $stmt = $con->query("SELECT categoria FROM servicos");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}
function PrecoMedio($con){
    $stmt = $con->query("SELECT AVG(preco) AS precomedio FROM servicos");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}
function MediaTempo($con){
    $stmt = $con->query("SELECT AVG(duracao_minutos) AS mediatempo FROM Servicos");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}
switch($rota){
    case "animais":
        listarAnimais($con);
        break;
    case "especie":
        listarEspecie($con);
        break;
    case "raca":
        listarRacas($con);
        break;
    case "calcular":
        calcularIdadeMedia($con);
        break;
    case "servicos":
        listarServicos($con);
        break;
    case "categoria":
        listarCategorias($con);
        break;
    case "precomedio":
        PrecoMedio($con);
        break;
    case "mediatempo":
        MediaTempo($con);
        break;
    default:
        teste();
        break;
}
?>