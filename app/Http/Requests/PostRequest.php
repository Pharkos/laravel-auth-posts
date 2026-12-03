<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

// Regole di validazione per creare e modificare un post (store e update)
class PostRequest extends FormRequest
{
    // L'autorizzazione è già gestita altrove:
    // il middleware 'auth' controlla il login, PostPolicy controlla l'autore
    public function authorize(): bool
    {
        return true;
    }

    // Regole valide sia per la creazione che per la modifica
    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            // Immagine facoltativa: solo jpg/png/webp, massimo 2 MB
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ];
    }

    // Messaggi personalizzati per l'immagine: più chiari di quelli generati automaticamente
    // Formato: 'campo.regola' => 'messaggio'
    public function messages(): array
    {
        return [
            'image.image' => "Il file deve essere un'immagine.",
            'image.mimes' => 'Formati consentiti: JPG, PNG o WEBP.',
            'image.max' => "L'immagine non può superare i 2 MB.",
        ];
    }
}