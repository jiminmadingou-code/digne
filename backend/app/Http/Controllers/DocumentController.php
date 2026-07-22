<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    public function index()
    {
        $documents = Document::with('vehicle')->latest()->get();
        $vehicles  = Vehicle::orderBy('brand')->get();
        return view('documents.index', compact('documents', 'vehicles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'vehicle_id'  => 'required|exists:vehicles,id',
            'type'        => 'required|in:carte_grise,assurance,facture,controle_technique',
            'name'        => 'required|string|max:255',
            'file'        => 'required|file|mimes:pdf,jpg,jpeg,png|max:10240',
            'expiry_date' => 'nullable|date',
        ]);

        $file      = $request->file('file');
        $path      = $file->store('documents', 'private');
        $hash      = hash_file('sha256', $file->getRealPath());

        Document::create([
            'vehicle_id'  => $request->vehicle_id,
            'user_id'     => auth()->id(),
            'type'        => $request->type,
            'name'        => $request->name,
            'file_path'   => $path,
            'file_hash'   => $hash,
            'file_size'   => $file->getSize(),
            'expiry_date' => $request->expiry_date,
        ]);

        return back()->with('success', 'Document uploadé. Hash SHA256 calculé et stocké.');
    }

    public function download(Document $document)
    {
        if (!Storage::disk('private')->exists($document->file_path)) {
            return back()->with('error', 'Fichier introuvable.');
        }
        return Storage::disk('private')->download($document->file_path, $document->name);
    }

    public function verify(Document $document)
    {
        $ok = $document->verifyIntegrity();
        $msg = $ok
            ? '✅ Intégrité vérifiée — le document n\'a pas été modifié.'
            : '❌ ALERTE — Le document a été modifié depuis son enregistrement !';
        return back()->with($ok ? 'success' : 'error', $msg);
    }

    public function destroy(Document $document)
    {
        Storage::disk('private')->delete($document->file_path);
        $document->delete();
        return back()->with('success', 'Document supprimé.');
    }
}
