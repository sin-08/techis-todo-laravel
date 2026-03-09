<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User; // これを忘れずに追加

class UserController extends Controller
{
    public function index() {
        $users = User::all();
        return view('users.index', compact('users'));
    }

    public function create() {
        return view('users.create');
    }

    public function store(Request $request) {
        User::create($request->all());
        return redirect()->route('users.index');
    }

    public function edit($id) {
        $user = User::findOrFail($id);
        return view('users.edit', compact('user'));
    }

    public function update(Request $request, $id) {
        User::findOrFail($id)->update($request->all());
        return redirect()->route('users.index');
    }

    public function destroy($id) {
        User::findOrFail($id)->delete();
        return redirect()->route('users.index');
    }
}
