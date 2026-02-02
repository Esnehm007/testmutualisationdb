<!DOCTYPE html>
<html>
<head>
    <title>Ajouter un Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <h1>Ajouter un Document pour {{ $student->first_name }} {{ $student->last_name }}</h1>
        
        <form method="POST" action="{{ route('students.add-document', $student->id) }}" enctype="multipart/form-data">
            @csrf
            
            <div class="mb-3">
                <label for="document_name" class="form-label">Nom du Document</label>
                <input type="text" class="form-control" id="document_name" name="document_name" required>
            </div>
            
            <div class="mb-3">
                <label for="document_type" class="form-label">Type de Document</label>
                <select class="form-control" id="document_type" name="document_type" required>
                    <option value="">Sélectionner un type</option>
                    <option value="CV">CV</option>
                    <option value="Lettre de Motivation">Lettre de Motivation</option>
                    <option value="Diplôme">Diplôme</option>
                    <option value="Relevé de Notes">Relevé de Notes</option>
                    <option value="Photo">Photo</option>
                    <option value="Autre">Autre</option>
                </select>
            </div>
            
            <div class="mb-3">
                <label for="document_file" class="form-label">Fichier</label>
                <input type="file" class="form-control" id="document_file" name="document_file" required>
                <small class="text-muted">Formats acceptés: PDF, DOC, DOCX, JPG, JPEG, PNG (max 2MB)</small>
            </div>
            
            <div class="mb-3">
                <label for="description" class="form-label">Description (optionnel)</label>
                <textarea class="form-control" id="description" name="description" rows="3"></textarea>
            </div>
            
            <button type="submit" class="btn btn-primary">Uploader</button>
            <a href="{{ route('students.show', $student->id) }}" class="btn btn-secondary">Annuler</a>
        </form>
    </div>
</body>
</html>