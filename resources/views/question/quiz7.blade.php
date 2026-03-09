@extends('common.main')

@section('content')
    <div>
        <a href="{{ url('/quiz6') }}">quiz6の画面にurl関数で移動する</a>
    </div>

    <div>
        <a href="{{ route('quiz6_test') }}">quiz6の画面にroute関数で移動する</a>
    </div>

    <div>
        <a href="{{ url('/quiz9/' . $quiz->id) }}">quiz9の画面にurl関数で移動する</a>
    </div>

    <div>
        <a href="{{ route('quiz9_test', ['id' => $quiz->id]) }}">quiz9の画面にroute関数で移動する</a>
    </div>
 
    <form action="{{ url('/quiz9/' . $quiz->id) }}" method="post">
        @csrf {{-- LaravelのPOST送信で必須のセキュリティタグ --}}
        <input type="text" name="dummy">
        <input type="submit" value="送信ボタン">
    </form>
@endsection