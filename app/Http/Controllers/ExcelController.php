<?php

namespace App\Http\Controllers;

use PhpOffice\PhpSpreadsheet\IOFactory;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExcelController extends Controller
{
    public function reportBM(){
        $arquivo = public_path('arquivos/reptrimestral.xlsx');
        $spreadsheet = IOFactory::load($arquivo);

        // Obter a planilha ativa
        $worksheet = $spreadsheet->getActiveSheet();

        // Editar células específicas
        $worksheet->setCellValue('E34', 'Valor1');
        $worksheet->setCellValue('A12', 'Denominação: GIL MICROCREDITO, EI');
        $worksheet->setCellValue('C1', 'Valor3');

        // Criar a resposta HTTP
        $response = new StreamedResponse(function () use ($spreadsheet) {
            $writer = IOFactory::createWriter($spreadsheet, 'Xlsx');
            $writer->save('php://output');
        });

        $response->headers->set('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        $response->headers->set('Content-Disposition', 'attachment;filename="exemplo_editado.xlsx"');
        $response->headers->set('Cache-Control', 'max-age=0');

        return $response;
    }
}
