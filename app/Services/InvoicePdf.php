<?php

namespace App\Services;

class InvoicePdf
{
    private array $pages = [];
    private int $w = 595;
    private int $h = 842;

    public function streamInvoice(array $invoice): void
    {
        $this->pages = [];
        $this->addInvoicePage($invoice);
        $this->output('GreenLoop-INV-' . (int)$invoice['id'] . '.pdf');
    }

    public function streamMonthPack(array $invoices, string $month): void
    {
        $this->pages = [];
        foreach ($invoices as $invoice) {
            $this->addInvoicePage($invoice);
        }
        $safe = preg_replace('/[^0-9A-Za-z\-]/', '', $month) ?: 'month';
        $this->output('GreenLoop-Invoices-' . $safe . '.pdf');
    }

    public function streamCollectionReport(array $rows, array $meta = []): void
    {
        $this->pages = [];
        $ops = '';
        $ops .= $this->rect(0, 0, $this->w, 92, [16, 40, 32]);
        $ops .= $this->rect(0, 92, $this->w, 6, [194, 160, 69]);
        $ops .= $this->text(40, 38, 'GREENLOOP', 22, true, [255, 255, 255]);
        $ops .= $this->text(40, 62, 'Collection report by category', 10, false, [220, 228, 222]);
        $ops .= $this->text(360, 36, 'REPORT', 16, true, [194, 160, 69]);
        $ops .= $this->text(360, 58, date('d M Y'), 11, false, [255, 255, 255]);

        $ops .= $this->text(40, 128, 'Collected pickups  ' . (string)($meta['collected'] ?? '0'), 11, false, [16, 40, 32]);
        $ops .= $this->text(280, 128, 'Wallet payouts  Rs. ' . number_format((float)($meta['paid_out'] ?? 0), 2), 11, false, [16, 40, 32]);

        $ops .= $this->rect(40, 150, 515, 28, [26, 60, 32]);
        $ops .= $this->text(52, 168, 'Category', 10, true, [255, 255, 255]);
        $ops .= $this->text(320, 168, 'Kg', 10, true, [255, 255, 255]);
        $ops .= $this->text(430, 168, 'Amount', 10, true, [255, 255, 255]);

        $y = 178;
        $alt = false;
        $totalKg = 0.0;
        $totalAmt = 0.0;
        foreach ($rows as $row) {
            $y += 26;
            if ($alt) {
                $ops .= $this->rect(40, $y - 18, 515, 26, [238, 242, 239]);
            }
            $alt = !$alt;
            $kg = (float)($row['kg'] ?? 0);
            $amt = (float)($row['amount'] ?? 0);
            $totalKg += $kg;
            $totalAmt += $amt;
            $ops .= $this->text(52, $y, $this->clip((string)($row['name'] ?? 'Category'), 34), 10, false, [28, 36, 32]);
            $ops .= $this->text(320, $y, number_format($kg, 2), 10, false, [28, 36, 32]);
            $ops .= $this->text(420, $y, 'Rs. ' . number_format($amt, 2), 10, true, [16, 40, 32]);
        }

        $y += 36;
        $ops .= $this->rect(300, $y, 255, 52, [16, 40, 32]);
        $ops .= $this->text(318, $y + 20, 'Total  ' . number_format($totalKg, 2) . ' kg', 10, false, [220, 228, 222]);
        $ops .= $this->text(318, $y + 38, 'Rs. ' . number_format($totalAmt, 2), 14, true, [255, 255, 255]);
        $ops .= $this->text(40, 800, 'GreenLoop civic collection  ·  Tamil Nadu pilot', 9, false, [107, 117, 111]);

        $this->pages[] = $ops;
        $this->output('GreenLoop-Collection-Report.pdf');
    }

