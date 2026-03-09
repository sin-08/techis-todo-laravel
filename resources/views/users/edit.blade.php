<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>会員編集</title>
</head>
<body>
    <h2>会員編集 会員ID: {{ $user->id }}</h2>
    <form action="{{ route('users.update', $user->id) }}" method="POST">
        @csrf
        <div><input type="text" name="name" value="{{ $user->name }}"></div>
        <div><input type="text" name="phone" value="{{ $user->phone }}"></div>
        <div><input type="email" name="email" value="{{ $user->email }}"></div>
        <button type="submit">編集</button>
    </form>

    <form action="{{ route('users.destroy', $user->id) }}" method="POST" style="margin-top: 10px;">
        @csrf
        <button type="submit" onclick="return confirm('本当に削除しますか？')">削除</button>
    </form>
    <a href="{{ route('users.index') }}">戻る</a>
</body>
</html>