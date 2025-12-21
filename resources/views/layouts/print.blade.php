<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>@yield('title')</title>

    <style>
        body, html {
            margin: 0;
            padding: 0;
            background: white;
            font-family: Arial, sans-serif;
        }

        /* A4 setup */
        @page {
            size: A4;
            margin: 15mm;
        }

        /* Bersihkan layout agar polos */
        * {
            box-shadow: none !important;
            background: none !important;
        }

        .print-area {
            width: 100%;
            margin: 0;
            padding: 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        td {
            padding: 3px 0;
            vertical-align: top;
        }

        h1 {
            font-size: 18pt;
            margin: 0;
            padding: 0;
        }

        .section {
            margin-bottom: 12px;
        }

        /* Tombol hilang saat print */
        .no-print {
            display: none !important;
        }
    </style>

</head>
<body>

<div class="print-area">
    @yield('content')
</div>

</body>
</html>
