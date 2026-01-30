<?php

namespace App\Http\Controllers;

use App\Models\Test;
use Illuminate\Http\Request;

class TestController extends Controller
{
    public function menu()
    {
        return view('tests.menu');
    }

    public function index()
    {
        $tests = Test::all();
        return view('tests.index', compact('tests'));
    }

    public function show($id)
    {
        $test = Test::findOrFail($id);
        return view('tests.show', compact('test'));
    }

    public function create()
    {
        return view('tests.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'  => ['required', 'string', 'max:255'],
            'skill' => ['required', 'integer'],
            'bio'   => ['nullable', 'string'],
        ]);

        Test::create($data);

        return redirect()->route('tests.index');
    }
    public function destroy($id)
    {
        $test = Test::findOrFail($id);
        $test->delete();
        

        return redirect()->route('tests.index');
    }
}
