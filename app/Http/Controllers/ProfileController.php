<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function updateAvatar(Request $request)
    {
        // 1) Validamos el archivo.
        $request->validate([
            'avatar' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $user = auth()->user();

        // 2) Borramos el avatar anterior, si lo tenía.
        if ($user->avatar) {
            Storage::disk('public')->delete($user->avatar);
        }

        // 3) Guardamos el nuevo en storage/app/public/avatars.
        $ruta = $request->file('avatar')->store('avatars', 'public');

        // 4) Guardamos la RUTA en la BD.
        $user->update(['avatar' => $ruta]);

        return back()->with('status', 'Foto de perfil actualizada.');
    }
}