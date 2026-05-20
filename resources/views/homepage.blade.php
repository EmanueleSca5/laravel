<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">


    </head>
    <body>
        <style>
            h1{color: black}
        </style>
        <h1>Homepage</h1>
        @if($name == "Emanuele")
            <h2>Benvenuto {{$name}} </h2>
        <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Quia sit architecto sint dolorum sunt necessitatibus debitis, illum error incidunt provident veritatis laudantium quo saepe dolores vero magnam, omnis molestiae sapiente! Lorem ipsum dolor sit amet consectetur adipisicing elit. Nihil quia consequatur natus ullam nam illo dolor quam officia dignissimos minima eos, itaque ratione atque, eius aspernatur quod impedit eveniet mollitia!</p>
        @else 
         <h2>Benvenuto utente</h2>
        @endif

        <a href="/pagina1">Vai alla pagina 1</a>
        <a href="/pagina2">Vai alla pagina 2</a>

    </body>
</html>
