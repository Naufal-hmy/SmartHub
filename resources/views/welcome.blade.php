<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Smart-Hub Dashboard</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #f8f9fa; color: #333; margin: 0; }
        nav { background-color: #2c3e50; padding: 15px; color: white; text-align: center; }
        .container { padding: 30px; }
        table { width: 100%; border-collapse: collapse; background: white; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        th, td { padding: 12px; border: 1px solid #dee2e6; text-align: left; }
        th { background-color: #34495e; color: white; }
        .badge { padding: 5px 10px; border-radius: 4px; font-size: 0.8em; }
        .available { background-color: #27ae60; color: white; }
        .borrowed { background-color: #e67e22; color: white; }
    </style>
</head>
<body>
    <nav>
        <h1>Smart-Hub Management System</h1>
    </nav>
    <div class="container">
        <h2>Inventaris Peralatan</h2>
        <table>
            <thead>
                <tr>
                    <th>Nama Alat</th>
                    <th>Deskripsi</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($equipments as $item)
                <tr>
                    <td>{{ $item->name }}</td>
                    <td>{{ $item->description }}</td>
                    <td>
                        <span class="badge {{ $item->status }}">
                            {{ strtoupper($item->status) }}
                        </span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>
</html>