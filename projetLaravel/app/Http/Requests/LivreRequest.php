<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class LivreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isRole('bibliothecaire', 'admin') ?? false;
    }

    public function rules(): array
    {
        return [
            'titre' => ['required', 'string', 'max:255'],
            'auteur_id' => ['required', 'exists:auteurs,id'],
            'categorie_id' => ['required', 'exists:categories,id'],
            'annee' => ['nullable', 'integer', 'min:0', 'max:'.now()->year],
            'nb_pages' => ['nullable', 'integer', 'min:1'],
            'isbn' => ['nullable', 'string', 'max:255', Rule::unique('livres', 'isbn')->ignore($this->route('livre'))],
            'resume' => ['nullable', 'string'],
            'disponible' => ['sometimes', 'boolean'],
        ];
    }
}
