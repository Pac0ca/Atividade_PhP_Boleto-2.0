<?php
require_once __DIR__ . '/../interfaces/BoletoInterface.php';

abstract class BoletoAbstrato implements BoletoInterface
{
    protected float $valor;
    protected string $dataVencimento;

    public function __construct(float $valor, string $dataVencimento)
    {
        $this->valor = $valor;
        $this->dataVencimento = $dataVencimento;
    }

    public function getValor(): float
    {
        return $this->valor;
    }

    public function getDataVencimento(): string
    {
        return $this->dataVencimento;
    }

    public function renderizar(string $formato): string
    {
        return match (strtolower($formato)) {
            'html' => $this->renderizarHtml(),
            'pdf'  => $this->renderizarPdf(),
            default => throw new InvalidArgumentException("Formato inválido: $formato"),
        };
    }

    abstract protected function renderizarHtml(): string;
    abstract protected function renderizarPdf(): string;
}
