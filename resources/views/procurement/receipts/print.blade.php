@extends('layouts.print')

@section('title', 'Goods Receipt - ' . $receipt->number)

@section('document_title', 'GOODS RECEIPT / TANDA TERIMA')
@section('document_number', $receipt->number)

@section('content')
@include('partials.print-header')

<div class="row mb-4">
    <div class="col-6">
        <span class="text-muted-print text-uppercase small fw-bold d-block mb-1">Diterima Dari (Supplier/Vendor):</span>
        <div class="fw-bold fs-6">
            {{ $receipt->purchaseOrder?->supplier?->name ?? 'Supplier' }}
        </div>
        <p class="text-muted-print small mb-0">
            {{ $receipt->purchaseOrder?->supplier?->address ?? '' }}
        </p>
    </div>
    <div class="col-6 text-end">
        <table class="table table-sm table-borderless ms-auto" style="max-width: 300px;">
            <tr>
                <td class="text-muted-print text-start small fw-bold">Tanggal Terima:</td>
                <td class="text-end fw-semibold">{{ $receipt->date->format('d/m/Y') }}</td>
            </tr>
            <tr>
                <td class="text-muted-print text-start small fw-bold">Ref. Purchase Order:</td>
                <td class="text-end fw-semibold">{{ $receipt->purchaseOrder?->number ?? '-' }}</td>
            </tr>
            <tr>
                <td class="text-muted-print text-start small fw-bold">Status:</td>
                <td class="text-end fw-bold text-uppercase">{{ $receipt->status }}</td>
            </tr>
        </table>
    </div>
</div>

@if ($receipt->description)
<div class="mb-4 p-3 bg-light border-start border-3 border-secondary rounded">
    <span class="text-muted-print text-uppercase small fw-bold d-block mb-1">Keterangan / Catatan Penerimaan:</span>
    <div class="text-dark small">{{ $receipt->description }}</div>
</div>
@endif

<div class="table-responsive mb-5">
    <table class="table table-striped align-middle">
        <thead>
            <tr class="table-dark">
                <th style="width: 10%">No</th>
                <th>Kode Produk</th>
                <th>Nama Produk</th>
                <th class="text-end" style="width: 25%">Jumlah Diterima (Qty)</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($receipt->items as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td class="fw-semibold">{{ $item->product->code }}</td>
                    <td>{{ $item->product->name }}</td>
                    <td class="text-end fw-semibold">
                        {{ number_format((float) $item->qty, 2, ',', '.') }} {{ $item->product->unit ?? 'PCS' }}
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="row text-center mt-5 pt-3">
    <div class="col-4">
        <p class="mb-5 small text-muted-print">Diserahkan Oleh (Supplier),</p>
        <div class="border-bottom mx-auto" style="width: 150px; height: 30px;"></div>
        <p class="mt-2 small fw-semibold">Pengirim / Kurir</p>
    </div>
    <div class="col-4">
        <p class="mb-5 small text-muted-print">Diterima & Diperiksa Oleh,</p>
        <div class="border-bottom mx-auto" style="width: 150px; height: 30px;"></div>
        <p class="mt-2 small fw-semibold">Staff Gudang (Penerima)</p>
    </div>
    <div class="col-4">
        <p class="mb-5 small text-muted-print">Diketahui Oleh,</p>
        <div class="border-bottom mx-auto" style="width: 150px; height: 30px;"></div>
        <p class="mt-2 small fw-semibold">Kepala Gudang / Supervisor</p>
    </div>
</div>
@endsection
