@extends('common.main') {{-- common/main.blade.phpを継承する --}}

@section('content') {{-- 親ファイルの @yield('content') 部分に表示する --}}

    {{-- コントローラーから渡された $quiz の中身を表示する --}}
    <div style="background-color: #f8d7da; padding: 10px; border: 1px solid #ccc;">
        <p>ID : {{ $quiz->id }}</p>
        <p>名前 : {{ $quiz->name }}</p>
        <p>種別 : {{ $quiz->type }}</p>
        <p>作成日 : {{ $quiz->created_at }}</p>
        <p>更新日 : {{ $quiz->updated_at }}</p>
    </div>

@endsection