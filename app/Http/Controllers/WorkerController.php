<?php

namespace App\Http\Controllers;

use App\Models\Worker;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class WorkerController extends Controller
{
    public function index() {
        $workers = Worker::where('station_id', Auth::id())->get();
        return view('workers.index', compact('workers'));
    }

    public function create() {
        return view('workers.create');
    }

    public function store(Request $request) {
        $request->validate([
            'name' => 'required',
            'phone' => 'required|unique:workers',
            'password' => 'required|min:6',
        ]);

        Worker::create([
            'station_id' => Auth::id(),
            'name' => $request->name,
            'phone' => $request->phone,
            'password' => Hash::make($request->password), // تشفير كلمة المرور
        ]);

        return redirect()->route('workers.index');
    }

    public function edit($id) {
        $worker = Worker::where('station_id', Auth::id())->findOrFail($id);
        return view('workers.edit', compact('worker'));
    }

    public function update(Request $request, $id) {
        $worker = Worker::where('station_id', Auth::id())->findOrFail($id);
        
        $data = $request->only(['name', 'phone']);
        if($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $worker->update($data);
        return redirect()->route('workers.index');
    }

    public function destroy($id) {
        Worker::where('station_id', Auth::id())->findOrFail($id)->delete();
        return back();
    }
}