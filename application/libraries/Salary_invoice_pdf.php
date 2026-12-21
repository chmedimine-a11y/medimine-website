<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Salary_invoice_pdf {
    private $temp_dir;

    public function __construct($params = array()) {
        require_once APPPATH . 'third_party/omnipay/vendor/autoload.php';
        $this->temp_dir = isset($params['temp_dir']) ? $params['temp_dir'] : APPPATH . 'cache/salary_invoice_pdf';
    }

    public function render($html, $title) {
        $pdf = new \Mpdf\Mpdf(array(
            'mode' => 'utf-8',
            'format' => 'A4',
            'tempDir' => $this->temp_dir,
            'default_font' => 'freeserif',
            'margin_left' => 16,
            'margin_right' => 16,
            'margin_top' => 15,
            'margin_bottom' => 16
        ));
        $pdf->SetTitle($title);
        $pdf->SetAuthor('Medimine Healthcare Ltd.');
        $pdf->SetHTMLFooter('<div style="text-align:center;color:#607786;font-size:9pt;">Salary Invoice &nbsp; | &nbsp; Page {PAGENO} of {nbpg}</div>');
        $pdf->WriteHTML($html);
        // Supported PDF viewers open their print dialog; other viewers retain their Print control.
        $pdf->SetJS('this.print({bUI:true,bSilent:false,bShrinkToFit:true});');
        return $pdf->Output('', \Mpdf\Output\Destination::STRING_RETURN);
    }
}
