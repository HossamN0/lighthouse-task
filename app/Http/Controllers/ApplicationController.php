<?php

namespace App\Http\Controllers;

use App\Data\ApplicationPdfData;
use App\Http\Requests\Application\StoreApplicationRequest;
use App\Models\Application;
use App\Models\ApplicationFile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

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

            foreach ($validated['files'] as $index => $file) {
                if ($request->hasFile('files.' . $index)) {
                    $filePath = $request->file('files.' . $index)->store('applications', 'r2');
                }
                ApplicationFile::create([
                    'application_id' => $application->id,
                    'file' => $filePath
                ]);
            }
            DB::commit();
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
