<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Investment_acknowledgement_pdf {
    public function render($investment, $investor) {
        require_once APPPATH . 'third_party/omnipay/vendor/autoload.php';
        // PDF uses physical units: 508 x 285.75 mm equals 1920 x 1080 at 96 DPI.
        $pdf = new \Mpdf\Mpdf(array(
            'mode' => 'utf-8', 'format' => array(508, 285.75),
            'margin_left' => 0, 'margin_right' => 0, 'margin_top' => 0, 'margin_bottom' => 0,
            'default_font' => 'dejavusans', 'tempDir' => APPPATH . 'cache/investment_acknowledgement_pdf'
        ));
        $pdf->SetTitle('Investment Acknowledgement | Medimine');
        $pdf->SetAuthor('Medimine Healthcare Ltd.');
        $pdf->SetDisplayMode('fullpage');
        $escape = function ($value) { return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8'); };
        $reference = $investment['reference'];
        $name = $investment['investor_name'];
        $name = $name ?: 'Investor #' . (int) $investment['staff_id'];
        $logo = FCPATH . 'uploads/hospital_content/logo/1758361065-208096868168ce75e903991!Medimine-logo-369-76.png';
        $brand = is_file($logo) ? '<img src="' . $escape($logo) . '" style="width:104mm;">' : '<span style="font-size:32pt;color:#087f80;">MEDIMINE</span>';
        $issued = (new DateTimeImmutable($investment['generated_at'], new DateTimeZone('Asia/Dhaka')))->format('d F Y');
        $pdf->AddPage();
        $pdf->SetFillColor(255, 253, 246);
        $pdf->Rect(0, 0, 508, 285.75, 'F');
        $pdf->SetDrawColor(14, 66, 113);
        $pdf->SetLineWidth(0.65);
        $pdf->Rect(10, 10, 488, 265.75);
        $pdf->Rect(12, 12, 484, 261.75);
        $pdf->SetDrawColor(35, 144, 154);
        $pdf->Rect(19, 19, 470, 247.75);
        $pdf->SetLineWidth(0.25);
        $pdf->Rect(21, 21, 466, 243.75);
        // Repeated engraved rosettes form a crisp, printable ornamental frame.
        for ($x = 16; $x <= 492; $x += 7) {
            foreach (array(15.5, 270.25) as $y) {
                $pdf->Circle($x, $y, 2.5);
                $pdf->Circle($x, $y, 1.25);
                $pdf->Line($x - 3, $y, $x + 3, $y);
            }
        }
        for ($y = 23; $y <= 263; $y += 7) {
            foreach (array(15.5, 492.5) as $x) {
                $pdf->Circle($x, $y, 2.5);
                $pdf->Circle($x, $y, 1.25);
                $pdf->Line($x, $y - 3, $x, $y + 3);
            }
        }
        $block = function ($html, $x, $y, $width, $height) use ($pdf) {
            $pdf->WriteFixedPosHTML('<div style="font-family:dejavuserif;color:#18364c;text-align:center;">' . $html . '</div>', $x, $y, $width, $height, 'auto');
        };
        $block($brand, 201, 28, 106, 20);
        $block('<div style="font-size:24pt;letter-spacing:3px;">CERTIFICATE OF</div><div style="font-size:34pt;font-weight:bold;">INVESTMENT ACKNOWLEDGEMENT</div>', 36, 51, 436, 32);
        $block('<span style="font-size:13pt;letter-spacing:2px;">THIS IS TO ACKNOWLEDGE THAT</span>', 80, 88, 348, 10);
        // Decorative Medimine medallion; no regulatory accreditation is implied.
        $pdf->SetFillColor(226, 241, 246);
        $pdf->Circle(254, 117, 16, 'DF');
        $pdf->Circle(254, 117, 14);
        $pdf->Circle(254, 117, 12.5);
        for ($angle = 0; $angle < 360; $angle += 10) {
            $radians = deg2rad($angle);
            $pdf->Line(254 + cos($radians) * 16.2, 117 + sin($radians) * 16.2,
                254 + cos($radians) * 18, 117 + sin($radians) * 18);
        }
        $block('<div style="font-size:9pt;">MEDIMINE</div><div style="font-size:13pt;font-weight:bold;">INVESTOR</div><div style="font-size:8pt;">ACKNOWLEDGEMENT</div>', 236, 110, 36, 16);
        $block('<div style="font-size:10pt;text-align:left;line-height:1.7;">CERTIFICATE NO: ' . $escape($reference) . '<br>GENERATED ON: ' . $escape($issued) . '<br>INVESTOR ID: ' . (int) $investment['staff_id'] . '</div>', 326, 106, 135, 25);
        $name_size = mb_strlen($name, 'UTF-8') > 55 ? 24 : 32;
        $block('<div style="font-size:' . $name_size . 'pt;font-style:italic;">' . $escape($name) . '</div>', 58, 143, 392, 21);
        $pdf->Line(83, 165, 425, 165);
        $block('<div style="font-size:15pt;line-height:1.6;">HAS A TOTAL APPROVED INVESTMENT RECORDED WITH</div><div style="font-size:22pt;font-weight:bold;">MEDIMINE HEALTHCARE LTD.</div><div style="font-size:24pt;margin-top:2mm;">BDT ' . number_format((float) $investment['total_amount'], 2) . '</div>', 48, 169, 412, 37);
        $block('<div style="font-size:12pt;line-height:1.7;">TOTAL INVESTMENT ACROSS ALL MEDIMINE BRANCHES<br>Consolidated investment acknowledgement</div>', 56, 209, 396, 18);
        $pdf->Line(64, 242, 173, 242);
        $pdf->Line(335, 242, 444, 242);
        $block('<div style="font-size:11pt;">INVESTOR RELATIONS</div><div style="font-size:9pt;">MEDIMINE HEALTHCARE LTD.</div>', 59, 244, 119, 12);
        $block('<div style="font-size:11pt;">SYSTEM-GENERATED RECORD</div><div style="font-size:9pt;">No handwritten signature required</div>', 330, 244, 119, 12);
        $block('<div style="font-size:8pt;color:#507586;">Investment terms remain subject to the applicable agreement. &nbsp; medimine.com.bd</div>', 126, 258, 256, 6);
        return $pdf->Output('', \Mpdf\Output\Destination::STRING_RETURN);
    }
}
