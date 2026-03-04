<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Bảng cửu chương {{ $n }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-5">

    @if(!$isValid)
        <div class="alert alert-danger">
            Giá trị <strong>"{{ $n }}"</strong> không hợp lệ! Vui lòng nhập một số nguyên dương trên URL.
        </div>
    @else
        <div class="card shadow" style="max-width: 400px; margin: auto;">
            <div class="card-header bg-primary text-white text-center">
                <h3>Bảng cửu chương {{ $n }}</h3>
            </div>
            <div class="card-body">
                <ul class="list-group">
                    @for ($i = 1; $i <= 10; $i++)
                        <li class="list-group-item">
                            {{ $n }} x {{ $i }} = <strong>{{ $n * $i }}</strong>
                        </li>
                    @endfor
                </ul>
            </div>
        </div>
    @endif

    <div class="text-center mt-3">
        <a href="{{ url('/home') }}" class="btn btn-secondary">Quay lại trang chủ</a>
    </div>

</body></html>