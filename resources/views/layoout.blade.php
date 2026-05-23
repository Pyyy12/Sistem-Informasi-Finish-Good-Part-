<!DOCTYPE html>
<html>
<head>
    <title>Monitoring FG Part & Child Part - PT XYZ</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
        }

        .navbar {
            background: #1f2937;
            color: white;
            padding: 15px 30px;
            font-size: 20px;
            font-weight: bold;
        }

        .container {
            padding: 30px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.08);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th {
            background: #374151;
            color: white;
        }

        th, td {
            padding: 10px;
            border: 1px solid #ddd;
            font-size: 14px;
        }

        .btn {
            padding: 8px 12px;
            border: none;
            text-decoration: none;
            border-radius: 5px;
            color: white;
            cursor: pointer;
        }

        .btn-add { background: #2563eb; }
        .btn-edit { background: #f59e0b; }
        .btn-delete { background: #dc2626; }
        .btn-save { background: #16a34a; }

        input {
            padding: 8px;
            width: 100%;
            margin-bottom: 12px;
            box-sizing: border-box;
        }

        .search-box {
            display: flex;
            gap: 10px;
            margin-bottom: 15px;
        }

        .status-ok {
            background: #dcfce7;
            color: #166534;
            font-weight: bold;
            text-align: center;
        }

        .status-low {
            background: #fee2e2;
            color: #991b1b;
            font-weight: bold;
            text-align: center;
        }

        .alert {
            background: #dcfce7;
            color: #166534;
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 5px;
        }
    </style>
</head>
<body>

<div class="navbar">
    Monitoring FG Part & Child Part - PT XYZ
</div>

<div class="container">
    @yield('content')
</div>

</body>
</html>