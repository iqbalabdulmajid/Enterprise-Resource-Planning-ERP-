<?php

namespace App\Modules\Finance\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Finance\Models\Coa;
use App\Modules\Finance\Models\JournalItem;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    /**
     * Financial reports dashboard — shows Profit & Loss and Balance Sheet.
     */
    public function index(Request $request): View
    {
        $periodStart = $request->input('period_start', now()->startOfYear()->toDateString());
        $periodEnd   = $request->input('period_end', now()->toDateString());

        // ---- 1. Profit & Loss (Laba Rugi) ----
        // Revenue (Pendapatan) — COA type 'pendapatan': balance increases on Credit
        $revenueItems = $this->getBalanceByType('pendapatan', $periodStart, $periodEnd);
        $totalRevenue = $revenueItems->sum('balance');

        // Expenses (Beban) — COA type 'beban': balance increases on Debit
        $expenseItems = $this->getBalanceByType('beban', $periodStart, $periodEnd);
        $totalExpense = $expenseItems->sum('balance');

        $netIncome = $totalRevenue - $totalExpense;

        // ---- 2. Balance Sheet (Neraca) ----
        // Assets (Aset) — balance increases on Debit
        $assetItems = $this->getBalanceByType('aset', null, null);
        $totalAssets = $assetItems->sum('balance');

        // Liabilities (Kewajiban) — balance increases on Credit
        $liabilityItems = $this->getBalanceByType('kewajiban', null, null);
        $totalLiabilities = $liabilityItems->sum('balance');

        // Equity (Ekuitas) — balance increases on Credit
        $equityItems = $this->getBalanceByType('ekuitas', null, null);
        $totalEquity = $equityItems->sum('balance') + $netIncome; // Add net income to equity

        return view('finance.reports.index', compact(
            'periodStart',
            'periodEnd',
            'revenueItems',
            'totalRevenue',
            'expenseItems',
            'totalExpense',
            'netIncome',
            'assetItems',
            'totalAssets',
            'liabilityItems',
            'totalLiabilities',
            'equityItems',
            'totalEquity',
        ));
    }

    /**
     * Calculate net balance per COA account for a given type within an optional date range.
     */
    private function getBalanceByType(string $type, ?string $from, ?string $to)
    {
        $isDebitBalance = in_array($type, ['aset', 'beban'], true);

        $query = JournalItem::query()
            ->selectRaw('
                finance_coas.id as coa_id,
                finance_coas.code as coa_code,
                finance_coas.name as coa_name,
                SUM(finance_journal_items.debit) as total_debit,
                SUM(finance_journal_items.credit) as total_credit
            ')
            ->join('finance_coas', 'finance_journal_items.coa_id', '=', 'finance_coas.id')
            ->join('finance_journals', 'finance_journal_items.journal_id', '=', 'finance_journals.id')
            ->where('finance_coas.type', $type)
            ->where('finance_coas.status', 'active')
            ->groupBy('finance_coas.id', 'finance_coas.code', 'finance_coas.name');

        if ($from && $to) {
            $query->whereBetween('finance_journals.date', [$from, $to]);
        }

        return $query->get()->map(function ($row) use ($isDebitBalance) {
            $debit  = (float) $row->total_debit;
            $credit = (float) $row->total_credit;
            $row->balance = $isDebitBalance ? ($debit - $credit) : ($credit - $debit);
            return $row;
        })->filter(fn ($r) => abs($r->balance) > 0.001)->values();
    }

    /**
     * Export Profit & Loss report to CSV/Excel.
     */
    public function exportLabaRugi(Request $request)
    {
        $periodStart = $request->input('period_start', now()->startOfYear()->toDateString());
        $periodEnd   = $request->input('period_end', now()->toDateString());

        $revenueItems = $this->getBalanceByType('pendapatan', $periodStart, $periodEnd);
        $totalRevenue = $revenueItems->sum('balance');

        $expenseItems = $this->getBalanceByType('beban', $periodStart, $periodEnd);
        $totalExpense = $expenseItems->sum('balance');

        $netIncome = $totalRevenue - $totalExpense;

        $format = $request->input('format', 'csv');
        if ($format === 'excel') {
            $filename = "Laporan_Laba_Rugi_{$periodStart}_to_{$periodEnd}.xls";
            $html = '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40">
<head>
<meta charset="utf-8">
<style>
    body { font-family: \'Segoe UI\', system-ui, sans-serif; }
    table { border-collapse: collapse; width: 100%; }
    th, td { border: 1px solid #cbd5e1; padding: 10px; text-align: left; font-size: 12px; }
    .title { font-size: 16px; font-weight: bold; color: #0f172a; }
    .subtitle { font-size: 12px; color: #475569; }
    .section-header { background-color: #0f172a; font-weight: bold; color: #ffffff; }
    .subtotal { background-color: #f1f5f9; font-weight: bold; }
    .net-profit { background-color: #dcfce7; color: #15803d; font-weight: bold; }
    .net-loss { background-color: #fee2e2; color: #b91c1c; font-weight: bold; }
    .text-right { text-align: right; }
</style>
</head>
<body>
    <table>
        <tr>
            <td colspan="3" class="title" style="border:none;">LAPORAN LABA RUGI</td>
        </tr>
        <tr>
            <td colspan="3" class="subtitle" style="border:none;">Periode: ' . date('d/m/Y', strtotime($periodStart)) . ' s/d ' . date('d/m/Y', strtotime($periodEnd)) . '</td>
        </tr>
        <tr style="border:none;"><td colspan="3" style="border:none;"></td></tr>
        
        <tr class="section-header">
            <td colspan="3">PENDAPATAN</td>
        </tr>
        <tr style="font-weight:bold; background-color:#f8fafc;">
            <td>Kode Akun</td>
            <td>Nama Akun</td>
            <td class="text-right">Saldo</td>
        </tr>';
            foreach ($revenueItems as $item) {
                $html .= '<tr>
                    <td>' . $item->coa_code . '</td>
                    <td>' . $item->coa_name . '</td>
                    <td class="text-right">' . number_format($item->balance, 0, ',', '.') . '</td>
                </tr>';
            }
            $html .= '<tr class="subtotal">
                <td colspan="2">Total Pendapatan</td>
                <td class="text-right">Rp ' . number_format($totalRevenue, 0, ',', '.') . '</td>
            </tr>
            <tr style="border:none;"><td colspan="3" style="border:none;"></td></tr>
            
            <tr class="section-header">
                <td colspan="3">BEBAN</td>
            </tr>
            <tr style="font-weight:bold; background-color:#f8fafc;">
                <td>Kode Akun</td>
                <td>Nama Akun</td>
                <td class="text-right">Saldo</td>
            </tr>';
            foreach ($expenseItems as $item) {
                $html .= '<tr>
                    <td>' . $item->coa_code . '</td>
                    <td>' . $item->coa_name . '</td>
                    <td class="text-right">' . number_format($item->balance, 0, ',', '.') . '</td>
                </tr>';
            }
            $netIncomeClass = $netIncome >= 0 ? 'net-profit' : 'net-loss';
            $netIncomeLabel = $netIncome >= 0 ? 'Laba Bersih' : 'Rugi Bersih';
            $html .= '<tr class="subtotal">
                <td colspan="2">Total Beban</td>
                <td class="text-right">Rp ' . number_format($totalExpense, 0, ',', '.') . '</td>
            </tr>
            <tr style="border:none;"><td colspan="3" style="border:none;"></td></tr>
            <tr class="' . $netIncomeClass . '">
                <td colspan="2">' . $netIncomeLabel . '</td>
                <td class="text-right">Rp ' . number_format(abs($netIncome), 0, ',', '.') . '</td>
            </tr>
        </table>
    </body>
    </html>';

            return response($html, 200, [
                'Content-Type' => 'application/vnd.ms-excel',
                'Content-Disposition' => "attachment; filename=\"{$filename}\"",
                'Cache-Control' => 'max-age=0',
            ]);
        }

        $filename = "Laporan_Laba_Rugi_{$periodStart}_to_{$periodEnd}.csv";

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0'
        ];

        $callback = function () use ($periodStart, $periodEnd, $revenueItems, $totalRevenue, $expenseItems, $totalExpense, $netIncome) {
            $file = fopen('php://output', 'w');
            
            // Add UTF-8 BOM for Excel compatibility
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            
            fputcsv($file, ['LAPORAN LABA RUGI'], ';');
            fputcsv($file, ["Periode: {$periodStart} s/d {$periodEnd}"], ';');
            fputcsv($file, [], ';');
            
            fputcsv($file, ['PENDAPATAN'], ';');
            fputcsv($file, ['Kode Akun', 'Nama Akun', 'Saldo'], ';');
            foreach ($revenueItems as $item) {
                fputcsv($file, [$item->coa_code, $item->coa_name, $item->balance], ';');
            }
            fputcsv($file, ['Total Pendapatan', '', $totalRevenue], ';');
            fputcsv($file, [], ';');

            fputcsv($file, ['BEBAN'], ';');
            fputcsv($file, ['Kode Akun', 'Nama Akun', 'Saldo'], ';');
            foreach ($expenseItems as $item) {
                fputcsv($file, [$item->coa_code, $item->coa_name, $item->balance], ';');
            }
            fputcsv($file, ['Total Beban', '', $totalExpense], ';');
            fputcsv($file, [], ';');

            fputcsv($file, ['Laba / (Rugi) Bersih', '', $netIncome], ';');

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Export Balance Sheet report to CSV/Excel.
     */
    public function exportNeraca(Request $request)
    {
        $periodStart = $request->input('period_start', now()->startOfYear()->toDateString());
        $periodEnd   = $request->input('period_end', now()->toDateString());

        $revenueItems = $this->getBalanceByType('pendapatan', $periodStart, $periodEnd);
        $totalRevenue = $revenueItems->sum('balance');
        $expenseItems = $this->getBalanceByType('beban', $periodStart, $periodEnd);
        $totalExpense = $expenseItems->sum('balance');
        $netIncome = $totalRevenue - $totalExpense;

        $assetItems = $this->getBalanceByType('aset', null, null);
        $totalAssets = $assetItems->sum('balance');

        $liabilityItems = $this->getBalanceByType('kewajiban', null, null);
        $totalLiabilities = $liabilityItems->sum('balance');

        $equityItems = $this->getBalanceByType('ekuitas', null, null);
        $totalEquity = $equityItems->sum('balance') + $netIncome;

        $format = $request->input('format', 'csv');
        if ($format === 'excel') {
            $filename = "Laporan_Neraca_{$periodEnd}.xls";
            $html = '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40">
<head>
<meta charset="utf-8">
<style>
    body { font-family: \'Segoe UI\', system-ui, sans-serif; }
    table { border-collapse: collapse; width: 100%; }
    th, td { border: 1px solid #cbd5e1; padding: 10px; text-align: left; font-size: 12px; }
    .title { font-size: 16px; font-weight: bold; color: #0f172a; }
    .subtitle { font-size: 12px; color: #475569; }
    .section-header { background-color: #0f172a; font-weight: bold; color: #ffffff; }
    .subtotal { background-color: #f1f5f9; font-weight: bold; }
    .balance-check { background-color: #eff6ff; color: #1d4ed8; font-weight: bold; }
    .text-right { text-align: right; }
</style>
</head>
<body>
    <table>
        <tr>
            <td colspan="3" class="title" style="border:none;">LAPORAN NERACA</td>
        </tr>
        <tr>
            <td colspan="3" class="subtitle" style="border:none;">Per Tanggal: ' . date('d/m/Y', strtotime($periodEnd)) . '</td>
        </tr>
        <tr style="border:none;"><td colspan="3" style="border:none;"></td></tr>
        
        <tr class="section-header">
            <td colspan="3">ASET</td>
        </tr>
        <tr style="font-weight:bold; background-color:#f8fafc;">
            <td>Kode Akun</td>
            <td>Nama Akun</td>
            <td class="text-right">Saldo</td>
        </tr>';
            foreach ($assetItems as $item) {
                $html .= '<tr>
                    <td>' . $item->coa_code . '</td>
                    <td>' . $item->coa_name . '</td>
                    <td class="text-right">' . number_format($item->balance, 0, ',', '.') . '</td>
                </tr>';
            }
            $html .= '<tr class="subtotal">
                <td colspan="2">Total Aset</td>
                <td class="text-right">Rp ' . number_format($totalAssets, 0, ',', '.') . '</td>
            </tr>
            <tr style="border:none;"><td colspan="3" style="border:none;"></td></tr>
            
            <tr class="section-header">
                <td colspan="3">KEWAJIBAN</td>
            </tr>
            <tr style="font-weight:bold; background-color:#f8fafc;">
                <td>Kode Akun</td>
                <td>Nama Akun</td>
                <td class="text-right">Saldo</td>
            </tr>';
            foreach ($liabilityItems as $item) {
                $html .= '<tr>
                    <td>' . $item->coa_code . '</td>
                    <td>' . $item->coa_name . '</td>
                    <td class="text-right">' . number_format($item->balance, 0, ',', '.') . '</td>
                </tr>';
            }
            $html .= '<tr class="subtotal">
                <td colspan="2">Total Kewajiban</td>
                <td class="text-right">Rp ' . number_format($totalLiabilities, 0, ',', '.') . '</td>
            </tr>
            <tr style="border:none;"><td colspan="3" style="border:none;"></td></tr>
            
            <tr class="section-header">
                <td colspan="3">EKUITAS</td>
            </tr>
            <tr style="font-weight:bold; background-color:#f8fafc;">
                <td>Kode Akun</td>
                <td>Nama Akun</td>
                <td class="text-right">Saldo</td>
            </tr>';
            foreach ($equityItems as $item) {
                $html .= '<tr>
                    <td>' . $item->coa_code . '</td>
                    <td>' . $item->coa_name . '</td>
                    <td class="text-right">' . number_format($item->balance, 0, ',', '.') . '</td>
                </tr>';
            }
            $html .= '<tr class="subtotal">
                <td colspan="2">Total Ekuitas</td>
                <td class="text-right">Rp ' . number_format($totalEquity, 0, ',', '.') . '</td>
            </tr>
            <tr style="border:none;"><td colspan="3" style="border:none;"></td></tr>
            <tr class="balance-check">
                <td colspan="2">Total Kewajiban + Ekuitas</td>
                <td class="text-right">Rp ' . number_format($totalLiabilities + $totalEquity, 0, ',', '.') . '</td>
            </tr>
        </table>
    </body>
    </html>';

            return response($html, 200, [
                'Content-Type' => 'application/vnd.ms-excel',
                'Content-Disposition' => "attachment; filename=\"{$filename}\"",
                'Cache-Control' => 'max-age=0',
            ]);
        }

        $filename = "Laporan_Neraca_{$periodEnd}.csv";

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0'
        ];

        $callback = function () use ($periodEnd, $assetItems, $totalAssets, $liabilityItems, $totalLiabilities, $equityItems, $totalEquity) {
            $file = fopen('php://output', 'w');
            
            // Add UTF-8 BOM for Excel compatibility
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            
            fputcsv($file, ['LAPORAN NERACA'], ';');
            fputcsv($file, ["Per Tanggal: {$periodEnd}"], ';');
            fputcsv($file, [], ';');
            
            fputcsv($file, ['ASET'], ';');
            fputcsv($file, ['Kode Akun', 'Nama Akun', 'Saldo'], ';');
            foreach ($assetItems as $item) {
                fputcsv($file, [$item->coa_code, $item->coa_name, $item->balance], ';');
            }
            fputcsv($file, ['Total Aset', '', $totalAssets], ';');
            fputcsv($file, [], ';');

            fputcsv($file, ['KEWAJIBAN'], ';');
            fputcsv($file, ['Kode Akun', 'Nama Akun', 'Saldo'], ';');
            foreach ($liabilityItems as $item) {
                fputcsv($file, [$item->coa_code, $item->coa_name, $item->balance], ';');
            }
            fputcsv($file, ['Total Kewajiban', '', $totalLiabilities], ';');
            fputcsv($file, [], ';');

            fputcsv($file, ['EKUITAS'], ';');
            fputcsv($file, ['Kode Akun', 'Nama Akun', 'Saldo'], ';');
            foreach ($equityItems as $item) {
                fputcsv($file, [$item->coa_code, $item->coa_name, $item->balance], ';');
            }
            fputcsv($file, ['Total Ekuitas', '', $totalEquity], ';');
            fputcsv($file, [], ';');

            fputcsv($file, ['Total Kewajiban + Ekuitas', '', $totalLiabilities + $totalEquity], ';');

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
