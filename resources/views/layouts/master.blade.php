<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Trang Web của tôi')</title>
    <style>
        header {
            background: #333;
            color: #fff;
            padding: 20px;
            text-align: center;
        }

        footer {
            background: #eee;
            padding: 10px;
            text-align: center;
            position: fixed;
            bottom: 0;
            width: 100%;
        }

        nav a {
            color: white;
            margin: 0 15px;
            text-decoration: none;
        }

        .content {
            padding: 50px;
            text-align: center;
        }
    </style>
</head>

<body>

    <header>
        <h1>My Laravel Site</h1>
        <nav>
            <a href="{{ url('/home') }}">Trang chủ</a>
            <a href="{{ url('/contact') }}">Liên hệ</a>
        </nav>
    </header>

    <div class="content">
        @yield('content')
    </div>

    <footer>

    </footer>

</body>

</html>