    private function addInvoicePage(array $inv): void
    {
        $ops = '';
        $ops .= $this->rect(0, 0, $this->w, 92, [16, 40, 32]);
        $ops .= $this->rect(0, 92, $this->w, 6, [194, 160, 69]);
        $ops .= $this->text(40, 38, 'GREENLOOP', 22, true, [255, 255, 255]);
        $ops .= $this->text(40, 62, 'Waste pickup that pays you back', 10, false, [220, 228, 222]);
        $ops .= $this->text(360, 36, 'TAX INVOICE', 16, true, [194, 160, 69]);
        $ops .= $this->text(360, 58, 'INV-' . str_pad((string)(int)$inv['id'], 5, '0', STR_PAD_LEFT), 11, false, [255, 255, 255]);

        $monthLabel = $this->monthLabel((string)$inv['billing_month']);
        $ops .= $this->text(40, 122, 'Bill to', 9, true, [176, 106, 58]);
        $ops .= $this->text(40, 140, (string)($inv['full_name'] ?? 'Customer'), 14, true, [16, 40, 32]);

        $addr = $inv['address'] ?? [];
        $y = 160;
        if (!empty($addr['house_code'])) {
            $ops .= $this->text(40, $y, 'House ' . $addr['house_code'], 10, false, [68, 80, 74]);
            $y += 16;
        }
        $line = trim(($addr['line1'] ?? '') . (empty($addr['city']) ? '' : ', ' . $addr['city']));
        if ($line !== '') {
            $ops .= $this->text(40, $y, $line, 10, false, [68, 80, 74]);
            $y += 16;
        }
        $cityLine = trim(($addr['state'] ?? '') . ' ' . ($addr['pincode'] ?? ''));
        if ($cityLine !== '') {
            $ops .= $this->text(40, $y, $cityLine, 10, false, [68, 80, 74]);
        }
        if (!empty($inv['phone'])) {
            $ops .= $this->text(40, $y + 16, 'Phone ' . $inv['phone'], 10, false, [68, 80, 74]);
        }

        $ops .= $this->text(360, 122, 'Billing month', 9, true, [176, 106, 58]);
        $ops .= $this->text(360, 140, $monthLabel, 13, true, [16, 40, 32]);
        $ops .= $this->text(360, 160, 'Issued ' . date('d M Y'), 10, false, [68, 80, 74]);
        $ops .= $this->text(360, 176, 'Status ' . (string)$inv['status'], 10, true, [26, 60, 52]);

        $ops .= $this->rect(40, 230, 515, 28, [26, 60, 52]);
        $ops .= $this->text(52, 248, 'Description', 10, true, [255, 255, 255]);
        $ops .= $this->text(300, 248, 'Kg', 10, true, [255, 255, 255]);
        $ops .= $this->text(365, 248, 'Rate / kg', 10, true, [255, 255, 255]);
        $ops .= $this->text(470, 248, 'Amount', 10, true, [255, 255, 255]);

        $rowY = 258;
        $items = $inv['items'] ?? [];
        if (!$items) {
            $items = [[
                'name' => 'Wet / non-recyclable waste',
                'kg' => $inv['total_weight_kg'] ?? 0,
                'rate' => 0,
                'amount' => $inv['total_amount'] ?? 0,
            ]];
        }
        $alt = false;
        foreach ($items as $item) {
            $rowY += 26;
            if ($alt) {
                $ops .= $this->rect(40, $rowY - 18, 515, 26, [238, 242, 239]);
            }
            $alt = !$alt;
            $rate = (float)$item['rate'];
            $ops .= $this->text(52, $rowY, $this->clip((string)$item['name'], 36), 10, false, [28, 36, 32]);
            $ops .= $this->text(300, $rowY, number_format((float)$item['kg'], 2), 10, false, [28, 36, 32]);
            $ops .= $this->text(365, $rowY, $rate > 0 ? $this->rs($rate) : '—', 10, false, [28, 36, 32]);
            $ops .= $this->text(455, $rowY, $this->rs((float)$item['amount']), 10, true, [16, 40, 32]);
        }

        $boxTop = min(700, $rowY + 40);
        $ops .= $this->rect(300, $boxTop, 255, 110, [243, 246, 244]);
        $ops .= $this->text(318, $boxTop + 24, 'Subtotal', 10, false, [68, 80, 74]);
        $ops .= $this->text(430, $boxTop + 24, $this->rs((float)$inv['total_amount']), 10, true, [16, 40, 32]);
        $ops .= $this->text(318, $boxTop + 44, 'Wallet offset', 10, false, [68, 80, 74]);
        $ops .= $this->text(430, $boxTop + 44, $this->rs((float)$inv['wallet_offset']), 10, true, [16, 40, 32]);
        $ops .= $this->rect(300, $boxTop + 58, 255, 52, [16, 40, 32]);
        $ops .= $this->text(318, $boxTop + 80, 'Net payable', 11, true, [194, 160, 69]);
        $ops .= $this->text(410, $boxTop + 92, $this->rs((float)$inv['net_payable']), 16, true, [255, 255, 255]);

        $ops .= $this->text(40, 790, 'GreenLoop  ·  Civic waste collection  ·  Tamil Nadu pilot', 9, false, [107, 117, 111]);
        $ops .= $this->text(40, 806, 'This invoice covers wet / non-recyclable service for the billing month. Recyclables were credited to the wallet separately.', 8, false, [107, 117, 111]);

        $this->pages[] = $ops;
    }

