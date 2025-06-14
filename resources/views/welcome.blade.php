<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Khan</title>
</head>
<body>
    {{-- Current url  --}}
    <h1>{{url()->current()}}</h1>
    {{-- full url  --}}
    <h1>{{url()->full()}}</h1>

    {{-- Name routes --}}

    <a href="{{route('hm')}}">Home page</a>
</body>
</html>