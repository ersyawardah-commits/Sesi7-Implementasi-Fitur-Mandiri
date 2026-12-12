<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Http\Requests\MenuRequest;
use App\Models\KategoriMenu;
use App\Models\Menu;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class MenuController extends Controller
{
    public function index(): View
    {
        return view('kasir.menu.index', [
            'menus' => Menu::with('kategori')->orderBy('nama_menu')->get(),
        ]);
    }

    public function create(): View
    {
        return view('kasir.menu.create', [
            'kategoris' => KategoriMenu::orderBy('nama_kategori')->get(),
        ]);
    }

    public function store(MenuRequest $request): RedirectResponse
    {
        Menu::create($request->validated());

        return redirect()->route('kasir.menu.index')
            ->with('success', 'Menu berhasil ditambahkan.');
    }

    public function edit(Menu $menu): View
    {
        return view('kasir.menu.edit', [
            'menu' => $menu,
            'kategoris' => KategoriMenu::orderBy('nama_kategori')->get(),
        ]);
    }

    public function update(MenuRequest $request, Menu $menu): RedirectResponse
    {
        $menu->update($request->validated());

        return redirect()->route('kasir.menu.index')
            ->with('success', 'Menu berhasil diperbarui.');
    }

    public function destroy(Menu $menu): RedirectResponse
    {
        try {
            $menu->delete();
        } catch (QueryException) {
            // Menu yang sudah dipakai pada pesanan tidak boleh dihapus.
            return back()->with('error', 'Menu sudah dipakai pada pesanan. Nonaktifkan saja statusnya.');
        }

        return redirect()->route('kasir.menu.index')
            ->with('success', 'Menu berhasil dihapus.');
    }
}
