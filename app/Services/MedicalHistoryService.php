<?php

namespace App\Services;
use Illuminate\Support\Facades\Storage;
use App\Models\MedicalFile;
use App\Models\MedicalHistory;
use Illuminate\Http\Request;
use App\Services\MedicalFileService;
use Illuminate\Database\Eloquent\Collection;

class MedicalHistoryService
{
    protected MedicalFileService $medicalFileService;

    public function __construct(MedicalFileService $medicalFileService)
    {
        $this->medicalFileService = $medicalFileService;
    }
    public function index(): Collection
    {
        return MedicalHistory::with('medicalFiles')
            ->latest()
            ->get();
    }

    public function find(int $id): ?MedicalHistory
    {
        return MedicalHistory::with('medicalFiles')
            ->find($id);
    }

    public function getByPatientId(int $patientId): Collection
    {
        return MedicalHistory::with('medicalFiles')
            ->where('patient_id', $patientId)
            ->latest()
            ->get();
    }

    public function store(array $data): MedicalHistory
    {
        $medicalHistory = MedicalHistory::create([
            'patient_id'     => $data['patient_id'],
            'diagnosis_name' => $data['diagnosis_name'],
            'description'    => $data['description'] ?? null,
            'diagnosis_date' => $data['diagnosis_date'],
        ]);

        if (!empty($data['medical_files'])) {

            foreach ($data['medical_files'] as $item) {

                $uploadedFile = $item['file'];

                $path = $uploadedFile->store('medical-files', 'public');

                MedicalFile::create([
                    'medical_history_id' => $medicalHistory->id,
                    'file_name'          => $uploadedFile->getClientOriginalName(),
                    'file_path'          => $path,
                    'file_type'          => $uploadedFile->getClientMimeType(),
                    'notes'              => $item['notes'] ?? null,
                ]);
            }
        }

        return $medicalHistory->load('medicalFiles');
    }
public function update(MedicalHistory $medicalHistory, array $data, Request $request): MedicalHistory
{
    $medicalHistory->update([
        'diagnosis_name' => $data['diagnosis_name'] ?? $medicalHistory->diagnosis_name,
        'description'    => $data['description'] ?? $medicalHistory->description,
        'diagnosis_date' => $data['diagnosis_date'] ?? $medicalHistory->diagnosis_date,
    ]);

    $filesInput = $request->input('medical_files', []);
    $filesUploaded = $request->file('medical_files', []);

    foreach ($filesInput as $index => $item) {


        $uploadedFile = $filesUploaded[$index]['file']
            ?? $filesUploaded[$index]
            ?? null;

        $fileId = $item['id'] ?? null;

        if ($fileId) {

            $existingFile = MedicalFile::find($fileId);

            if ($existingFile) {

                $updateData = [
                    'notes' => $item['notes'] ?? $existingFile->notes,
                    'date'  => $item['date'] ?? $existingFile->date,
                ];


                if ($uploadedFile && is_object($uploadedFile)) {

                    if (
                        $existingFile->file_path &&
                        Storage::disk('public')->exists($existingFile->file_path)
                    ) {
                        Storage::disk('public')->delete($existingFile->file_path);
                    }

                    $path = $uploadedFile->store('medical-files', 'public');

                    $updateData['file_name'] = $uploadedFile->getClientOriginalName();
                    $updateData['file_path'] = $path;
                    $updateData['file_type'] = $uploadedFile->getClientMimeType();
                }

                $existingFile->update($updateData);
            }

        } else {

            // 🔥 ملف جديد
            if ($uploadedFile && is_object($uploadedFile)) {

                $path = $uploadedFile->store(
                    'tenant' . tenant('id') . '/medical-files',
                    'public'
                );

                MedicalFile::create([
                    'medical_history_id' => $medicalHistory->id,
                    'file_name'          => $uploadedFile->getClientOriginalName(),
                    'file_path'          => $path,
                    'file_type'          => $uploadedFile->getClientMimeType(),
                    'notes'              => $item['notes'] ?? null,
                    'date'               => $item['date'] ?? null,
                ]);
            }
        }
    }

    return $medicalHistory->load('medicalFiles');
}
public function delete(MedicalHistory $medicalHistory): void
{

    foreach ($medicalHistory->medicalFiles as $file) {

        if ($file->file_path && Storage::disk('public')->exists($file->file_path)) {
            Storage::disk('public')->delete($file->file_path);
        }

        $file->delete();
    }


    $medicalHistory->delete();
}
}
