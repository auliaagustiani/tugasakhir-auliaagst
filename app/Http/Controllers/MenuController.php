<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Menu;

class MenuController extends Controller
{
    public function index() {
        $menus = \App\Models\Menu::all();
        return view('menu', compact('menus'));
    }

    public function store(Request $request) {
        $request->validate([
            'menu' => 'required',
            'harga' => 'required',
        ]);

        Menu::create([
            'menu' => $request->menu,
            'harga' => $request->harga,
            'deskripsi' => $request->deskripsi,
        ]);
        return redirect('/menu');
    }

    public function edit($id) {
        $menu = Menu::find($id);
        return view('edit-menu', compact('menu'));
    }

    public function update(Request $request, $id) {
        $menu = Menu::find($id);
        $menu->update([
            'menu' => $request->menu,
            'harga' => $request->harga,
            'deskripsi' => $request->deskripsi,
        ]);
        return redirect('/menu');
    }

    public function destroy($id){
        $menu = Menu::find($id);
        $menu->delete();
        return redirect('/menu');
    }
}
