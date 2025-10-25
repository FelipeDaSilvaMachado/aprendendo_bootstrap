@extends('layouts.estrutura')

@section('content')
<h1>
    Editar Produto
</h1>
<form method="$_POST" action="{{ route('produto.update', $produtos['id']) }}">
    @csrf
    <div class="mb-3">
        <label>Nome</label>
        <input type="text" class="form-control" name="nome" value="{{$produtos['nome']}}" required>
    </div>
    <div class="mb-3">
        <label>Marca</label>
        <input type="text" class="form-control" name="marca" value="{{$produtos['marca']}}" required>
    </div>
    <div class="mb-3">
        <label>Preço</label>
        <input type="text" class="form-control" name="preco" value="{{$produtos['preco']}}" required>
    </div>
    <button type="submit" class="btn btn-primary">Alterar</button>
    <a href="{{ route('produto.index') }}" class="btn btn-secondary">Cancelar</a>
</form>
@endsection