<?php

namespace App\Actions\Documents;

use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Contracts\View\View;

class RenderPdf
{
    public function fromView(View $view, string $filename): \Symfony\Component\HttpFoundation\Response
    {
        $options = new Options;
        $options->set('isRemoteEnabled', false);
        $options->set('defaultFont', 'DejaVu Sans');

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($view->render(), 'UTF-8');
        $dompdf->setPaper('A4');
        $dompdf->render();

        return response($dompdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="'.$filename.'"',
        ]);
    }

    public function storeFromView(View $view, string $path): string
    {
        $options = new Options;
        $options->set('isRemoteEnabled', false);
        $options->set('defaultFont', 'DejaVu Sans');

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($view->render(), 'UTF-8');
        $dompdf->setPaper('A4');
        $dompdf->render();

        \App\Support\MediaStorage::disk()->put($path, $dompdf->output());

        return $path;
    }
}
