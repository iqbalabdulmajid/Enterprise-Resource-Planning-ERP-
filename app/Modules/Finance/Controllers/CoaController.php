<?php

namespace App\Modules\Finance\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Finance\Models\Coa;
use App\Modules\Finance\Requests\StoreCoaRequest;
use App\Modules\Finance\Requests\UpdateCoaRequest;
use App\Modules\Finance\Repositories\CoaRepository;
use App\Modules\Finance\Services\JournalService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Http\Request;

class CoaController extends Controller
{
    public function __construct(
        private readonly CoaRepository $coaRepository,
        private readonly JournalService $journalService,
    ) {
    }

    public function index(): View
    {
        return view('finance.coas.index', [
            'coas' => $this->coaRepository->getAll(),
        ]);
    }

    public function create(): View
    {
        return view('finance.coas.create', [
            'parents' => Coa::query()->where('status', 'active')->whereNull('parent_id')->orderBy('code')->get(),
        ]);
    }

    public function store(StoreCoaRequest $request): RedirectResponse
    {
        $this->coaRepository->create($request->validated());

        return redirect()
            ->route('finance.coas.index')
            ->with('success', 'Akun berhasil ditambahkan.');
    }

    public function show(Coa $coa, Request $request): View
    {
        $startDate = $request->query('start_date');
        $endDate = $request->query('end_date');

        $ledgerData = $this->journalService->getLedgerForCoa($coa, $startDate, $endDate);

        return view('finance.coas.show', [
            'coa' => $coa,
            'entries' => $ledgerData['entries'],
            'endingBalance' => $ledgerData['ending_balance'],
            'isDebitBalance' => $ledgerData['is_debit_balance'],
            'startDate' => $startDate,
            'endDate' => $endDate,
        ]);
    }

    public function edit(Coa $coa): View
    {
        return view('finance.coas.edit', [
            'coa' => $coa,
            'parents' => Coa::query()
                ->where('status', 'active')
                ->whereNull('parent_id')
                ->where('id', '!=', $coa->id)
                ->orderBy('code')
                ->get(),
        ]);
    }

    public function update(UpdateCoaRequest $request, Coa $coa): RedirectResponse
    {
        $this->coaRepository->update($coa, $request->validated());

        return redirect()
            ->route('finance.coas.index')
            ->with('success', 'Akun berhasil diperbarui.');
    }

    public function destroy(Coa $coa): RedirectResponse
    {
        if ($coa->children()->count() > 0) {
            return redirect()
                ->route('finance.coas.index')
                ->with('error', 'Akun tidak bisa dihapus karena memiliki sub-akun.');
        }

        if ($coa->journalItems()->count() > 0) {
            return redirect()
                ->route('finance.coas.index')
                ->with('error', 'Akun tidak bisa dihapus karena memiliki riwayat transaksi jurnal.');
        }

        $this->coaRepository->delete($coa);

        return redirect()
            ->route('finance.coas.index')
            ->with('success', 'Akun berhasil dihapus.');
    }

    /**
     * Export Ledger (Buku Besar) for a specific COA to CSV/Excel.
     */
    public function exportLedger(Coa $coa, Request $request)
    {
        $startDate = $request->query('start_date');
        $endDate = $request->query('end_date');

        $ledgerData = $this->journalService->getLedgerForCoa($coa, $startDate, $endDate);
        
        $format = $request->input('format', 'csv');
        if ($format === 'excel') {
            $filename = "Buku_Besar_{$coa->code}_{$coa->name}.xls";
            $filename = str_replace([' ', '/', '\\'], '_', $filename);

            $html = '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40">
<head>
<meta charset="utf-8">
<style>
    body { font-family: \'Segoe UI\', system-ui, sans-serif; }
    table { border-collapse: collapse; width: 100%; }
    th, td { border: 1px solid #cbd5e1; padding: 10px; text-align: left; font-size: 12px; }
    .title { font-size: 16px; font-weight: bold; color: #0f172a; }
    .subtitle { font-size: 12px; color: #475569; }
    .header { background-color: #0f172a; color: #ffffff; font-weight: bold; }
    .subtotal { background-color: #f1f5f9; font-weight: bold; }
    .text-right { text-align: right; }
</style>
</head>
<body>
    <table>
        <tr>
            <td colspan="6" class="title" style="border:none;">BUKU BESAR (LEDGER)</td>
        </tr>
        <tr>
            <td colspan="6" class="subtitle" style="border:none;">Akun: ' . $coa->code . ' - ' . $coa->name . '</td>
        </tr>';
            if ($startDate || $endDate) {
                $html .= '<tr>
                    <td colspan="6" class="subtitle" style="border:none;">Periode: ' . ($startDate ?? 'Awal') . ' s/d ' . ($endDate ?? 'Akhir') . '</td>
                </tr>';
            }
            $html .= '<tr style="border:none;"><td colspan="6" style="border:none;"></td></tr>
            
            <tr class="header">
                <td>Tanggal</td>
                <td>Nomor Jurnal</td>
                <td>Keterangan</td>
                <td class="text-right">Debit</td>
                <td class="text-right">Kredit</td>
                <td class="text-right">Saldo Berjalan</td>
            </tr>';
            foreach ($ledgerData['entries'] as $entry) {
                $html .= '<tr>
                    <td>' . date('d/m/Y', strtotime($entry['date'])) . '</td>
                    <td>' . $entry['number'] . '</td>
                    <td>' . ($entry['description'] ?? '-') . '</td>
                    <td class="text-right">' . ($entry['debit'] > 0 ? number_format($entry['debit'], 0, ',', '.') : '-') . '</td>
                    <td class="text-right">' . ($entry['credit'] > 0 ? number_format($entry['credit'], 0, ',', '.') : '-') . '</td>
                    <td class="text-right">' . number_format($entry['balance'], 0, ',', '.') . '</td>
                </tr>';
            }
            $html .= '<tr style="border:none;"><td colspan="6" style="border:none;"></td></tr>
            <tr class="subtotal">
                <td colspan="5">Saldo Akhir</td>
                <td class="text-right">Rp ' . number_format($ledgerData['ending_balance'], 0, ',', '.') . '</td>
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

        $filename = "Buku_Besar_{$coa->code}_{$coa->name}.csv";
        $filename = str_replace([' ', '/', '\\'], '_', $filename);

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0'
        ];

        $callback = function () use ($coa, $startDate, $endDate, $ledgerData) {
            $file = fopen('php://output', 'w');
            
            // Add UTF-8 BOM for Excel compatibility
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            
            fputcsv($file, ['BUKU BESAR (LEDGER)'], ';');
            fputcsv($file, ["Akun: {$coa->code} - {$coa->name}"], ';');
            if ($startDate || $endDate) {
                fputcsv($file, ["Periode: " . ($startDate ?? 'Awal') . " s/d " . ($endDate ?? 'Akhir')], ';');
            }
            fputcsv($file, [], ';');
            
            fputcsv($file, ['Tanggal', 'Nomor Jurnal', 'Keterangan', 'Debit', 'Kredit', 'Saldo Berjalan'], ';');
            
            foreach ($ledgerData['entries'] as $entry) {
                fputcsv($file, [
                    $entry['date'],
                    $entry['number'],
                    $entry['description'] ?? '-',
                    $entry['debit'],
                    $entry['credit'],
                    $entry['balance']
                ], ';');
            }
            
            fputcsv($file, [], ';');
            fputcsv($file, ['Saldo Akhir', '', '', '', '', $ledgerData['ending_balance']], ';');

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
