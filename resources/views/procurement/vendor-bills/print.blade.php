@extends('layouts.print')

@section('title', 'Vendor Bill - ' . $bill->number)

@section('document_title', 'TAGIHAN VENDOR / BILL')
@section('document_number', $bill->number)

@section('content')
@include('partials.print-header')

<div class="row mb-4">
    <div class="col-6">
        <span class="text-muted-print text-uppercase small fw-bold d-block mb-1">Tagihan Dari (Supplier/Vendor):</span>
        <div class="fw-bold fs-6">{{ $bill->supplier->name }}</div>
        <p class="text-muted-print small mb-0">
            {{ $bill->supplier->address ?? 'No Address Listed' }}<br>
            {{ $bill->supplier->phone ?? 'No Phone Listed' }}
        </p>
    </div>
    <div class="col-6 text-end">
        <table class="table table-sm table-borderless ms-auto" style="max-width: 300px;">
            <tr>
                <td class="text-muted-print text-start small fw-bold">Tanggal Tagihan:</td>
                <td class="text-end fw-semibold">{{ $bill->date->format('d/m/Y') }}</td>
            </tr>
            <tr>
                <td class="text-muted-print text-start small fw-bold">Jatuh Tempo:</td>
                <td class="text-end fw-semibold">{{ $bill->due_date ? $bill->due_date->format('d/m/Y') : '-' }}</td>
            </tr>
            <tr>
                <td class="text-muted-print text-start small fw-bold">Ref. Purchase Order:</td>
                <td class="text-end fw-semibold">{{ $bill->purchaseOrder->number ?? '-' }}</td>
            </tr>
            <tr>
                <td class="text-muted-print text-start small fw-bold">Status:</td>
                <td class="text-end fw-bold text-uppercase">{{ $bill->status }}</td>
            </tr>
        </table>
    </div>
</div>

@if ($bill->description)
<div class="mb-4 p-3 bg-light border-start border-3 border-secondary rounded">
    <span class="text-muted-print text-uppercase small fw-bold d-block mb-1">Deskripsi / Keterangan:</span>
    <div class="text-dark small">{{ $bill->description }}</div>
</div>
@endif

<div class="table-responsive mb-4">
    <table class="table table-striped align-middle">
        <thead>
            <tr class="table-dark">
                <th style="width: 5%">No</th>
                <th>Produk</th>
                <th class="text-end" style="width: 15%">Qty</th>
                <th class="text-end" style="width: 20%">Harga Satuan</th>
                <th class="text-end" style="width: 15%">Pajak (%)</th>
                <th class="text-end" style="width: 25%">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($bill->items as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>
                        <span class="fw-semibold">{{ $item->product->code }}</span> - {{ $item->product->name }}
                    </td>
                    <td class="text-end">{{ number_format((float) $item->qty, 2, ',', '.') }} {{ $item->product->unit ?? 'PCS' }}</td>
                    <td class="text-end">Rp {{ number_format((float) $item->price, 0, ',', '.') }}</td>
                    <td class="text-end">{{ number_format((float) $item->tax_rate, 2, ',', '.') }}%</td>
                    <td class="text-end fw-semibold">Rp {{ number_format((float) $item->subtotal, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="row justify-content-end mb-5">
    <div class="col-md-5">
        <table class="table table-sm table-borderless">
            <tr class="border-top">
                <td class="text-muted-print fw-bold py-2">Subtotal:</td>
                <td class="text-end fw-semibold py-2">Rp {{ number_format((float) $bill->subtotal, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td class="text-muted-print fw-bold py-2">Total Pajak:</td>
                <td class="text-end fw-semibold py-2">Rp {{ number_format((float) $bill->tax_amount, 0, ',', '.') }}</td>
            </tr>
            <tr class="border-top fs-5 fw-bold text-primary">
                <td class="py-2">Grand Total:</td>
                <td class="text-end py-2">Rp {{ number_format((float) $bill->total_amount, 0, ',', '.') }}</td>
            </tr>
        </table>
    </div>
</div>

<div class="row text-center mt-5 pt-3">
    <div class="col-4">
        <p class="mb-5 small text-muted-print">Disiapkan Oleh (Supplier),</p>
        <div class="border-bottom mx-auto" style="width: 150px; height: 30px;"></div>
        <p class="mt-2 small fw-semibold">Account Representative</p>
    </div>
    <div class="col-4">
        <p class="mb-5 small text-muted-print">Diverifikasi Oleh,</p>
        <div class="border-bottom mx-auto" style="width: 150px; height: 30px;"></div>
        <p class="mt-2 small fw-semibold">Staff Purchasing (Internal)</p>
    </div>
    <div class="col-4">
        <p class="mb-5 small text-muted-print">Disetujui Oleh Keuangan,</p>
        <div class="border-bottom mx-auto" style="width: 150px; height: 30px;"></div>
        <p class="mt-2 small fw-semibold">Manajer Keuangan (Internal)</p>
    </div>
</div>
@endsection
