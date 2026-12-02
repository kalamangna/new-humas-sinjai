<?php

namespace App\Controllers\Admin;

use App\Services\Analytics\AnalyticsService;

class Reports extends BaseController
{
    protected $analyticsService;

    public function __construct()
    {
        $this->analyticsService = new AnalyticsService();
    }

    public function index($year = null, $month = null)
    {
        $period = $this->resolvePeriod($year, $month);

        $data['mode'] = 'monthly';
        $data['posts'] = $this->analyticsService->getPostsByMonthYear($period['monthStr'], (string) $period['year']);
        $data['year'] = $period['year'];
        $data['month'] = $period['month'];
        $data['minYear'] = $period['minYear'];
        $data['maxYear'] = $period['currentYear'];
        $data['currentYear'] = $period['currentYear'];
        $data['currentMonth'] = $period['currentMonth'];

        return $this->render('admin/reports/index', $data);
    }

    public function daily(?string $date = null)
    {
        $resolved = $this->resolveDate($date);

        $data['mode'] = 'daily';
        $data['posts'] = $this->analyticsService->getPostsByDate($resolved['date']);
        $data['date'] = $resolved['date'];
        $data['minDate'] = $resolved['minDate'];
        $data['today'] = $resolved['today'];

        return $this->render('admin/reports/index', $data);
    }

    public function downloadPdf($year, $month)
    {
        $period = $this->resolvePeriod($year, $month);

        try {
            $pdfContent = $this->analyticsService->generateMonthlyReportPdf((string) $period['year'], $period['monthStr']);
            $filename = 'laporan-bulanan-humas-sinjai-' . $period['year'] . '-' . $period['monthStr'] . '.pdf';

            return $this->buildPdfResponse($pdfContent, $filename);
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menghasilkan PDF: ' . $e->getMessage());
        }
    }

    public function downloadDailyPdf(string $date)
    {
        $resolved = $this->resolveDate($date);

        try {
            $pdfContent = $this->analyticsService->generateDailyReportPdf($resolved['date']);
            $filename = 'laporan-harian-humas-sinjai-' . $resolved['date'] . '.pdf';

            return $this->buildPdfResponse($pdfContent, $filename);
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menghasilkan PDF: ' . $e->getMessage());
        }
    }

    private function buildPdfResponse(string $pdfContent, string $filename)
    {
        $disposition = $this->request->getGet('download') === '1' ? 'attachment' : 'inline';
        $encodedFilename = rawurlencode($filename);

        return $this->response->setHeader('Content-Type', 'application/pdf')
            ->setBody($pdfContent)
            ->setHeader(
                'Content-Disposition',
                "{$disposition}; filename=\"{$filename}\"; filename*=UTF-8''{$encodedFilename}"
            );
    }

    /**
     * Normalisasi tanggal harian (YYYY-MM-DD) agar tetap berada pada rentang yang valid.
     */
    private function resolveDate(?string $date): array
    {
        $today = date('Y-m-d');

        $postModel = new \App\Models\PostModel();
        $minDateResult = $postModel->selectMin('DATE(published_at)', 'min_date')->first();
        $minDate = $minDateResult['min_date'] ?? $today;
        if (!is_string($minDate) || $minDate < '2023-01-01') {
            $minDate = '2023-01-01';
        }
        if ($minDate > $today) {
            $minDate = $today;
        }

        $resolvedDate = $today;
        if (is_string($date) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
            $parsed = \DateTime::createFromFormat('Y-m-d', $date);
            if ($parsed && $parsed->format('Y-m-d') === $date) {
                $resolvedDate = $date;
            }
        }

        if ($resolvedDate < $minDate) {
            $resolvedDate = $minDate;
        } elseif ($resolvedDate > $today) {
            $resolvedDate = $today;
        }

        return [
            'date' => $resolvedDate,
            'minDate' => $minDate,
            'today' => $today,
        ];
    }

    /**
     * Normalisasi parameter tahun dan bulan agar selalu berada pada rentang yang valid.
     */
    private function resolvePeriod($year, $month): array
    {
        $currentYear = (int) date('Y');
        $currentMonth = (int) date('m');

        $postModel = new \App\Models\PostModel();
        $minYearResult = $postModel->selectMin('YEAR(published_at)', 'min_year')->first();
        $minYear = (int) ($minYearResult['min_year'] ?? $currentYear);
        if ($minYear < 2023) {
            $minYear = 2023;
        }
        if ($minYear > $currentYear) {
            $minYear = $currentYear;
        }

        $resolvedYear = ($year !== null) ? (int) $year : $currentYear;
        $resolvedYear = max($minYear, min($currentYear, $resolvedYear));

        $maxMonth = ($resolvedYear === $currentYear) ? $currentMonth : 12;
        $resolvedMonth = ($month !== null) ? (int) $month : $currentMonth;
        $resolvedMonth = max(1, min($maxMonth, $resolvedMonth));

        return [
            'year' => $resolvedYear,
            'month' => $resolvedMonth,
            'monthStr' => str_pad((string) $resolvedMonth, 2, '0', STR_PAD_LEFT),
            'minYear' => $minYear,
            'currentYear' => $currentYear,
            'currentMonth' => $currentMonth,
        ];
    }
}
