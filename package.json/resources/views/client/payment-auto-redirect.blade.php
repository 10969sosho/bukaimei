<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mengalihkan ke Halaman Utama...</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            text-align: center;
            padding: 20px;
            background-color: #f8f9fa;
        }
        .container {
            max-width: 500px;
            margin: 0 auto;
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .progress {
            height: 10px;
            width: 100%;
            background-color: #e9ecef;
            border-radius: 5px;
            margin: 20px 0;
            overflow: hidden;
        }
        .progress-bar {
            height: 100%;
            background-color: #4e73df;
            width: 0%;
            border-radius: 5px;
            transition: width 1s linear;
        }
        .btn {
            display: inline-block;
            font-weight: 400;
            text-align: center;
            vertical-align: middle;
            user-select: none;
            padding: 0.375rem 0.75rem;
            font-size: 1rem;
            line-height: 1.5;
            border-radius: 0.25rem;
            text-decoration: none;
            color: #fff;
            background-color: #4e73df;
            border: 1px solid #4e73df;
            cursor: pointer;
            transition: color 0.15s, background-color 0.15s, box-shadow 0.15s;
        }
        .btn:hover {
            background-color: #375bd2;
            border-color: #375bd2;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Pembayaran Berhasil!</h2>
        <p>Terima kasih, pembayaran Anda telah berhasil diproses.</p>
        <p>Anda akan dialihkan ke halaman utama dalam <span id="countdown">3</span> detik...</p>
        <div class="progress">
            <div id="progress-bar" class="progress-bar"></div>
        </div>
        <a href="{{ route('home') }}" class="btn">Kembali Sekarang</a>
    </div>

    <script>
        // Auto-redirect to home page
        document.addEventListener('DOMContentLoaded', function() {
            let secondsLeft = 3;
            const countdownEl = document.getElementById('countdown');
            const progressBar = document.getElementById('progress-bar');
            const homeUrl = "{{ route('home') }}";
            
            progressBar.style.width = '0%';
            
            const interval = setInterval(function() {
                secondsLeft--;
                countdownEl.textContent = secondsLeft;
                progressBar.style.width = ((3 - secondsLeft) / 3 * 100) + '%';
                
                if (secondsLeft <= 0) {
                    clearInterval(interval);
                    // Redirect to home page
                    window.top.location.href = homeUrl;
                }
            }, 1000);
            
            // Notify the parent window that this page has loaded
            if (window.parent) {
                window.parent.postMessage('redirect-loaded', '*');
            }
        });
    </script>
</body>
</html> 