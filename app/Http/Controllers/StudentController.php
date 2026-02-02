<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\StudentDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class StudentController extends Controller
{
    /**
     * Afficher la liste des étudiants (depuis MySQL)
     */
    public function index()
    {
        $students = Student::all();
        return view('students.index', compact('students'));
    }

    /**
     * Afficher le formulaire de création d'étudiant
     */
    public function create()
    {
        return view('students.create');
    }

    /**
     * Enregistrer un nouvel étudiant dans MySQL
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:50',
            'last_name' => 'required|string|max:50',
            'email' => 'required|email|unique:students,email',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'date_of_birth' => 'nullable|date',
        ]);

        Student::create($validated);

        return redirect()->route('students.index')
            ->with('success', 'Étudiant créé avec succès!');
    }

    /**
     * Afficher les détails d'un étudiant avec ses documents
     */
    public function show($id)
    {
        // Récupérer l'étudiant depuis MySQL
        $student = Student::findOrFail($id);
        
        // Récupérer les documents depuis MongoDB
        $documents = StudentDocument::where('student_id', $id)->get();

        return view('students.show', compact('student', 'documents'));
    }

    /**
     * Afficher le formulaire d'ajout de document
     */
    public function showAddDocumentForm($studentId)
    {
        $student = Student::findOrFail($studentId);
        return view('students.add-document', compact('student'));
    }

    /**
     * Ajouter un document pour un étudiant (dans MongoDB)
     */
    public function addDocument(Request $request, $studentId)
    {
        $request->validate([
            'document_name' => 'required|string|max:100',
            'document_type' => 'required|string|max:50',
            'document_file' => 'required|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:2048',
            'description' => 'nullable|string',
        ]);

        // Vérifier que l'étudiant existe dans MySQL
        $student = Student::findOrFail($studentId);

        // Gérer le fichier uploadé
        $file = $request->file('document_file');
        $fileName = time() . '_' . $file->getClientOriginalName();
        $filePath = $file->storeAs('documents', $fileName, 'public');

        // Créer le document dans MongoDB
        StudentDocument::create([
            'student_id' => $studentId,
            'document_name' => $request->document_name,
            'document_type' => $request->document_type,
            'file_path' => $filePath,
            'upload_date' => now(),
            'description' => $request->description,
        ]);

        return redirect()->route('students.show', $studentId)
            ->with('success', 'Document ajouté avec succès!');
    }

    /**
     * Supprimer un document (de MongoDB)
     */
    public function deleteDocument($studentId, $documentId)
    {
        $document = StudentDocument::findOrFail($documentId);
        
        // Vérifier que le document appartient à l'étudiant
        if ($document->student_id != $studentId) {
            return redirect()->back()->with('error', 'Document non trouvé!');
        }

        // Supprimer le fichier physique
        Storage::disk('public')->delete($document->file_path);
        
        // Supprimer l'entrée dans MongoDB
        $document->delete();

        return redirect()->route('students.show', $studentId)
            ->with('success', 'Document supprimé avec succès!');
    }
}