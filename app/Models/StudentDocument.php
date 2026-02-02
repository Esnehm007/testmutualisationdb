<?php
/**Modele Utilisé par MongoDB */

namespace App\Models;

// Utilisez MongoDB\Laravel\Eloquent\Model au lieu de Jenssegers\Mongodb\Eloquent\Model
use MongoDB\Laravel\Eloquent\Model;

class StudentDocument extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'student_documents';

    protected $fillable = [
        'student_id',
        'document_name',
        'document_type',
        'file_path',
        'upload_date',
        'description',
    ];

    protected $casts = [
        'upload_date' => 'datetime',
    ];

    /**
     * Relation avec l'étudiant (MySQL)
     * Note: Ceci est une relation logique, pas une relation Eloquent standard
     */
    public function studentInfo()
    {
        // Cette méthode retournera l'étudiant depuis MySQL
        // Nous devons le récupérer manuellement
        return \App\Models\Student::find($this->student_id);
    }
}