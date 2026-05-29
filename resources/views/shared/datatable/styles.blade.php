@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/plugins/dataTables.bootstrap5.min.css') }}">
    <style>
        :root {
            --erp-surface: #ffffff;
            --erp-surface-soft: #f8fafc;
            --erp-line: #e5eaf2;
            --erp-text: #0f172a;
            --erp-text-soft: #64748b;
            --erp-accent: #2563eb;
        }

        .card {
            border: 1px solid var(--erp-line);
            border-radius: 14px;
            box-shadow: 0 10px 28px rgba(15, 23, 42, 0.06);
            background: var(--erp-surface);
        }

        .card .table {
            margin-bottom: 0;
            border-collapse: separate;
            border-spacing: 0;
        }

        .card .table thead th {
            border-bottom: 1px solid var(--erp-line);
            background: var(--erp-surface-soft);
            color: var(--erp-text-soft);
            font-size: 12px;
            letter-spacing: .03em;
            text-transform: uppercase;
            font-weight: 700;
            padding-top: .9rem;
            padding-bottom: .9rem;
        }

        .card .table tbody td {
            border-bottom: 1px solid #edf1f7;
            color: var(--erp-text);
            padding-top: .9rem;
            padding-bottom: .9rem;
            vertical-align: middle;
        }

        .card .table tbody tr:hover {
            background: #fbfdff;
        }

        .card .table tbody tr:last-child td {
            border-bottom: 0;
        }

        .datatable-wrapper {
            padding-top: .25rem;
        }

        .datatable-wrapper .datatable-top,
        .datatable-wrapper .datatable-bottom {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: .85rem;
            margin-bottom: .85rem;
            flex-wrap: wrap;
        }

        .datatable-wrapper .datatable-input,
        .datatable-wrapper .datatable-selector {
            border: 1px solid var(--erp-line);
            border-radius: .6rem;
            padding: .48rem .7rem;
            font-size: .875rem;
            background: #fff;
            color: var(--erp-text);
            min-height: 38px;
        }

        .datatable-wrapper .datatable-input:focus,
        .datatable-wrapper .datatable-selector:focus {
            outline: none;
            border-color: #bfd3ff;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        }

        .datatable-wrapper .datatable-pagination-list {
            list-style: none;
            display: flex;
            gap: .25rem;
            margin: 0;
            padding: 0;
        }

        .datatable-wrapper .datatable-pagination-list-item-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 2.1rem;
            height: 2.1rem;
            border: 1px solid var(--erp-line);
            border-radius: .55rem;
            text-decoration: none;
            color: var(--erp-text-soft);
            background: #fff;
            font-size: .85rem;
            font-weight: 600;
            transition: all .16s ease;
        }

        .datatable-wrapper .datatable-pagination-list-item-link:hover {
            color: var(--erp-accent);
            border-color: #bfd3ff;
            background: #f5f9ff;
        }

        .datatable-wrapper .datatable-pagination-list-item.datatable-active .datatable-pagination-list-item-link {
            color: #fff;
            background: var(--erp-accent);
            border-color: var(--erp-accent);
        }

        .datatable-wrapper .datatable-disabled .datatable-pagination-list-item-link {
            opacity: .55;
            pointer-events: none;
        }

        .datatable-wrapper .datatable-info,
        .datatable-wrapper .datatable-dropdown {
            color: var(--erp-text-soft);
            font-size: .85rem;
        }

        .datatable-wrapper .datatable-sorter {
            color: var(--erp-text-soft);
            text-decoration: none;
        }

        .datatable-wrapper .datatable-sorter:hover {
            color: var(--erp-accent);
        }

        @media (max-width: 768px) {
            .card {
                border-radius: 12px;
            }

            .datatable-wrapper .datatable-input {
                width: 100%;
                min-width: 220px;
            }
        }
    </style>
@endpush
