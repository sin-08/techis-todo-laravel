@extends('common.main')

@section('content')
    <div style="background-color: #f8d7da; padding: 20px;">
        <h1>クイズ登録画面</h1>

        {{-- エラーメッセージの表示 --}}
        @if ($errors->any())
            <div style="color: red;">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ url('/quiz10/store') }}" method="post">
            @csrf
            
            <p>
                <label>名前を入力</label><br>
                <input type="text" name="name">
            </p>

            <p>
                <label>数値を入力</label><br>
                <input type="number" name="type">
            </p>

            <input type="submit" value="送信ボタン">
        </form>
    </div>
@endsection