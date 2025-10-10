<?php

namespace App\Data;

use App\Models\Application;

class ApplicationPdfData
{

    public function __construct(
        public $applicationId
    ) {

    }

    public function toArray(): array
    {
        $application = Application::with(['user', 'files'])->find($this->applicationId);
        $user = $application->user;

        return [
            'user' => [
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
                'birth_date' => $user->birth_date,
                'gender' => $user->gender,
                'country' => $user->country
            ],
            'application' => [
                'comment' => $application->comment,
                'created_at' => $application->created_at->format('Y-m-d H:i:s'),
            ],
            'files' => $application->files->map(function ($file) {
                return [
                    'file_url' => $file->file,
                    'created_at' => $file->created_at->format('Y-m-d H:i:s'),
                ];
            })->toArray()
        ];
    }
}