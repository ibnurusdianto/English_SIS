<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kartu Anggota Perpustakaan</title>
    <style>
@page { margin: 10mm; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 9px; color: #1f2937; }
        .pair-row { margin-bottom: 8mm; page-break-inside: avoid; }
        table.cards-table { border-collapse: separate; border-spacing: 5mm 0; }
        td.id1-card {
            width: 85.6mm;
            height: 54mm;
            border: 1px solid #1d4ed8;
            border-radius: 4px;
            padding: 3.5mm;
            vertical-align: top;
            box-sizing: border-box;
        }
        .card-header {
            background-color: #1d4ed8;
            color: #fff;
            padding: 3px 6px;
            font-weight: bold;
            font-size: 10px;
            margin-bottom: 5px;
        }
        .photo-box {
            width: 18mm;
            height: 23mm;
            border: 1px solid #cbd5e1;
            text-align: center;
            vertical-align: middle;
            background-color: #f8fafc;
        }
        .photo-box img { width: 18mm; height: 23mm; object-fit: cover; }
        .qr-box { width: 18mm; text-align: center; }
        .qr-box img { width: 17mm; height: 17mm; }
        .rules-title { font-weight: bold; font-size: 9.5px; color: #1d4ed8; margin-bottom: 4px; border-bottom: 1px solid #cbd5e1; padding-bottom: 2px; }
        ul.rules { margin: 4px 0 0 14px; padding: 0; font-size: 8px; line-height: 1.45; }
</style>
</head>
<body>
    @foreach ($cards as $card)
        <div class="pair-row">
            <table class="cards-table">
                <tr>
                    <td class="id1-card">
                        <div class="card-header">KARTU ANGGOTA PERPUSTAKAAN - BIMBEL ENGLISH</div>
                        <table style="width: 100%;">
                            <tr>
                                <td class="photo-box">
                                    @if ($card['photo_base64'])
                                        <img src="{{ $card['photo_base64'] }}" alt="Foto">
                                    @else
                                        <span style="font-size: 8px; color: #64748b;">FOTO</span>
                                    @endif
                                </td>
                                <td style="padding: 0 5px; vertical-align: top;">
                                    <div style="font-size: 10.5px; font-weight: bold;">{{ $card['name'] }}</div>
                                    <div style="margin-top: 2px;">No: <strong>{{ $card['member_code'] }}</strong></div>
                                    <div>Tipe: {{ $card['detail_label'] }}</div>
                                    <div>Terdaftar: {{ $card['joined_at'] }}</div>
                                    <div>Berlaku s/d: {{ $card['valid_until'] }}</div>
                                </td>
                                <td class="qr-box">
                                    <img src="{{ $card['qr_base64'] }}" alt="QR">
                                    <div style="font-size: 7px;">{{ $card['member_code'] }}</div>
                                </td>
                            </tr>
                        </table>
                    </td>
                    <td class="id1-card">
                        <div class="rules-title">TATA TERTIB ANGGOTA PERPUSTAKAAN</div>
                        <ul class="rules">
                            <li>Kartu ini wajib dibawa saat meminjam atau mengembalikan buku.</li>
                            <li>Kartu tidak dapat dipindahtangankan kepada orang lain.</li>
                            <li>Jaga kebersihan dan keutuhan buku yang dipinjam.</li>
                            <li>Kembalikan buku tepat waktu untuk menghindari denda keterlambatan.</li>
                            <li>Apabila kartu hilang, segera lapor kepada petugas perpustakaan.</li>
                        </ul>
                        <div style="margin-top: 8px; font-size: 7.5px; color: #475569; text-align: right;">
                            Dicetak: {{ now('Asia/Jakarta')->format('d/m/Y') }}
                        </div>
                    </td>
                </tr>
            </table>
        </div>
    @endforeach
</body>
</html>
