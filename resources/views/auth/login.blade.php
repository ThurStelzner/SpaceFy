<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Entrar</title>
</head>
<body>
    @if ($errors->any()) 
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        
        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus>
        
        <label for="password">Senha</label>
        <input type="password" id="password" name="password" required>

        <label for="remember">
            <input type="checkbox" id="remember" name="remember" value="1">
            Lembrar de mim
        </label>

        <button type="submit">Entrar</button>

    </form>
</body>
</html>