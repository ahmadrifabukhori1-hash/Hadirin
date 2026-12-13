<?php

namespace App\Controllers\EventAdmin;

use App\Controllers\BaseController;
use App\Services\ReportService;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\ResponseInterface;
use Dompdf\Dompdf;
use Dompdf\Options;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class ReportController extends BaseController
{
    private ReportService $reports;

    public function __construct()
    {
        $this->reports = new ReportService();
    }

    /**
     * @return array<string, mixed>
     */
    private function reportOrFail(int $eventId): array
    {
        $report = $this->reports->eventReport($eventId, (int) session()->get('user_id'));

        if ($report === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        return $report;
    }

    private function fileSlug(string $name): string
    {
        $slug = strtolower(trim((string) preg_replace('/[^A-Za-z0-9]+/', '-', $name), '-'));

        return $slug !== '' ? $slug : 'acara';
    }

    public function show(int $eventId)
    {
        return view('event_admin/reports/show', ['report' => $this->reportOrFail($eventId)]);
    }

    public function pdf(int $eventId): ResponseInterface
    {
        $report = $this->reportOrFail($eventId);

        $options = new Options();
        $options->set('isRemoteEnabled', false);
        $options->set('defaultFont', 'DejaVu Sans');

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml(view('event_admin/reports/pdf', ['report' => $report]));
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        $filename = 'laporan-' . $this->fileSlug($report['event']->name) . '.pdf';

        return $this->response
            ->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setBody($dompdf->output());
    }

    public function excel(int $eventId): ResponseInterface
    {
        $report = $this->reportOrFail($eventId);
        $event  = $report['event'];

        $spreadsheet = new Spreadsheet();

        // ---- Sheet 1: Ringkasan ----
        $summary = $spreadsheet->getActiveSheet();
        $summary->setTitle('Ringkasan');
        $this->writeText($summary, 'A1', 'Laporan Acara');
        $this->writeText($summary, 'A2', 'Acara');
        $this->writeText($summary, 'B2', (string) $event->name);
        $this->writeText($summary, 'A3', 'Jenis');
        $this->writeText($summary, 'B3', (string) $event->event_type);
        $this->writeText($summary, 'A4', 'Tanggal');
        $this->writeText($summary, 'B4', $event->event_date->toDateString());
        $this->writeText($summary, 'A6', 'Total catatan tamu');
        $summary->setCellValue('B6', (int) $report['total_guest_records']);
        $this->writeText($summary, 'A7', 'Total pengunjung');
        $summary->setCellValue('B7', (int) $report['total_visitors']);
        $this->writeText($summary, 'A8', 'Total uang diterima (Rp)');
        $summary->setCellValue('B8', (float) $report['total_money']);
        $this->writeText($summary, 'A9', 'Pemberian non-uang');
        $summary->setCellValue('B9', (int) $report['total_non_money']);
        $summary->getColumnDimension('A')->setWidth(28);
        $summary->getColumnDimension('B')->setWidth(32);

        // ---- Sheet 2: Tamu ----
        $guestSheet = $spreadsheet->createSheet();
        $guestSheet->setTitle('Tamu');
        foreach (['Nama', 'Desa', 'Waktu datang', 'Catatan'] as $i => $head) {
            $this->writeText($guestSheet, chr(65 + $i) . '1', $head);
        }

        $row = 2;
        foreach ($report['guests'] as $guest) {
            $this->writeText($guestSheet, 'A' . $row, (string) $guest->name);
            $this->writeText($guestSheet, 'B' . $row, (string) ($guest->village ?? ''));
            $this->writeText($guestSheet, 'C' . $row, $guest->attended_at->toDateTimeString());
            $this->writeText($guestSheet, 'D' . $row, (string) ($guest->notes ?? ''));
            $row++;
        }

        foreach (['A' => 30, 'B' => 25, 'C' => 20, 'D' => 40] as $col => $width) {
            $guestSheet->getColumnDimension($col)->setWidth($width);
        }

        // ---- Sheet 3: Pemberian ----
        $giftSheet = $spreadsheet->createSheet();
        $giftSheet->setTitle('Pemberian');
        foreach (['Tamu', 'Jenis', 'Pemberian', 'Nominal (Rp)'] as $i => $head) {
            $this->writeText($giftSheet, chr(65 + $i) . '1', $head);
        }

        $row = 2;
        foreach ($report['gifts'] as $gift) {
            $this->writeText($giftSheet, 'A' . $row, (string) $gift->guest_name);
            $this->writeText($giftSheet, 'B' . $row, (string) $gift->gift_type);
            $this->writeText($giftSheet, 'C' . $row, $gift->label());

            if ($gift->isMoney()) {
                $giftSheet->setCellValue('D' . $row, (float) $gift->amount);
            }

            $row++;
        }

        foreach (['A' => 30, 'B' => 12, 'C' => 40, 'D' => 18] as $col => $width) {
            $giftSheet->getColumnDimension($col)->setWidth($width);
        }

        $spreadsheet->setActiveSheetIndex(0);

        ob_start();
        (new Xlsx($spreadsheet))->save('php://output');
        $content = (string) ob_get_clean();

        $filename = 'laporan-' . $this->fileSlug((string) $event->name) . '.xlsx';

        return $this->response
            ->setHeader('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setBody($content);
    }

    /**
     * Tulis sel sebagai teks murni agar isi seperti "=1+1" tidak dijalankan sebagai rumus.
     */
    private function writeText(\PhpOffice\PhpSpreadsheet\Worksheet\Worksheet $sheet, string $cell, string $text): void
    {
        $sheet->setCellValueExplicit($cell, $text, DataType::TYPE_STRING);
    }
}
