<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konversi Terbilang ke Angka</title>
    @vite('resources/css/app.css')
</head>
<body>
    <div class="container">
        <h1>Konversi Terbilang ke Angka</h1>
        <p class="subtitle">Batasan: 0 - 100 Juta Rupiah</p>

        <form action="{{ route('convert') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="terbilang">Input Terbilang:</label>
                <input 
                    type="text" 
                    id="terbilang" 
                    name="terbilang" 
                    placeholder="Contoh: seratus dua puluh lima ribu empat ratus lima belas"
                    value="{{ $input ?? '' }}"
                    required
                >
            </div>

            <button type="submit">Konversi</button>
        </form>

        @if(isset($error))
        <div class="result" style="background: #f5f5f5; border-left: 3px solid #000;">
            <div class="result-label">Error:</div>
            <div class="result-value" style="font-size: 16px;">{{ $error }}</div>
        </div>
        @elseif(isset($result))
        <div class="result">
            <div class="result-label">Hasil Konversi:</div>
            <div class="result-value">{{ number_format($result, 0, ',', '.') }}</div>
        </div>
        @endif

        <div class="example">
            <strong>Contoh:</strong><br>
            • seratus dua puluh lima ribu empat ratus lima belas → 125.415<br>
            • lima juta tiga ratus ribu → 5.300.000<br>
            • seratus juta → 100.000.000 (maksimal)
        </div>
    </div>
</body>
</html>
