<?php
namespace App\Traits;

use TCPDF;

trait PDFGeneratorTrait {
    
    public function generarPDFProductos($productos, $titulo_filtro) {
        $pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8');
        
        $pdf->SetCreator('Sistema de Productos');
        $pdf->SetAuthor('Tu Empresa');
        $pdf->SetTitle('Lista de Productos');
        $pdf->SetSubject('Productos');
        $pdf->SetHeaderData('', 0, 'Lista de Productos', date('d/m/Y H:i'));
        $pdf->setHeaderFont(['helvetica', '', 10]);
        $pdf->setFooterFont(['helvetica', '', 8]);
        $pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);
        $pdf->SetMargins(15, 27, 15);
        $pdf->SetHeaderMargin(5);
        $pdf->SetFooterMargin(10);
        $pdf->SetAutoPageBreak(true, 25);
        $pdf->SetFont('helvetica', '', 10);
        $pdf->AddPage();

        $html = '<h1 style="text-align:center; color:#333;">Lista de Productos</h1>';
        $html .= '<p style="text-align:center; color:#666; margin-bottom:15px;">' . $titulo_filtro . '</p>';
        
        if(count($productos) > 0) {
            $html .= '<table border="1" cellpadding="5" cellspacing="0" style="width:100%;">';
            $html .= '<thead>
                        <tr style="background-color:#4CAF50; color:white;">
                            <th width="8%"><strong>ID</strong></th>
                            <th width="22%"><strong>Nombre</strong></th>
                            <th width="30%"><strong>Descripción</strong></th>
                            <th width="12%"><strong>Precio</strong></th>
                            <th width="10%"><strong>Stock</strong></th>
                            <th width="18%"><strong>Fecha</strong></th>
                        </tr>
                      </thead><tbody>';

            $total_productos = 0;
            $valor_total = 0;

            foreach($productos as $prod) {
                $html .= '<tr>
                    <td>' . $prod['id'] . '</td>
                    <td>' . htmlspecialchars($prod['nombre']) . '</td>
                    <td>' . htmlspecialchars($prod['descripcion']) . '</td>
                    <td>$' . number_format($prod['precio'], 2) . '</td>
                    <td>' . $prod['stock'] . '</td>
                    <td>' . date('d/m/Y', strtotime($prod['fecha_creacion'])) . '</td>
                </tr>';
                $total_productos += $prod['stock'];
                $valor_total += ($prod['precio'] * $prod['stock']);
            }

            $html .= '</tbody></table>';
            $html .= '<div style="margin-top:20px; padding:10px; background-color:#f0f0f0;">';
            $html .= '<p><strong>Total registros:</strong> ' . count($productos) . '</p>';
            $html .= '<p><strong>Total unidades:</strong> ' . $total_productos . '</p>';
            $html .= '<p><strong>Valor inventario:</strong> $' . number_format($valor_total, 2) . '</p>';
            $html .= '</div>';
        } else {
            $html .= '<p style="text-align:center; padding:30px;">No se encontraron productos.</p>';
        }

        $pdf->writeHTML($html, true, false, true, false, '');
        $pdf->Output('productos_' . date('Y-m-d_His') . '.pdf', 'I');
        exit;
    }
}