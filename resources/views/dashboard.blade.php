<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
</head>
<body>
    <h1>Olá {{ auth()->user()->name }}</h1>
    <span>Criado em: {{ auth()->user()->created_at }}</span>

    <a href="{{ route('espaco.create') }}">Cadastrar Espaço</a>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit">Sair</button>
    </form>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Nome</th>
                <th>Capacidade</th>
                <th>Preço/hora</th>
                <th>Estado</th>
                <th>Atualizado em</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($espacos as $espaco)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $espaco->name }}</td>
                    <td>{{ $espaco->capacidade }}</td>
                    <td>{{ number_format($espaco->preco, 2, ',', '.') }}</td>
                    <td>{{ $espaco->estado }}</td>
                    <td>{{ $espaco->updated_at->format('H:i d/m/Y') }}</td>
                    <td><a href="{{ route('espaco.edit', $espaco)}}">Editar</a>
                        <form method="POST" style="display: inline;" onsubmit="return confirm('Tem certeza que deseja excluir o espaço ({{ $espaco->name }})?')" action="{{ route('espaco.destroy', $espaco) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Excluir</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">Nenhum espaço cadastrado ainda.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>