<?php

namespace App\Http\Controllers;

use App\Data\ApplicationPdfData;
use App\Http\Requests\Application\StoreApplicationRequest;
use App\Mail\ApplicationSubmittedMail;
use App\Models\Application;
use App\Models\ApplicationFile;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class ApplicationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreApplicationRequest $request)
    {
        $user = Auth::user();
        $validated = $request->validated();
        DB::beginTransaction();
        try {
            $application = Application::create([
                'user_id' => $user->id,
                'comment' => $validated['comment'],
            ]);

            $files = [];
            foreach ($validated['files'] as $index => $file) {
                if ($request->hasFile('files.' . $index)) {
                    $filePath = $request->file('files.' . $index)->store('applications', 'r2');
                    $appFile = ApplicationFile::create([
                        'application_id' => $application->id,
                        'file' => $filePath
                    ]);
                    $files[] = $appFile;
                }
            }
            $pdf = Pdf::loadView('pdf.application', [
                'user' => $user,
                'application' => $application,
                'files' => $files
            ]);
            $pdfPath = storage_path('app/pdf/application-' . $application->id . '.pdf');
            $pdf->save($pdfPath);
            Mail::to(env('MAIL_FROM_ADDRESS'))->send(new ApplicationSubmittedMail($application, $user, $pdfPath));
            unlink($pdfPath);
            DB::commit();
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Application submitted successfully'
                ]);
            }
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
        return redirect(route('dashboard', absolute: false));
    }

    /**
     * Display the specified resource.
     */
    public function show(Application $application)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Application $application)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Application $application)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Application $application)
    {
        //
    }
}
