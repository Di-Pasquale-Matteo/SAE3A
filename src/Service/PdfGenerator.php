<?php

namespace App\Jicursum\Service;

require_once __DIR__ . '/../Lib/dompdf/autoload.inc.php';

use Dompdf\Dompdf;
use Dompdf\Options;

class PdfGenerator
{
    public static function genererPdf(array $data): void
    {
        //initialise le pdf
        $options = new Options();
        $options->set('defaultFont', 'Arial');
        $options->set('isRemoteEnabled', true);
        $dompdf = new Dompdf($options);

        //charge un template(vue)
        ob_start();
        extract($data);
        include __DIR__ . '/../vue/etudiant/pdf/avisPoursuites.php';
        $html = ob_get_clean();

        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        //telecharger ou afficher le PDF
        $dompdf->stream("avis_poursuite.pdf", ["Attachment" => false]);
    }
}