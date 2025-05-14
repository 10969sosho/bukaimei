<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        .returnButton {
            display: inline-block;
            padding: 10px 20px;
            background-color: #4e73df;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-family: Arial, sans-serif;
            font-weight: bold;
            margin-top: 20px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
            transition: background-color 0.3s;
        }
        .returnButton:hover {
            background-color: #375bd2;
        }
        .returnContainer {
            text-align: center;
            margin-top: 20px;
            padding: 15px;
            border-radius: 5px;
            background-color: #f8f9fa;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>
    <div class="returnContainer">
        <p><strong>Pembayaran berhasil!</strong> Klik tombol di bawah untuk kembali ke Buka IMEI</p>
        <a href="{{ route('home') }}" class="returnButton">Kembali ke Buka IMEI</a>
    </div>
</body>
</html> 