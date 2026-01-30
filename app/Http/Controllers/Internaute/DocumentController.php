<?php

namespace App\Http\Controllers\Internaute;

use App\Models\Document;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\Controller;
use App\Http\Requests\DocumentFormRequest;

class DocumentController extends Controller
{
    public function index()
    {
        $document = Document::where('user_id', Auth::id())->first();
        return view('internaute.documents', compact('document'));
    }

    public function store(DocumentFormRequest $request)
    {
        $document = Document::where('user_id', Auth::id())->first();

        $data = ['user_id' => Auth::id()];

        foreach (['cv', 'lettre_motivation', 'recommandation', 'autre_document'] as $field) {
            if ($request->hasFile($field)) {
                $data[$field] = $request->file($field)->store('documents', 'public');
            }
        }

        if ($document) {
            $document->update($data); // modification uniquement
        } else {
            Document::create($data); // première fois
        }

        return back()->with('success', 'Documents enregistrés avec succès');
    }
}