    private function monthLabel(string $month): string
    {
        $dt = \DateTime::createFromFormat('Y-m', $month);
        return $dt ? $dt->format('F Y') : $month;
    }

    private function rs(float $amount): string
    {
        return 'Rs. ' . number_format($amount, 2);
    }

    private function clip(string $text, int $max): string
    {
        if (strlen($text) <= $max) {
            return $text;
        }
        return substr($text, 0, $max - 1) . '.';
    }

    private function text(float $x, float $y, string $text, int $size, bool $bold, array $rgb): string
    {
        $font = $bold ? 'F2' : 'F1';
        $pdfY = $this->h - $y;
        return sprintf(
            "BT /%s %d Tf %.3f %.3f %.3f rg 1 0 0 1 %.2f %.2f Tm (%s) Tj ET\n",
            $font,
            $size,
            $rgb[0] / 255,
            $rgb[1] / 255,
            $rgb[2] / 255,
            $x,
            $pdfY,
            $this->escape($text)
        );
    }

    private function rect(float $x, float $y, float $w, float $h, array $rgb): string
    {
        $pdfY = $this->h - $y - $h;
        return sprintf(
            "%.3f %.3f %.3f rg %.2f %.2f %.2f %.2f re f\n",
            $rgb[0] / 255,
            $rgb[1] / 255,
            $rgb[2] / 255,
            $x,
            $pdfY,
            $w,
            $h
        );
    }

    private function escape(string $text): string
    {
        $text = strtr($text, ['\\' => '\\\\', '(' => '\\(', ')' => '\\)']);
        return preg_replace('/[^\x20-\x7E]/', '?', $text) ?? $text;
    }

    private function output(string $filename): void
    {
        if (!$this->pages) {
            $this->pages[] = $this->text(40, 80, 'No invoices to print.', 12, true, [16, 40, 32]);
        }

        $pageCount = count($this->pages);
        $objs = [];
        $kids = [];
        $n = 3;
        $pageMeta = [];
        foreach ($this->pages as $content) {
            $pageMeta[] = ['page' => $n, 'content' => $n + 1, 'body' => $content];
            $kids[] = $n . ' 0 R';
            $n += 2;
        }
        $font1 = $n;
        $font2 = $n + 1;

        $objs[1] = '<< /Type /Catalog /Pages 2 0 R >>';
        $objs[2] = '<< /Type /Pages /Kids [' . implode(' ', $kids) . '] /Count ' . $pageCount . ' >>';
        foreach ($pageMeta as $meta) {
            $objs[$meta['page']] = '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Contents ' . $meta['content'] . ' 0 R /Resources << /Font << /F1 ' . $font1 . ' 0 R /F2 ' . $font2 . ' 0 R >> >> >>';
            $objs[$meta['content']] = '<< /Length ' . strlen($meta['body']) . " >> stream\n" . $meta['body'] . 'endstream';
        }
        $objs[$font1] = '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>';
        $objs[$font2] = '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold >>';
        ksort($objs);

        $pdf = "%PDF-1.4\n";
        $offsets = [0];
        foreach ($objs as $num => $body) {
            $offsets[$num] = strlen($pdf);
            $pdf .= $num . " 0 obj\n" . $body . "\nendobj\n";
        }
        $xref = strlen($pdf);
        $size = $font2 + 1;
        $pdf .= "xref\n0 {$size}\n";
        $pdf .= "0000000000 65535 f \n";
        for ($i = 1; $i < $size; $i++) {
            $pdf .= sprintf("%010d 00000 n \n", $offsets[$i] ?? 0);
        }
        $pdf .= "trailer\n<< /Size {$size} /Root 1 0 R >>\nstartxref\n{$xref}\n%%EOF";

        while (ob_get_level() > 0) {
            ob_end_clean();
        }
        header('Content-Type: application/pdf');
        header('Content-Disposition: inline; filename="' . $filename . '"');
        header('Content-Length: ' . strlen($pdf));
        header('Cache-Control: private, max-age=0, must-revalidate');
        echo $pdf;
        exit;
    }
}
