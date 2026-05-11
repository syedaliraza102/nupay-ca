<?php

namespace App\Http\Controllers\Api;

use App\Models\User;
use App\Models\School;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\SchoolSession;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class SchoolController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'base_url' => ['required', 'string', 'max:255'],
            'sch_name' => ['nullable', 'string', 'max:255'],
            'sch_address' => ['nullable', 'string', 'max:255'],
            'admin_email' => ['nullable', 'email', 'max:255'],
            'total_students' => ['nullable', 'integer', 'min:0'],
        ]);


        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors(),
            ], 422);
        }

        $data = $validator->validated();

        // Split create vs update (avoid updateOrCreate)
        $school = School::firstWhere('base_url', $data['base_url']);
        if (! $school) {
            $school = School::create([
                'base_url' => $data['base_url'],
                'name' => $data['sch_name'] ?? null,
                'sch_address' => $data['sch_address'] ?? null,
                'admin_email' => $data['admin_email'] ?? null,
                'total_students' => $data['total_students'] ?? null,
            ]);

            // Ensure accountant user using School helper
            $school->ensureAdminUser();

        } else {
            $school->fill([
                'name' => $data['sch_name'] ?? $school->name,
                'sch_address' => $data['sch_address'] ?? $school->sch_address,
                'admin_email' => $data['admin_email'] ?? $school->admin_email,
                'total_students' => $data['total_students'] ?? $school->total_students,
            ]);
            $school->save();
        }

        return response()->json([
            'status' => 'ok',
            'message' => "Webhook processed successfully.",
        ]);
    }

    public function activateSession(Request $request){
        // dd($request->all());
        $validator = Validator::make($request->all(), [
            'base_url' => ['required', 'string', 'max:255'],
            'id' => ['required', 'string', 'max:255'],
            'session' => ['nullable', 'string', 'max:255'],
        ]);


        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors(),
            ], 422);
        }


        $data = $validator->validated();
        $school = School::where('base_url', $data['base_url'])->first();
        $extId = $data['id'];
        $isActive = true;
        $name = $data['session'] ?? null;
        DB::transaction(function () use ($school, $extId, $name, $isActive) {

            // 1. Make all sessions inactive for this school
            SchoolSession::where('school_id', $school->id)
                ->update(['is_active' => false]);

            $existing = SchoolSession::where('school_id', $school->id)
                ->where('external_id', $extId)
                ->first();

            $finalName = $name ?: ($existing->name ?? null); // use old if new empty

            // 2. Activate or create the incoming session
            SchoolSession::updateOrCreate(
                [
                    'school_id'   => $school->id,
                    'external_id' => $extId,
                ],
                [
                    'name'      => $finalName,
                    'is_active' => $isActive,
                ]
            );

        });
        return response()->json([
            'status' => 'ok',
            'message' => "Webhook processed successfully.",
        ]);

    }
}


