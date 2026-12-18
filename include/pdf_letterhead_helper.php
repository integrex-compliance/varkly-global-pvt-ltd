<?php

/**
 * Shared letterhead renderer matching the Certification Service Agreement (Csa.php) theme.
 *
 * Renders:
 * - Left: VARKLY GLOBAL PRIVATE LIMITED (Times Bold 15pt, #6B82A6) + 2-line Registered Office address
 * - Right: Varkly logo (varkley-logo.png)
 * - Horizontal divider across page width at y = 16.8mm
 * - Optional centered document subtitle(s) below the divider line
 */
if (!function_exists('renderVarklyPdfLetterhead')) {
    function renderVarklyPdfLetterhead(
        TCPDF $pdf,
        $subtitle = '',
        $subtitle2 = '',
        $subtitleFontSize = 11.5,
        array $subtitleColor = [16, 14, 63],
        $rightText = ''
    ) {
        $pageWidth = $pdf->getPageWidth();
        $marginX = 15;
        $logoWidth = 13.5;
        $logoX = $pageWidth - $marginX - $logoWidth - 1.5;

        $logoFile = dirname(__DIR__) . '/imageused/varkley-logo.png';
        if (@file_exists($logoFile)) {
            $pdf->Image($logoFile, $logoX, 2.5, $logoWidth, $logoWidth, 'PNG', '', 'T', false, 500, '', false, false, 0, false, false, false);
        }

        // Company Name - Left aligned, uppercase, serif bold, slate-blue (#6B82A6)
        $textWidth = max(120, $logoX - $marginX - 4);
        $pdf->SetFont('times', 'B', 15);
        $pdf->SetTextColor(107, 130, 166);
        $pdf->SetXY($marginX, 3.5);
        $pdf->Cell($textWidth, 5.5, 'VARKLY GLOBAL PRIVATE LIMITED', 0, false, 'L', 0, '', 0, false, 'T', 'M');

        // Registered Office Address - 2 lines, Left aligned, gray/charcoal (#555555)
        $pdf->SetFont('helvetica', '', 7.2);
        $pdf->SetTextColor(85, 85, 85);
        $pdf->SetXY($marginX, 9.2);
        $pdf->Cell($textWidth, 3.2, 'Registered Office: Office No.C-3, Building F, Stilt Floor, Suryoday Complex, Kalbhornagar,', 0, false, 'L', 0, '', 0, false, 'T', 'M');

        $pdf->SetXY($marginX, 12.4);
        $pdf->Cell($textWidth, 3.2, 'Chinchwad, Tahsil-Haveli, Dist-Pune- 411019, Maharashtra, India.', 0, false, 'L', 0, '', 0, false, 'T', 'M');

        // Divider Line across page width (below both address and logo)
        $pdf->SetLineStyle(['width' => 0.5, 'color' => [130, 130, 130]]);
        $pdf->Line($marginX, 16.8, $pageWidth - $marginX, 16.8);

        // Optional document subtitle(s) below the divider line
        $contentWidth = $pageWidth - (2 * $marginX);
        if ($subtitle !== '') {
            $pdf->SetFont('helvetica', 'B', $subtitleFontSize);
            $pdf->SetTextColor($subtitleColor[0], $subtitleColor[1], $subtitleColor[2]);
            $pdf->SetXY($marginX, 18.0);
            $pdf->Cell($contentWidth, 6.0, $subtitle, 0, false, 'C', 0, '', 0, false, 'T', 'M');
        }

        if ($rightText !== '') {
            $pdf->SetFont('helvetica', '', 8.5);
            $pdf->SetTextColor(85, 85, 85);
            $pdf->SetXY($pageWidth - $marginX - 28, 18.0);
            $pdf->Cell(28, 6.0, $rightText, 0, false, 'R', 0, '', 0, false, 'T', 'M');
        }

        if ($subtitle2 !== '') {
            $pdf->SetFont('helvetica', 'B', $subtitleFontSize);
            $pdf->SetTextColor($subtitleColor[0], $subtitleColor[1], $subtitleColor[2]);
            $pdf->SetXY($marginX, 23.5);
            $pdf->Cell($contentWidth, 5.5, $subtitle2, 0, false, 'C', 0, '', 0, false, 'T', 'M');
        }

        $pdf->SetTextColor(0, 0, 0);
    }
}
