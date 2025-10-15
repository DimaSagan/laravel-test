<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Mock Data Example</title>
</head>
<body>
    <h1>Мок-данные (через контроллер Laravel)</h1>

    @foreach ($items as $item)
        <div>
            <h3>{{ $item['title'] }}</h3>
            <p>{{ $item['body'] }}</p>
        </div>
    @endforeach
</body>
</html>
