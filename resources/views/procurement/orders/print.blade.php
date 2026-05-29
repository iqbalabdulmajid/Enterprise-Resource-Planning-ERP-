@extends('layouts.print')

@section('title', 'Purchase Order - ' . $order->number)

@section('document_title', 'PURCHASE ORDER')
@section('document_number', $order->number)

@section('content')
@include('partials.print-header')

<div class="row mb-4">
    <div class="col-6">
        <span class="text-muted-print text-uppercase small fw-bold d-block mb-1">Kepada Supplier (Pemasok):</span>
        <div class="fw-bold fs-6">{{ $order->supplier->name }}</div>
        <p class="text-muted-print small mb-0">
            {{ $order->supplier->address ?? 'No Address Listed' }}<br>
            {{ $order->supplier->phone ?? 'No Phone Listed' }}
        </p>
    </div>
    <div class="col-6 text-end">
        <table class="table table-sm table-borderless ms-auto" style="max-width: 300px;">
            <tr>
                <td class="text-muted-print text-start small fw-bold">Tanggal PO:</td>
                <td class="text-end fw-semibold">{{ $order->date->format('d/m/Y') }}</td>
            </tr>
            <tr>
                <td class="text-muted-print text-start small fw-bold">Ref. Request (PR):</td>
                <td class="text-end fw-semibold">{{ $order->purchaseRequest->number ?? '-' }}</td>
            </tr>
            <tr>
                <td class="text-muted-print text-start small fw-bold">Ref. RFQ:</td>
                <td class="text-end fw-semibold">{{ $order->rfq->number ?? '-' }}</td>
            </tr>
            <tr>
                <td class="text-muted-print text-start small fw-bold">Status:</td>
                <td class="text-end fw-bold text-uppercase">{{ $order->status }}</td>
            </tr>
        </table>
    </div>
</div>

@if ($order->description)
<div class="mb-4 p-3 bg-light border-start border-3 border-secondary rounded">
    <span class="text-muted-print text-uppercase small fw-bold d-block mb-1">Keterangan / Deskripsi:</span>
    <div class="text-dark small">{{ $order->description }}</div>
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
            @foreach ($order->items as $index => $item)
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
                <td class="text-end fw-semibold py-2">Rp {{ number_format((float) $order->subtotal, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td class="text-muted-print fw-bold py-2">Total Pajak:</td>
                <td class="text-end fw-semibold py-2">Rp {{ number_format((float) $order->tax_amount, 0, ',', '.') }}</td>
            </tr>
            <tr class="border-top fs-5 fw-bold text-primary">
                <td class="py-2">Grand Total:</td>
                <td class="text-end py-2">Rp {{ number_format((float) $order->total_amount, 0, ',', '.') }}</td>
            </tr>
        </table>
    </div>
</div>

<div class="row text-center mt-5 pt-3">
    <div class="col-4">
        <p class="mb-5 small text-muted-print">Dibuat Oleh,</p>
        <div class="border-bottom mx-auto" style="width: 150px; height: 30px;"></div>
        <p class="mt-2 small fw-semibold">Staff Purchasing</p>
    </div>
    <div class="col-4">
        <p class="mb-5 small text-muted-print">Diperiksa Oleh,</p>
        <div class="border-bottom mx-auto" style="width: 150px; height: 30px;"></div>
        <p class="mt-2 small fw-semibold">Manajer Keuangan</p>
    </div>
    <div class="col-4">
        <p class="mb-5 small text-muted-print">Disetujui Oleh,</p>
        <div class="border-bottom mx-auto" style="width: 150px; height: 30px;"></div>
        <p class="mt-2 small fw-semibold">Direktur Procurement</p>
    </div>
</div>
@endsection
