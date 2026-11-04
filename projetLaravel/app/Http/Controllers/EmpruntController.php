<?php

namespace App\Http\Controllers;

use App\Models\Emprunt;
use App\Models\Livre;
use Illuminate\Support\Facades\DB;

class EmpruntController extends Controller
{
    public function emprunter(Livre $livre)
    {
        $message = DB::transaction(function () use ($livre) {
            $user = auth()->user();
            if (! $livre->disponible) {
                return 'Ce livre est déjà emprunté.';
            }
            if ($user->emprunts()->enCours()->count() >= 3) {
                return 'Vous avez atteint la limite de trois emprunts.';
            }
            Emprunt::create(['user_id' => $user->id, 'livre_id' => $livre->id, 'emprunte_le' => now(), 'retour_prevu_le' => now()->addDays(21)]);
            $livre->update(['disponible' => false]);

            return null;
        });

        return back()->with($message ? 'error' : 'success', $message ?: 'Livre emprunté.');
    }

    public function mes()
    {
        return view('emprunts.mes', ['emprunts' => auth()->user()->emprunts()->with('livre')->latest()->get()]);
    }

    public function retour(Emprunt $emprunt)
    {
        $emprunt->update(['rendu_le' => now()]);
        $emprunt->livre()->update(['disponible' => true]);

        return back()->with('success', 'Retour enregistré.');
    }

    public function retards()
    {
        return view('gestion.emprunts.retards', [
            'emprunts' => Emprunt::enCours()->whereDate('retour_prevu_le', '<', today())->with(['livre', 'user'])->get(),
        ]);
    }
}
