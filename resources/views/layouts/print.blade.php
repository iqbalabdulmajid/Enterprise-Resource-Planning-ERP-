<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - ERP System</title>
    <!-- [Google Font] Family -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@300;400;500;600;700&display=swap">
    <!-- Bootstrap 5 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <!-- FontAwesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body { 
            background-color: #f1f5f9; 
            font-family: 'Public Sans', system-ui, -apple-system, sans-serif; 
            padding: 24px;
            color: #1e293b;
        }
        .print-container { 
            background: #ffffff; 
            border: 1px solid #e2e8f0; 
            padding: 48px; 
            max-width: 850px; 
            margin: 0 auto; 
            box-shadow: 0 10px 15px -3px rgba(0,0,0,0.05), 0 4px 6px -4px rgba(0,0,0,0.05);
            border-radius: 8px;
        }
        .border-dashed { 
            border-style: dashed !important; 
        }
        .text-muted-print {
            color: #64748b !important;
        }
        @media print {
            body { 
                background: #ffffff; 
                color: #000000; 
                padding: 0; 
            }
            .print-container { 
                border: none; 
                padding: 0; 
                max-width: 100%; 
                box-shadow: none; 
                border-radius: 0;
            }
            .no-print { 
                display: none !important; 
            }
            .text-muted-print {
                color: #475569 !important;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    <div class="no-print d-flex justify-content-center gap-2 mb-4">
        <button onclick="window.print()" class="btn btn-primary px-4 py-2 fw-semibold shadow-sm">
            <i class="fa-solid fa-print me-2"></i> Cetak Sekarang
        </button>
        <button onclick="window.close()" class="btn btn-outline-secondary px-4 py-2 fw-semibold shadow-sm">
            <i class="fa-solid fa-xmark me-2"></i> Tutup
        </button>
    </div>
    
    <div class="print-container">
        @yield('content')
    </div>

    <script>
        // Automatically trigger print dialog on page load
        window.addEventListener('DOMContentLoaded', () => {
            setTimeout(() => {
                window.print();
            }, 500);
        });
    </script>
</body>
</html>
