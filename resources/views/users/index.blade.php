<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>会員一覧</title>
    <style>
        body { font-family: sans-serif; margin: 40px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: left; }
        .nav { text-align: right; }
    </style>
</head>
<body>
    <h2>会員一覧画面</h2>
    <div class="nav">
        <a href="{{ route('users.create') }}">>> 登録</a>
    </div>
    <table>
        <thead>
            <tr>
                <th>名前</th>
                <th>電話番号</th>
                <th>メールアドレス</th>
                <th>操作</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
            <tr>
                <td>{{ $user->name }}</td>
                <td>{{ $user->phone }}</td>
                <td>{{ $user->email }}</td>
                <td><a href="{{ route('users.edit', $user->id) }}">>> 編集</a></td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>