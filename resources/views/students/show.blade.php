<!DOCTYPE html>
<html>
<head>
    <title>Détails de l'Étudiant</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <h1>Détails de l'Étudiant</h1>
        
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        
        <div class="card mb-4">
            <div class="card-header">
                <h2>Informations Personnelles (MySQL)</h2>
            </div>
            <div class="card-body">
                <p><strong>ID:</strong> {{ $student->id }}</p>
                <p><strong>Nom:</strong> {{ $student->last_name }}</p>
                <p><strong>Prénom:</strong> {{ $student->first_name }}</p>
                <p><strong>Email:</strong> {{ $student->email }}</p>
                <p><strong>Téléphone:</strong> {{ $student->phone ?? 'Non renseigné' }}</p>
                <p><strong>Adresse:</strong> {{ $student->address ?? 'Non renseignée' }}</p>
                <p><strong>Date de Naissance:</strong> {{ $student->date_of_birth ? $student->date_of_birth->format('d/m/Y') : 'Non renseignée' }}</p>
            </div>
        </div>
        
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h2>Documents (MongoDB)</h2>
                <a href="{{ route('students.add-document.form', $student->id) }}" class="btn btn-success">Ajouter un Document</a>
            </div>
            <div class="card-body">
                @if($documents->count() > 0)
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Nom du Document</th>
                                <th>Type</th>
                                <th>Date d'Upload</th>
                                <th>Description</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($documents as $document)
                            <tr>
                                <td>{{ $document->document_name }}</td>
                                <td>{{ $document->document_type }}</td>
                                <td>{{ $document->upload_date->format('d/m/Y H:i') }}</td>
                                <td>{{ $document->description ?? 'Aucune description' }}</td>
                                <td>
                                    <a href="{{ Storage::url($document->file_path) }}" target="_blank" class="btn btn-primary btn-sm">Voir</a>
                                    <form action="{{ route('students.delete-document', [$student->id, $document->id]) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Supprimer ce document?')">Supprimer</button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <p>Aucun document trouvé pour cet étudiant.</p>
                @endif
            </div>
        </div>
        
        <a href="{{ route('students.index') }}" class="btn btn-secondary mt-3">Retour à la liste</a>
    </div>
</body>
</html>