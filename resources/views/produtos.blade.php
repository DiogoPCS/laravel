@foreach ($produtos as $produto)
    <a href="{{ route('deletar', ["id"=>$produto->id]) }}">{{ $produto->nome }}</a>
    <br />
@endforeach

{{-- <h1>{{ $produto->nome }}</h1>
<h1>{{ $produto->preco }}</h1>
<h1>{{ $produto->foto }}</h1>

<img src="{{ $produto->foto }}" alt="{{ $produto->alt }}">

<table>
    <tr>
        <td>Codigo</td>
        <td>Nome</td>
    </tr>
    <tr>
        <td>{{ $produto->nome }}</td>
        <td>{{ $produto->preco }}</td>
        <td>
            <a href="{{ route('deletar', ["id"=>$produto->id]) }}">{{ $produto->nome }}</a>
        </td>
    </tr>
</table> --}}