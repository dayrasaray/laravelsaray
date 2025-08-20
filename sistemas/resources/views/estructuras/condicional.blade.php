<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>estructuras de control</title>
</head>
<body>
    <h1>su nota es: {{$nota}}</h1>

    <p>
        Situacion:

        @if($nota>=2.96)
            aprovado
        @else
            no aprobado
        @endif    

    </p>
    <p>
        categoria:
        @if($nota>=0 && $nota<=1)
            pesimo
        @elseif($nota>1 && $nota<=2)
            bajo
        @elseif($nota>2 && $nota<=2.95)
            regular
        @elseif($nota>2.95 && $nota<=3.95)
            buena 
        @elseif($nota>3.95 && $nota<=5)
            excelente 
        @else
            Nota invalida 
        @endif
    </p>
</body>
</html>