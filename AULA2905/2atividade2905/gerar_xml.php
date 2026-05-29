<?php

$agencia = $_POST["agencia"];
$conta = $_POST["conta"];
$cliente = $_POST["cliente"];
$saldo = $_POST["saldo"];
$movimentacao = $_POST["movimentacao"];

$xml = new SimpleXMLElement("<conta_bancaria></conta_bancaria>");

$xml->addChild("agencia", $agencia);
$xml->addChild("conta", $conta);
$xml->addChild("cliente", $cliente);
$xml->addChild("saldo", $saldo);
$xml->addChild("ultima_movimentacao", $movimentacao);

$xml->asXML("conta.xml");

echo "Arquivo XML criado com sucesso!";

?>