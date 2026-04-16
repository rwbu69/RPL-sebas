<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Page;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index()
    {
        $menu = Menu::whereNull('parent_menu')
            ->with(['submenu' => fn ($q) => $q->orderBy('urutan_menu', 'asc')])
            ->orderBy('urutan_menu', 'asc')
            ->get();

        return view('backend.content.menu.index', compact('menu'));
    }

    public function tambah()
    {
        $page = Page::where('status_page', 1)->orderBy('judul_page', 'asc')->get();

        // Tampilkan parent menu, status aktif dulu baru non-aktif
        $parentMenu = Menu::whereNull('parent_menu')
            ->orderByDesc('status_menu')
            ->orderBy('urutan_menu', 'asc')
            ->get();

        return view('backend.content.menu.tambah', compact('page', 'parentMenu'));
    }

    public function prosesTambah(Request $request)
    {
        $validated = $request->validate([
            'nama_menu' => 'required|string|max:255',
            'jenis_menu' => 'required|in:url,page',
            // form tambah memakai field link_url/link_page
            'link_url' => 'nullable|required_if:jenis_menu,url|url|max:255',
            'link_page' => 'nullable|required_if:jenis_menu,page|integer|exists:page,id_page',
            'target_menu' => 'required|in:_self,_blank',
            'urutan_menu' => 'required|integer',
            'parent_menu' => 'nullable|integer|exists:menu,id_menu',
            'status_menu' => 'required|in:0,1',
        ]);

        $menu = new Menu;
        $menu->nama_menu = $validated['nama_menu'];
        $menu->jenis_menu = $validated['jenis_menu'];
        // simpan URL atau id_page (untuk jenis_menu=page)
        $menu->url_menu = $validated['jenis_menu'] === 'url'
            ? $validated['link_url']
            : (string) $validated['link_page'];
        $menu->target_menu = $validated['target_menu'];
        $menu->urutan_menu = $validated['urutan_menu'];
        $menu->parent_menu = $validated['parent_menu'] ?? null;
        $menu->status_menu = (int) $validated['status_menu'];

        try {
            $menu->save();

            return redirect(route('menu.index'))->with('pesan', ['success', 'Menu berhasil ditambahkan']);
        } catch (\Exception $e) {
            return redirect(route('menu.index'))->with('pesan', ['danger', 'Menu gagal ditambahkan']);
        }
    }

    public function ubah($id)
    {
        $menu = Menu::findOrFail($id);

        $parentMenu = Menu::whereNull('parent_menu')
            ->where('id_menu', '!=', $menu->id_menu)
            ->orderBy('urutan_menu', 'asc')
            ->get();

        return view('backend.content.menu.ubah', compact('menu', 'parentMenu'));
    }

    public function prosesUbah(Request $request)
    {
        $validated = $request->validate([
            'id_menu' => 'required|integer|exists:menu,id_menu',
            'nama_menu' => 'required|string|max:255',
            'jenis_menu' => 'required|in:url,page',
            'url_menu' => 'required|string|max:255',
            'target_menu' => 'required|in:_self,_blank',
            'urutan_menu' => 'required|integer',
            'parent_menu' => 'nullable|integer|exists:menu,id_menu',
            'status_menu' => 'required|in:0,1',
        ]);

        $menu = Menu::findOrFail($validated['id_menu']);
        $menu->nama_menu = $validated['nama_menu'];
        $menu->jenis_menu = $validated['jenis_menu'];
        $menu->url_menu = $validated['url_menu'];
        $menu->target_menu = $validated['target_menu'];
        $menu->urutan_menu = $validated['urutan_menu'];
        $menu->parent_menu = $validated['parent_menu'] ?? null;
        $menu->status_menu = (int) $validated['status_menu'];

        try {
            $menu->save();

            return redirect(route('menu.index'))->with('pesan', ['success', 'Menu berhasil diubah']);
        } catch (\Exception $e) {
            return redirect(route('menu.index'))->with('pesan', ['danger', 'Menu gagal diubah']);
        }
    }

    public function hapus($id)
    {
        $menu = Menu::with('submenu')->findOrFail($id);

        try {
            // Hapus submenu dulu supaya tidak meninggalkan data orphan
            if ($menu->submenu->count()) {
                Menu::where('parent_menu', $menu->id_menu)->delete();
            }

            $menu->delete();

            return redirect(route('menu.index'))->with('pesan', ['success', 'Menu berhasil dihapus']);
        } catch (\Exception $e) {
            return redirect(route('menu.index'))->with('pesan', ['danger', 'Menu gagal dihapus']);
        }
    }

    public function order($idMenu, $idSwap)
    {
        $menu = Menu::findOrFail($idMenu);
        $menuOrder = $menu->urutan_menu;

        $swap = Menu::findOrFail($idSwap);
        $swapOrder = $swap->urutan_menu;

        $menu->urutan_menu = $swapOrder;
        $swap->urutan_menu = $menuOrder;

        try {
            $menu->save();
            $swap->save();

            return redirect(route('menu.index'))->with('pesan', ['success', 'Berhasil ubah urutan menu']);
        } catch (\Exception $e) {
            return redirect(route('menu.index'))->with('pesan', ['danger', 'Gagal ubah urutan menu']);
        }
    }
}
