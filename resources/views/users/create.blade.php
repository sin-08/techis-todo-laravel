<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>会員登録</title>
</head>
<body>
    <h2>会員登録</h2>
    <form action="{{ route('users.store') }}" method="POST">
        @csrf
        <div><input type="text" name="name" placeholder="名前" required></div>
        <div><input type="text" name="phone" placeholder="電話番号" required></div>
        <div><input type="email" name="email" placeholder="メールアドレス" required></div>
        <button type="submit">登録</button>
    </form>
    <a href="{{ route('users.index') }}">戻る</a>
</body>
</html>