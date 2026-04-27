<!DOCTYPE html>
<html>
<head>
    <title>Пользователь с возрастом 30</title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        .user-info { 
            background: #f5f5f5; 
            padding: 20px; 
            border-radius: 8px;
            margin: 10px 0;
        }
    </style>
</head>
<body>
    <h1>Информация о пользователе</h1>
    
    <div class="user-info">
        <p><strong>ID:</strong> {{ $user->id }}</p>
        <p><strong>Имя:</strong> {{ $user->name }}</p>
        <p><strong>Возраст:</strong> {{ $user->age }}</p>
        <p><strong>Зарплата:</strong> {{ $user->salary }}</p>
    </div>
</body>
</html>