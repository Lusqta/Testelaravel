<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Teste Text-to-Speech</title>
</head>
<body>

    <h1>Digite o texto para ouvir</h1>

    <form action="/speak" method="POST">
        @csrf
        <textarea name="text" rows="5" cols="50" placeholder="Digite algo..."></textarea>
        <br>
        <button type="submit">🔊 Ouvir</button>
    </form>

    @if(isset($audioBase64) && $audioBase64)
        <div style="margin-top: 20px;"> 
            <h2>Audio Gerado:</h2>

            <audio controls autoplay>
                <source src="data:audio/mpeg;base64, {{ $audioBase64 }}" type="audio/mpeg">
                Seu navegador não suporta o elemento de áudio.
            </audio>
        </div>
        @endif

        @if(session('error'))
            <p style="color: red;"> {{ session('error') }} </p>
            @endif

</body>
</html>