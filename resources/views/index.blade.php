<!DOCTYPE html>
<html>
    <head>
        <title>Atividade 07/08</title>
        <meta charset="UTF-8">
    </head>
    <body>
        <h1>Listagem de Produtos<h1>
        @foreach($products as $product)
        <div>
            <p>{{ $product->name }}</p>
            <P>{{ $product->price }}</p>
            <P>{{ $product->description }}</p>
        </div>
        @endforeach
    </body>
</html>