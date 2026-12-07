<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar Espaço</title>
</head>
<body>
    @if (session('success'))
        <p>{{ session('success') }}</p>
    @endif

    @if ($errors->any()) 
        @foreach ($errors->all() as $error) 
            <li>{{ $error }}</li>
        @endforeach
    @endif

    <form method="POST" action="{{ route('espaco.store') }}" enctype="multipart/form-data">
        @csrf 

        <label for="image">Foto do Espaço</label>
        <input type="file" id="image" name="image" accept="image/*">

        <label for="name">Nome do Espaço</label>
        <input type="text" id="name" name="name" placeholder="EX: Espaço Festa" value="{{ old('name') }}" required>
    
        <label for="capacidade">Capacidade do Espaço</label>
        <input type="number" id="capacidade" name="capacidade" value="{{ old('capacidade') }}" required>

        <label for="preco">Preço por Hora</label>
        <input type="number" id="preco" name="preco" value="{{ old('preco') }}" step="0.01" min="1" required>
    
        <label for="estado">Estado do Espaço</label>
        <select name="estado" id="estado" required>
            <option value="" style="display:none;">Selecione</option>
            @foreach (['Livre', 'Reservado', 'Ocupado', 'Em Manutenção'] as $estado) 
                <option value="{{ $estado }}" @selected(old('estado') === $estado)>
                    {{ $estado }}
                </option>
            @endforeach
        </select>

        <button type="submit">Cadastrar</button>
    </form>
</body>
</html>