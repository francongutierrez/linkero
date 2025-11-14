<?php

namespace App\Http\Controllers;

use App\Models\Link;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class LinkController extends Controller
{
    // Mostrar lista de links del usuario logueado
    public function index()
    {
        $links = Auth::user()->links()->orderBy('order')->get();
        return view('links.index', compact('links'));
    }

    // Mostrar formulario para crear un nuevo link
    public function create()
    {
        return view('links.create');
    }

    // Guardar nuevo link
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'url' => 'required|url',
        ]);

        Auth::user()->links()->create($request->only('title', 'url'));

        return redirect()->route('links.index')->with('success', 'Link creado correctamente.');
    }

    // Mostrar formulario de edición
    public function edit(Link $link)
    {
        // $this->authorize('update', $link);
        return view('links.edit', compact('link'));
    }

    // Actualizar un link existente
    public function update(Request $request, Link $link)
    {
        // $this->authorize('update', $link);

        $request->validate([
            'title' => 'required|string|max:255',
            'url' => 'required|url',
        ]);

        $link->update($request->only('title', 'url', 'active'));

        return redirect()->route('links.index')->with('success', 'Link actualizado correctamente.');
    }

    // Eliminar link
    public function destroy(Link $link)
    {
        //$this->authorize('delete', $link);
        $link->delete();

        return redirect()->route('links.index')->with('success', 'Link eliminado correctamente.');
    }

    // Mostrar el perfil público
    public function public($username)
    {
        $user = User::where('name', $username)->firstOrFail();
        $links = $user->links()->where('active', true)->orderBy('order')->get();

        return view('links.public', compact('user', 'links'));
    }

    public function toggleActive(Link $link)
    {
        // Verifica que el link pertenezca al usuario autenticado
        if ($link->user_id !== Auth::id()) {
            abort(403);
        }

        // Cambia el estado activo/inactivo
        $link->active = !$link->active;
        $link->save();

        return redirect()->route('links.index')->with('success', 'Estado del link actualizado.');
    }

    public function reorder(Request $request)
    {
        $links = $request->input('links');

        foreach ($links as $index => $id) {
            Link::where('id', $id)
                ->where('user_id', Auth::id())
                ->update(['order' => $index]);
        }

        return response()->json(['status' => 'ok']);
    }

}
