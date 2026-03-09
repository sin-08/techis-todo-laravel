@extends('common.main')

@section('content')
    <div style="background-color: #f8d7da; padding: 20px;">
        <h1>クイズ更新画面</h1>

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
        <form action="{{ url('quiz12/update/' . $quiz->id) }}" method="post">
            @csrf
            
            <p>
                <label>名前を入力</label><br>
                <input type="text" name="name" value="{{ $quiz->name }}" placeholder="名前を入力">
            </p>

            <p>
                <label>数値を入力</label><br>
                <input type="number" name="type" value="{{ $quiz->type }}" placeholder="数値を入力">
            </p>
            </p>

            <input type="submit" value="送信ボタン">
        </form>
    </div>
@endsection