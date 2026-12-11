<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Label QR Buku</title>
    <style>
@page { margin: 8mm; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 9px; color: #111; }
        table { width: 100%; border-collapse: separate; border-spacing: 4mm; }
        td.label-cell {
            border: 1px dashed #888;
            padding: 4px;
            text-align: center;
            vertical-align: middle;
            width: {{ $columns === 4 ? '25%' : '33.33%' }};
        }
        .qr-img { width: {{ $columns === 4 ? '68px' : '84px' }}; height: {{ $columns === 4 ? '68px' : '84px' }}; }
        .book-code { font-weight: bold; font-size: 10px; margin-top: 3px; }
        .book-title { font-size: 8px; line-height: 1.2; max-height: 22px; overflow: hidden; margin-top: 2px; }
</style>
</head>
<body>
    <table>
        @foreach (array_chunk($labels, $columns) as $row)
            <tr>
                @foreach ($row as $label)
                    <td class="label-cell">
                        <img class="qr-img" src="{{ $label['qr_base64'] }}" alt="QR">
                        <div class="book-code">{{ $label['code'] }}</div>
                        <div class="book-title">{{ \Illuminate\Support\Str::limit($label['title'], 38) }}</div>
                    </td>
                @endforeach
                @for ($i = count($row); $i < $columns; $i++)
                    <td style="border: none;"></td>
                @endfor
            </tr>
        @endforeach
    </table>
</body>
</html>
