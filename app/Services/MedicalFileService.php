<?php

namespace App\Services;

use App\Models\MedicalFile;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Storage;
class MedicalFileService
{
    public function index(): Collection
    {
        return MedicalFile::latest()->get();
    }

    public function find(int $id): ?MedicalFile
    {
        return MedicalFile::find($id);
    }

public function store(array $data): ?MedicalFile
{
    $lastFile = null;

    foreach ($data['medical_files'] ?? [] as $item) {

        $uploadedFile = $item['file'];
        $path = $uploadedFile->store('medical-files', 'public');

        $lastFile = MedicalFile::create([
            'medical_history_id' => $data['medical_history_id'],
            'file_name'          => $uploadedFile->getClientOriginalName(),
            'file_path'          => $path,
            'file_type'          => $uploadedFile->getClientMimeType(),
            'notes'              => $item['notes'] ?? null,
            'date'              => $data['date'] ?? null,
        ]);
    }

    return $lastFile;
}


public function update(MedicalFile $medicalFile, array $data): MedicalFile
{
    $updateData = [
        'notes' => $data['notes'] ?? $medicalFile->notes,
        'date'  => $data['date'] ?? $medicalFile->date,
    ];

    // 🔥 لو فيه ملف جديد
    if (!empty($data['file'])) {

        $uploadedFile = $data['file'];

        if (is_object($uploadedFile)) {

            // delete old file
            if (
                $medicalFile->file_path &&
                Storage::disk('public')->exists($medicalFile->file_path)
            ) {
                Storage::disk('public')->delete($medicalFile->file_path);
            }

            // upload new file (tenant safe)
            $path = $uploadedFile->store('medical-files', 'public');

            $updateData['file_name'] = $uploadedFile->getClientOriginalName();
            $updateData['file_path'] = $path;
            $updateData['file_type'] = $uploadedFile->getClientMimeType();
        }
    }

    $medicalFile->update($updateData);

    return $medicalFile;
}

    public function delete(MedicalFile $MedicalFile): void
    {
        $MedicalFile->delete();
    }
}
