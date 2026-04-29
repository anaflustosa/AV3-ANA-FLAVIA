<?php
include 'conexao.php';
$nome = $_GET ['nome'];
$quantidadeTitulos = $_GET ['quantidadeTitulos'];

$sql = "INSERT INTO TIME (nome,Qtd_titulos) 
        VALUES (:nome, :Qtd_titulos)";
$smt = $conexao->prepare($sql);
$smt->bindParam('nome', $nome);
$smt->bindParam(':Qtd_titulos', $quantidadeTitulos);

$smt->execute();
header('Location:index.php');
?>