<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Espaço</title>
</head>
<body>
    @if ($errors->any())
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form method="POST" action="{{ route('espaco.update', $espaco) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <label for="image">Imagem do Espaço</label>
        <input type="file" id="image" name="image" accept="image/*">

        @if ($espaco->image) 
            <img src="{{ asset('storage/' . $espaco->image) }}" alt="{{ $espaco->name }}" width="120">
        @endif

        <label for="name">Nome do Espaço</label>
        <input type="text" id="name" name="name" value="{{ old('name', $espaco->name) }}" required>

        <label for="capacidade">Capacidade do Espaço</label>
        <input type="number" id="capacidade" name="capacidade" value="{{ old('capacidade', $espaco->capacidade)}}" required>

        <label for="preco">Preço por Hora</label>
        <input type="number" id="preco" name="preco" value="{{ old('preco', $espaco->preco) }}" step="0.01" min="1" required>

        <label for="estado">Estado do Espaço</label>
        <select name="estado" id="estado">
            <option value="" style="display:none;">
                Selecione
            </option>
            @foreach(['Livre', 'Reservado', 'Ocupado', 'Em Manutenção'] as $estado)
                <option value="{{ $estado }}" @selected(old('estado', $espaco->estado) === $estado)>{{ $estado }}</option>
            @endforeach
        </select>

        <button type="submit">Salvar Alterações</button>
    </form>
</body>
</html>