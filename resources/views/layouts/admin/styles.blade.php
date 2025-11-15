@push('styles')
    <style>
        .container-fluid {
            padding: 0;
        }

        .card {
            background-color: white;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            margin-bottom: 1.5rem;
        }

        .card-header {
            background-color: white;
            border-bottom: 1px solid #eee;
            padding: 1rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .card-body {
            padding: 1.5rem;
        }

        .table {
            width: 100%;
            margin-bottom: 1rem;
            color: var(--dark-color);
            vertical-align: top;
            border-color: #dee2e6;
        }

        .table>thead {
            background-color: #f8f9fa;
        }

        .table>thead th {
            color: var(--primary-color);
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.85rem;
            padding: 0.75rem;
            vertical-align: middle;
        }

        .table>tbody td {
            padding: 0.75rem;
            vertical-align: middle;
        }

        .table-bordered> :not(caption)>*>* {
            border-width: 1px 0;
        }

        .table-hover>tbody>tr:hover {
            background-color: rgba(0, 0, 0, 0.075);
        }

        .btn-group {
            display: flex;
            gap: 0.25rem;
        }

        .btn-sm {
            padding: 0.25rem 0.5rem;
            font-size: 0.875rem;
            border-radius: 0.2rem;
        }

        .badge {
            display: inline-block;
            padding: 0.35em 0.65em;
            font-size: 0.75em;
            font-weight: 700;
            line-height: 1;
            text-align: center;
            white-space: nowrap;
            vertical-align: baseline;
            border-radius: 0.25rem;
        }

        .bg-success,
        .btn-success {
            background-color: var(--success-color) !important;
            color: white;
        }

        .bg-warning,
        .btn-warning {
            background-color: var(--warning-color) !important;
            color: #212529;
        }

        .bg-danger,
        .btn-danger {
            background-color: var(--danger-color) !important;
            color: white;
        }

        .bg-info,
        .btn-info {
            background-color: #0dcaf0 !important;
            color: white;
        }

        .alert {
            position: relative;
            padding: 1rem;
            margin-bottom: 1rem;
            border: 1px solid transparent;
            border-radius: 0.25rem;
        }

        .alert-success {
            color: #0f5132;
            background-color: #d1e7dd;
            border-color: #badbcc;
        }

        .alert-danger {
            color: #842029;
            background-color: #f8d7da;
            border-color: #f5c2c7;
        }

        .mt-4 {
            margin-top: 1.5rem !important;
        }

        .mb-4 {
            margin-bottom: 1.5rem !important;
        }

        .me-1 {
            margin-right: 0.25rem !important;
        }

        .d-flex {
            display: flex !important;
        }

        .justify-content-between {
            justify-content: space-between !important;
        }

        .align-items-center {
            align-items: center !important;
        }

        .text-center {
            text-align: center !important;
        }
    </style>
@endpush