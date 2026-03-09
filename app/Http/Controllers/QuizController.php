<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\support\Facades\Auth;
use App\Models\Quiz;
use App\Models\Company;
use App\Models\Sale;


class QuizController extends Controller
{
    // 前の問題で作った index 関数もここにあってOKです
    public function index()
    {
        return view('quiz2');
    }

    // 今回追加する show 関数（必ず { } の中に入れる！）
    public function show()
    {
        // ヒント①：Quizzesテーブルから全データを取得
        $quizzes = \App\Models\Quiz::get();

        // ヒント②：取得したデータを 'quizzes' という名前でビューに渡す
        return view('question.quiz3', compact('quizzes'));
    }
    
    public function quiz4_show(){
        $fruits = "orange";
        return view('question.quiz4',  compact('fruits'));
    } 

    public function login(){
        return view('question.quiz5');
    } 

    public function quiz6_show() {
    // Quizテーブルから全データを取得（一例です）
    $quizzes = \App\Models\Quiz::all();
    // questionフォルダ内のquiz6.blade.phpを開き、変数を渡す
    return view('question.quiz6', compact('quizzes'));
    }

    public function quiz7_show() {
    // first()で、抽出対象データのうち初めの1件のみを取得
    $quiz = Quiz::first();
    return view('question.quiz7', compact('quiz'));
}

    public function quiz8_redirect() {
    // quiz7 のページへリダイレクト（転送）させる
    return redirect('/quiz7');
}

// 引数に $id を入れることで、URLの {id} の値を受け取れます
public function quiz9_show($id) {
    // 届いたIDを元に、find関数でデータを1件抽出
    $quiz = \App\Models\Quiz::find($id);

    // quiz9.blade.php にデータを渡して表示
    return view('question.quiz9', compact('quiz'));
}

public function quiz10_show() {
    return view('question.quiz10');
}

// 登録処理（今回は呼び出し確認のみ）
public function quiz10_store(Request $request) {
    // 1. バリデーションを行う
    $request->validate([
        'name' => 'required|max:30', // 必須・30文字以内
        'type' => 'required',        // 必須
    ]);

    // 2. Quizテーブルへの登録処理 (create関数)
    Quiz::create([
        'name' => $request->name,
        'type' => $request->type,
    ]);

    // 3. クイズ登録画面にリダイレクト
    return redirect()->route('quiz10_test');
}

public function quiz11_show_all() {
    // Companiesテーブルから全件取得
    $companies = Company::all();
    
    // Salesテーブルから全件取得
    $sales = Sale::all();

    // 両方の変数を compact でビューに渡す
    return view('question.quiz11', compact('companies', 'sales'));
}

public function quiz11_show_get() {
    // 【Companiesテーブル】
    // 創立日に '-03-' を含み、かつ住所が 'テスト２' で始まるデータを抽出
    $companies = Company::where('founding_date', 'LIKE', '%-03-%')
                        ->where('address', 'LIKE', 'テスト２%')
                        ->get();
    
    // 【Salesテーブル】
    // 企業IDが 2、または売上が 8000 より大きいデータを、売上の降順（大きい順）で取得
    $sales = Sale::where('company_id', 2)
                 ->orWhere('sales', '>', 8000)
                 ->orderBy('sales', 'desc')
                 ->get();

    // ビューにデータを渡す（ファイル名は quiz11.blade.php を再利用）
    return view('question.quiz11', compact('companies', 'sales'));
}

public function quiz12_show($id) {
    $quiz = Quiz::findOrFail($id);
    return view('question.quiz12', compact('quiz'));
}

public function quiz12_update(Request $request, $id) {
    // ① バリデーションを行う
    $request->validate([
        'name' => 'required|max:30',
        'type' => 'required',
    ]);

    // ② 更新対象のデータを検索する
    $quiz = Quiz::find($id);

    // ③ update関数で更新処理を行う
    $quiz->update([
        'name' => $request->name,
        'type' => $request->type,
    ]);

    // ④ quiz3.blade.php が開かれるようにリダイレクト
    // route関数を使う場合は、一覧表示のルート名（例: quiz3_index 等）を指定してください
    return redirect('/quiz3'); 
}

public function quiz12_delete($id) {
    // ① 削除対象のデータを検索する
    $quiz = Quiz::find($id);

    // ② delete関数で削除処理を行う
    $quiz->delete();

    // ③ quiz3.blade.php が開かれるようにリダイレクト
    return redirect('/quiz3');
}

}