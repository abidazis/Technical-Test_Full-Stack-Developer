<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\TaskAttachment;
use Illuminate\Http\Request;

class TaskAttachmentController extends Controller
{
    public function store(Request $request, Task $task)
    {
        $request->validate([
            'file' => 'required|file|mimes:jpg,jpeg,png,pdf,docx,zip|max:5120', // Maksimal 5MB
        ]);

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $fileName = time() . '_' . $file->getClientOriginalName();
            // Simpan ke folder storage/app/public/attachments
            $filePath = $file->storeAs('attachments', $fileName, 'public');

            TaskAttachment::create([
                'task_id' => $task->id,
                'file_name' => $file->getClientOriginalName(),
                'file_path' => '/storage/' . $filePath,
                'file_size' => round($file->getSize() / 1024, 2) . ' KB',
                'mime_type' => $file->getClientMimeType(),
            ]);

            return redirect()->back()->with('message', 'Attachment uploaded successfully!');
        }

        return redirect()->back()->with('error', 'Failed to upload file.');
    }
}