<?php
require_once __DIR__ . '/../abstratos/BoletoAbstrato.php';
require_once __DIR__ . '/../interfaces/AplicavelJurosInterface.php';

class BoletoItau extends BoletoAbstrato implements AplicavelJurosInterface
{
    public function gerarCodigoBarras(): string
    {
        $valorCentavos = (int) round($this->valor * 100);
        $dt = new DateTime($this->dataVencimento);
        $dataYmd = $dt->format('Ymd');

        return '341' . $valorCentavos . $dataYmd;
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
        return "<div>Boleto Itaú - R$ {$this->valor} - Venc: {$this->dataVencimento}</div>";
    }

    protected function renderizarPdf(): string
    {
        return "[PDF] Boleto Itaú - R$ {$this->valor} - Venc: {$this->dataVencimento}";
    }

    public function aplicarJuros(float $taxa): void
    {
        $this->valor = $this->valor * (1 + $taxa / 100);
    }
}
