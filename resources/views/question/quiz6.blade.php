<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    {{-- common/main.blade.php を継承する --}}
@extends('common.main')

{{-- メインコンテンツ部分を指定する（親側の @yield('content') などに対応） --}}
@section('content')

    @foreach($quizzes as $quiz)
        <div style="background-color: #f8d7da; padding: 10px; margin-bottom: 10px; border: 1px solid #000;">
            <p>ID : {{ $quiz['id'] }}</p>
            <p>名前 : {{ $quiz['name'] }}</p>
            <p>種別 : {{ $quiz['type'] }}</p>
            <p>作成日 : {{ $quiz['created_at'] }}</p>
            <p>更新日 : {{ $quiz['updated_at'] }}</p>
        </div>
    @endforeach

@endsection


</body>
</html>