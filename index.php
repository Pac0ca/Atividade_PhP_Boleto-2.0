<?php
require_once __DIR__ . '/classes/BoletoBancoBrasil.php';
require_once __DIR__ . '/classes/BoletoItau.php';

// Exemplo com Banco do Brasil
$bb = new BoletoBancoBrasil(150.00, "2025-12-15");
echo $bb->gerarCodigoBarras() . PHP_EOL;
echo $bb->renderizar('html') . PHP_EOL;
var_export($bb->validar());
echo PHP_EOL . PHP_EOL;

// Exemplo com Itaú
$itau = new BoletoItau(100.00, "2025-11-10");
echo $itau->gerarCodigoBarras() . PHP_EOL;
echo $itau->renderizar('pdf') . PHP_EOL;
var_export($itau->validar());
echo PHP_EOL;

// Aplicando juros
$itau->aplicarJuros(5);
echo "Novo valor com juros: R$ " . $itau->getValor() . PHP_EOL;
