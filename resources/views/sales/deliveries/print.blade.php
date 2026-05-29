@extends('layouts.print')

@section('title', 'Surat Jalan - ' . $delivery->number)

@section('document_title', 'SURAT JALAN')
@section('document_number', $delivery->number)

@section('content')
@include('partials.print-header')

<div class="row mb-4">
    <div class="col-6">
        <span class="text-muted-print text-uppercase small fw-bold d-block mb-1">Penerima (Customer):</span>
        <div class="fw-bold fs-6">{{ $delivery->customer->name }}</div>
        <p class="text-muted-print small mb-0">
            {{ $delivery->customer->address ?? 'No Address Listed' }}<br>
            {{ $delivery->customer->phone ?? 'No Phone Listed' }}
        </p>
    </div>
    <div class="col-6 text-end">
        <table class="table table-sm table-borderless ms-auto" style="max-width: 300px;">
            <tr>
                <td class="text-muted-print text-start small fw-bold">Tanggal Kirim:</td>
                <td class="text-end fw-semibold">{{ $delivery->date->format('d/m/Y') }}</td>
            </tr>
            <tr>
                <td class="text-muted-print text-start small fw-bold">Asal Gudang:</td>
                <td class="text-end fw-semibold">{{ $delivery->warehouse->name }}</td>
            </tr>
            <tr>
                <td class="text-muted-print text-start small fw-bold">Ref. Sales Order:</td>
                <td class="text-end fw-semibold">{{ $delivery->salesOrder?->number ?? '-' }}</td>
            </tr>
            <tr>
                <td class="text-muted-print text-start small fw-bold">Status:</td>
                <td class="text-end fw-bold text-uppercase">{{ $delivery->status }}</td>
            </tr>
        </table>
    </div>
</div>

@if ($delivery->notes)
<div class="mb-4 p-3 bg-light border-start border-3 border-secondary rounded">
    <span class="text-muted-print text-uppercase small fw-bold d-block mb-1">Catatan Pengiriman:</span>
    <div class="text-dark small">{{ $delivery->notes }}</div>
</div>
@endif

<div class="table-responsive mb-5">
    <table class="table table-striped align-middle">
        <thead>
            <tr class="table-dark">
                <th style="width: 10%">No</th>
                <th>Kode Produk</th>
                <th>Nama Produk</th>
                <th class="text-end" style="width: 25%">Jumlah / Qty</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($delivery->items as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td class="fw-semibold">{{ $item->product->code }}</td>
                    <td>{{ $item->product->name }}</td>
                    <td class="text-end fw-semibold">
                        {{ number_format((float) $item->qty, 2, ',', '.') }} {{ $item->product->unit ?? '' }}
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="row text-center mt-5 pt-3">
    <div class="col-3">
        <p class="mb-5 small text-muted-print">Dibuat Oleh,</p>
        <div class="border-bottom mx-auto" style="width: 120px; height: 30px;"></div>
        <p class="mt-2 small fw-semibold">Staff Gudang</p>
    </div>
    <div class="col-3">
        <p class="mb-5 small text-muted-print">Pengirim (Sopir),</p>
        <div class="border-bottom mx-auto" style="width: 120px; height: 30px;"></div>
        <p class="mt-2 small fw-semibold">Ekspedisi</p>
    </div>
    <div class="col-3">
        <p class="mb-5 small text-muted-print">Satpam Gudang,</p>
        <div class="border-bottom mx-auto" style="width: 120px; height: 30px;"></div>
        <p class="mt-2 small fw-semibold">Keamanan</p>
    </div>
    <div class="col-3">
        <p class="mb-5 small text-muted-print">Diterima Oleh,</p>
        <div class="border-bottom mx-auto" style="width: 120px; height: 30px;"></div>
        <p class="mt-2 small fw-semibold">Penerima Barang</p>
    </div>
</div>
@endsection
