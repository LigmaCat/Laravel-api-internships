<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Internship;
use App\Models\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Services\ActivityLogger;

class ApplicationController extends Controller
{
    public function index()
    {
        $applications = Application::all();

        return response()->json([
            'data' => $applications
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'users_id' => 'required|exists:users,id',
            'internships_id' => 'required|exists:internships,id',
            'group_id' => 'required|exists:groups,id',
        ]);

        DB::beginTransaction();

        try {
            $user = User::find($request->users_id);
            if (!$user) throw new \Exception('User not found');

            $internship = Internship::find($request->internships_id);
            if (!$internship) throw new \Exception('Internship not found');
            if ($internship->is_closed) throw new \Exception('Internship is closed');

            $exists = Application::where([
                'users_id' => $request->users_id,
                'internships_id' => $request->internships_id,
                'group_id' => $request->group_id,
            ])->exists();

            if ($exists) throw new \Exception('Already applied');

            $application = Application::create([
                'users_id' => $request->users_id,
                'internships_id' => $request->internships_id,
                'group_id' => $request->group_id,
                'motivation_letter' => $request->motivation_letter ?? null,
            ]);

            // ✅ Log the successful application creation
            ActivityLogger::log(
                $request,
                'application_created',
                'Application',
                $application->id,
                ['users_id' => $request->users_id, 'internships_id' => $request->internships_id]
            );

            DB::commit();

            return response()->json([
                'message' => 'Application created successfully',
                'data' => $application,
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();

            // ✅ Log the failure
            ActivityLogger::log(
                $request,
                'application_failed',
                'Application',
                null,
                ['error' => $e->getMessage()]
            );

            return response()->json([
                'message' => 'Failed to create application',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}