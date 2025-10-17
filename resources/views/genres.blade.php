<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gendre</title>
</head>
<body>
    <h1>Genre</h1>
    <p>Pilih buku sesuai genre kamu</p>

    @foreach ($genres as $item)
        <ul>
            <li>{{ $item['name']}}</li>
            <li>{{$item['description']}}</li>
        </ul>
    @endforeach
</body>
</html>