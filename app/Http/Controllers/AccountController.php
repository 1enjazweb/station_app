<?php

namespace App\Http\Controllers;

use App\Models\Account;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AccountController extends Controller
{
    public function index() {
        $accounts = Account::where('station_id', Auth::id())->get();
        return view('accounts.index', compact('accounts'));
    }

    public function create() {
        return view('accounts.create');
    }

    public function store(Request $request) {
        $request->validate([
            'account_type' => 'required',
            'account_number' => 'required',
        ]);

        Account::create([
            'station_id' => Auth::id(),
            'account_type' => $request->account_type,
            'account_number' => $request->account_number,
        ]);

        return redirect()->route('accounts.index');
    }

    public function edit($id) {
        $account = Account::where('station_id', Auth::id())->findOrFail($id);
        return view('accounts.edit', compact('account'));
    }

    public function update(Request $request, $id) {
        $account = Account::where('station_id', Auth::id())->findOrFail($id);
        $account->update($request->only(['account_type', 'account_number']));
        return redirect()->route('accounts.index');
    }

    public function destroy($id) {
        Account::where('station_id', Auth::id())->findOrFail($id)->delete();
        return back();
    }
}