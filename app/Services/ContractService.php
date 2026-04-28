<?php

namespace App\Services;

use Barryvdh\DomPDF\Facade\Pdf;

class ContractService
{
    public static function make($html, array $data)
    {
        // Transforma ['nome' => 'Joao'] em {nome} para o PDF
        foreach ($data as $key => $value) {
            $html = str_replace('{' . $key . '}', $value, $html);
        }

        // Configuração básica de estilo para o contrato
        $styledHtml = "
            <style>
                body { font-family: 'Helvetica', sans-serif; line-height: 1.6; color: #333; }
                h2 { text-align: center; text-transform: uppercase; }
                .content { margin: 20px; text-align: justify; }
                .signature { margin-top: 50px; width: 100%; }
            </style>
            <div class='content'>$html</div>
        ";

        return Pdf::loadHTML($styledHtml)->setPaper('a4', 'portrait');
    }
}