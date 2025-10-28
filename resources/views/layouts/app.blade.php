  <!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - MLM System</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .sidebar { background-color: #343a40; color: white; min-height: 100vh; padding: 20px; }
        .sidebar a { color: #fff; text-decoration: none; display: block; padding: 10px; border-radius: 5px; margin-bottom: 5px; }
        .sidebar a:hover { background-color: #495057; }
        .card { border: none; box-shadow: 0 2px 4px rgba(0,0,0,0.1); margin-bottom: 20px; }
        .stat-card { border-left: 4px solid #007bff; }
        .badge-qualified { background-color: #28a745; }
        .badge-unqualified { background-color: #dc3545; }
        .table-striped tbody tr:hover { background-color: #f5f5f5; }
        .btn-custom { border-radius: 5px; padding: 8px 16px; }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-3">
                <div class="sidebar">
                    <h5 class="text-center mb-4">📊 MLM System</h5>
                    <a href="{{ route('rewards.index') }}"><i class="fas fa-trophy"></i> Thưởng Đồng Chia</a>
                    <a href="{{ route('users.index') }}"><i class="fas fa-users"></i> Danh sách NPP</a>
                    <a href="{{ route('extractor.index') }}"><i class="fas fa-link"></i> Trích xuất nội dung</a>
                    <hr>
                    <a href="{{ route('admin.statistics') }}"><i class="fas fa-chart-bar"></i> Thống kê</a>
                </div>
            </div>
            <div class="col-md-9">
                <div style="padding: 20px;">
                    @if($message = session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ $message }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif
                    @if($error = session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ $error }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif
                    @yield('content')
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</body>
</html>