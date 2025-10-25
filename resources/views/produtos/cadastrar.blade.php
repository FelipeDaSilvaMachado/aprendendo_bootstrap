@extends('layouts.estrutura')

@section('content')
<h1>
    Novo Produto
</h1>
<form method="$_POST" action="{{ route('produto.store') }}">
    @csrf
    <div class="mb-3">
        <label>Nome</label>
        <input type="text" class="form-control" name="nome" required>
    </div>
    <div class="mb-3">
        <label>Marca</label>
        <input type="text" class="form-control" name="marca" required>
    </div>
    <div class="mb-3">
        <label>Preço</label>
        <input type="text" class="form-control" name="preco" required>
    </div>
    <button type="submit" class="btn btn-primary">Cadastrar</button>
    <a href="{{ route('produto.index') }}" class="btn btn-secondary">Cancelar</a>
</form>
@endsection