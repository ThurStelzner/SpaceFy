<?php

namespace App\Http\Controllers;

use App\Models\Espaco;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class EspacoController extends Controller
{
    public function create(): View
    {
        return view('espaco.create');
    }

    public function edit(Espaco $espaco): View
    {
        return view('espaco.edit', compact('espaco'));
    }

    public function update(Request $request, Espaco $espaco): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:225'],
            'capacidade' => ['required', 'integer', 'min:1'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,webp,png', 'max:2048'],
            'preco' => ['required', 'numeric', 'min:1'],
            'estado' => ['required', 'in:Livre,Reservado,Ocupado,Em Manutenção'],
        ]);

        if ($request->hasfile('image')) {
            if ($espaco->image) {
                Storage::disk('public')->delete($espaco->image);
            }
            $validated['image'] = $request->file('image')->store('espacos', 'public');
        }

        $espaco->update($validated);

        return redirect()->route('dashboard')->with('success', 'Espaço atualizado com sucesso!');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:225'],
            'capacidade' => ['required', 'integer', 'min:1'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'preco' => ['required', 'numeric', 'min:1'],
            'estado' => ['required', 'in:Livre,Reservado,Ocupado,Em Manutenção'],
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('espacos', 'public');
        }

        Espaco::create($validated);

        return redirect()->route('dashboard')
            ->with('success', 'Espaço cadastrado com sucesso!');
    }

    public function index(): View
    {
        $espacos = Espaco::latest()->get();

        return view('dashboard', compact('espacos'));
    }

    public function destroy(Espaco $espaco): RedirectResponse
    {
        if ($espaco->image) {
            Storage::disk('public')->delete($espaco->image);
        }

        $espaco->delete();

        return redirect()->route('dashboard')->with('success', 'Espaço excluido com sucesso!');
    }
}
