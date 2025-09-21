<?php
require_once __DIR__ . '/../abstratos/BoletoAbstrato.php';

class BoletoBancoBrasil extends BoletoAbstrato
{
    public function gerarCodigoBarras(): string
    {
        $valorCentavos = (int) round($this->valor * 100);
        $dt = new DateTime($this->dataVencimento);
        $dataYmd = $dt->format('Ymd');

        return '001' . $valorCentavos . $dataYmd;
    }

    public function validar(): bool
    {
        if ($this->valor <= 0) {
            return false;
        }

        $venc = new DateTime($this->dataVencimento);
        $hoje = new DateTime('now');

        return $venc > $hoje;
    }

    protected function renderizarHtml(): string
    {
        return "<div>Boleto BB - R$ {$this->valor} - Venc: {$this->dataVencimento}</div>";
    }

    protected function renderizarPdf(): string
    {
        return "[PDF] Boleto BB - R$ {$this->valor} - Venc: {$this->dataVencimento}";
    }
}
