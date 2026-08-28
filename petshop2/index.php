<?php
//LÒGICA DE NEGOCIO

require "config.php"; //IMPORTAR CODIGO

$rota = $_GET["rota"] ?? "teste";

//LISTAR ANIMAIS
function listarAnimais($con){
    $stmt = $con->query("SELECT * FROM Animais");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}

//LISTAR RAÇAS
function listarRacas($con){
    $stmt = $con->query("SELECT raca FROM Animais");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}

//LISTAR ESPÉCIES
function listarEspecies($con){
    $stmt = $con->query("SELECT especie FROM Animais");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}

//LISTAR SERVIÇOS
function listarServicos($con){
    $stmt = $con->query("SELECT * FROM servicos");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}

//LISTAR CATEGORIAS
function listarCategorias($con){
    $stmt = $con->query("SELECT categoria FROM servicos");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}
//CALCULAR IDADE MÉDIA
function calcularIdadeMedia($con){
    $stmt = $con->query("SELECT AVG(idade) AS idade_media FROM Animais");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}

//CALCULAR PREÇO
function calcularPreco($con){
    $stmt = $con->query("SELECT preco AS preco FROM Servicos");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}

//CALCULAR DURAÇÃO
function calcularDuracao($con){
    $stmt = $con->query("SELECT AVG(duracao_minutos) AS duracao FROM Servicos");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}

//ROTA
switch ($rota){

    case "animais":
        listarAnimais($con);
        break;

    case "racas":
        listarRacas($con);
        break;

    case "especies":
        listarEspecies($con);
        break;
    
    case "servicos":
        listarServicos($con);
        break;
    
    case "categorias":
        listarCategorias($con);
        break;

    case "mediaidade":
        calcularIdadeMedia($con);
        break;
    
    case "preco":
        calcularPreco($con);
        break;

    case "duracao":
        calcularDuracao($con);
        break;

    default:
        echo json_encode(["erro" => "Escolha uma rota válida"]);
}

?>
