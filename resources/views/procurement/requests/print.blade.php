@extends('layouts.print')

@section('title', 'Purchase Request - ' . $request->number)

@section('document_title', 'PURCHASE REQUEST')
@section('document_number', $request->number)

@section('content')
@include('partials.print-header')

<div class="row mb-4">
    <div class="col-6">
        <span class="text-muted-print text-uppercase small fw-bold d-block mb-1">Departemen / Pemohon:</span>
        <div class="fw-bold fs-6">Bagian Pembelian / Internal</div>
        <p class="text-muted-print small mb-0">
            ERP Internal User
        </p>
    </div>
    <div class="col-6 text-end">
        <table class="table table-sm table-borderless ms-auto" style="max-width: 300px;">
            <tr>
                <td class="text-muted-print text-start small fw-bold">Tanggal PR:</td>
                <td class="text-end fw-semibold">{{ $request->date->format('d/m/Y') }}</td>
            </tr>
            <tr>
                <td class="text-muted-print text-start small fw-bold">Status:</td>
                <td class="text-end fw-bold text-uppercase">{{ $request->status }}</td>
            </tr>
        </table>
    </div>
</div>

@if ($request->description)
<div class="mb-4 p-3 bg-light border-start border-3 border-primary rounded">
    <span class="text-muted-print text-uppercase small fw-bold d-block mb-1">Keterangan / Keperluan:</span>
    <div class="text-dark small">{{ $request->description }}</div>
</div>
@endif

<div class="table-responsive mb-5">
    <table class="table table-striped align-middle">
        <thead>
            <tr class="table-dark">
                <th style="width: 10%">No</th>
                <th>Kode Produk</th>
                <th>Nama Produk</th>
                <th class="text-end" style="width: 20%">Jumlah (Qty)</th>
                <th>Catatan Item</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($request->items as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td class="fw-semibold">{{ $item->product->code }}</td>
                    <td>{{ $item->product->name }}</td>
                    <td class="text-end fw-semibold">
                        {{ number_format((float) $item->qty, 2, ',', '.') }} {{ $item->product->unit ?? 'PCS' }}
                    </td>
                    <td>{{ $item->description ?? '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="row text-center mt-5 pt-3">
    <div class="col-4">
        <p class="mb-5 small text-muted-print">Diminta Oleh,</p>
        <div class="border-bottom mx-auto" style="width: 150px; height: 30px;"></div>
        <p class="mt-2 small fw-semibold">Staff Pemohon / Pembuat</p>
    </div>
    <div class="col-4">
        <p class="mb-5 small text-muted-print">Diperiksa Oleh,</p>
        <div class="border-bottom mx-auto" style="width: 150px; height: 30px;"></div>
        <p class="mt-2 small fw-semibold">Kepala Departemen</p>
    </div>
    <div class="col-4">
        <p class="mb-5 small text-muted-print">Disetujui Oleh,</p>
        <div class="border-bottom mx-auto" style="width: 150px; height: 30px;"></div>
        <p class="mt-2 small fw-semibold">Direktur Keuangan / Procurement</p>
    </div>
</div>
@endsection
