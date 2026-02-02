<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TerbilangController extends Controller
{
    public function index()
    {
        return view('terbilang');
    }

    public function convert(Request $request)
    {
        $request->validate([
            'terbilang' => 'required|string'
        ]);

        $terbilang = strtolower(trim($request->terbilang));
        $result = $this->terbilangToNumber($terbilang);

        // Validasi batasan 0 - 100 juta rupiah
        if ($result < 0 || $result > 100000000) {
            return view('terbilang', [
                'input' => $request->terbilang,
                'error' => 'Nilai harus berada dalam rentang 0 sampai 100 juta rupiah (100.000.000)'
            ]);
        }

        return view('terbilang', [
            'input' => $request->terbilang,
            'result' => $result
        ]);
    }

    private function terbilangToNumber($terbilang)
    {
        // Mapping kata dasar ke angka
        $numbers = [
            'nol' => 0,
            'satu' => 1,
            'dua' => 2,
            'tiga' => 3,
            'empat' => 4,
            'lima' => 5,
            'enam' => 6,
            'tujuh' => 7,
            'delapan' => 8,
            'sembilan' => 9,
            'sepuluh' => 10,
            'sebelas' => 11,
        ];

        // Bersihkan input
        $terbilang = trim(strtolower($terbilang));
        
        // Ganti 'se' dengan 'satu' untuk kemudahan parsing
        $terbilang = preg_replace('/\bse(?=ratus|ribu|juta)\b/', 'satu', $terbilang);
        
        // Split berdasarkan kata kunci (juta, ribu)
        $result = 0;
        
        // Proses juta
        if (preg_match('/(.+?)\s*juta/i', $terbilang, $matches)) {
            $result += $this->parseSegment($matches[1]) * 1000000;
            $terbilang = preg_replace('/(.+?)\s*juta\s*/i', '', $terbilang, 1);
        }
        
        // Proses ribu
        if (preg_match('/(.+?)\s*ribu/i', $terbilang, $matches)) {
            $result += $this->parseSegment($matches[1]) * 1000;
            $terbilang = preg_replace('/(.+?)\s*ribu\s*/i', '', $terbilang, 1);
        }
        
        // Proses sisa (ratusan, puluhan, satuan)
        if (!empty(trim($terbilang))) {
            $result += $this->parseSegment(trim($terbilang));
        }
        
        return $result;
    }

    private function parseSegment($segment)
    {
        $numbers = [
            'nol' => 0,
            'satu' => 1,
            'dua' => 2,
            'tiga' => 3,
            'empat' => 4,
            'lima' => 5,
            'enam' => 6,
            'tujuh' => 7,
            'delapan' => 8,
            'sembilan' => 9,
            'sepuluh' => 10,
            'sebelas' => 11,
        ];

        $segment = trim(strtolower($segment));
        $result = 0;
        
        // Proses ratusan
        if (preg_match('/(.+?)\s*ratus/i', $segment, $matches)) {
            $hundreds = trim($matches[1]);
            if ($hundreds === 'satu') {
                $result += 100;
            } elseif (isset($numbers[$hundreds])) {
                $result += $numbers[$hundreds] * 100;
            }
            $segment = preg_replace('/(.+?)\s*ratus\s*/i', '', $segment, 1);
        }
        
        // Proses puluhan dan satuan
        $segment = trim($segment);
        
        // Cek untuk "... belas" (12-19)
        if (preg_match('/(.+?)\s*belas/i', $segment, $matches)) {
            $base = trim($matches[1]);
            if (isset($numbers[$base])) {
                $result += 10 + $numbers[$base];
            }
            return $result;
        }
        
        // Cek untuk "... puluh ..."
        if (preg_match('/(.+?)\s*puluh/i', $segment, $matches)) {
            $tens = trim($matches[1]);
            if (isset($numbers[$tens])) {
                $result += $numbers[$tens] * 10;
            }
            $segment = preg_replace('/(.+?)\s*puluh\s*/i', '', $segment, 1);
        }
        
        // Proses satuan yang tersisa
        $segment = trim($segment);
        if (!empty($segment) && isset($numbers[$segment])) {
            $result += $numbers[$segment];
        }
        
        return $result;
    }
}
