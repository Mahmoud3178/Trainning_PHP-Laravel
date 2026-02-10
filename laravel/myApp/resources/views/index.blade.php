<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <h3>helooooooooooooooooooo</h3>
{{-- view section --}}
    {{-- balde name --}}
    @php
    @dump($anyName);

    // foreach ($anyName as $key=>$value ){
    //     echo $value.'<br>';
    // }



    // @endforeach
    @endphp



    {{-- <a href="{{ route('printmyname',['name'=>'mahmoud']) }}" style="color: red">print my name</a> --}}
    {{-- if not groub --}}

    <a href="{{ route(name: 'test.printmyname',['name'=>'mahmoud']) }}" style="color: red">print my name</a>
{{-- عشان اشغل ال كونديشن هنا لازم استخدم البالد نام فهمت الفكره ؟؟؟؟؟؟؟؟؟؟؟؟؟؟؟ --}}
    @if($anyName=='ahmed')
    
    <h1>ahmed</h1>

@endif

    {{-- balde name --}}

{{-- ودي بردو في اي مكان تيتخدم وصلت --}}
    @foreach($anyName as $key => $value)
    {{ $value }} <br>
@endforeach


</body>
</html>
