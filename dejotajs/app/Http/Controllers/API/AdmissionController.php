<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\AdmissionRequest;
use App\Http\Resources\AdmissionResource;
use App\Models\Admission;
use Illuminate\Http\Request;

class AdmissionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $admissions = Admission::all();

        $admissions->load('ageGroup');
        return AdmissionResource::collection($admissions);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(AdmissionRequest $request)
    {
        $validated = $request->validated();

        $admission = Admission::create([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'required_level' => $validated['required_level'],
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'age_group_id' => $validated['age_group_id']
        ]);

        $admission->ageGroup()->update([
            'status_admission' => true
        ]);

        return (new AdmissionResource($admission))
            ->response()
            ->setStatusCode(201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Admission $admission)
    {
        $admission->load('ageGroup');
        return new AdmissionResource($admission);
    }


    public function showRequiredLevels()
    {
        $requiredLevels = Admission::select('required_level')->distinct()->get()->pluck('required_level');
        return response()->json($requiredLevels);
    }

    public function filterAdmissions(Request $request)
    {
        $query = Admission::with([
            'ageGroup.danceGroup'
        ]);

        if ($request->filled('city')) {
            $query->whereHas('ageGroup.danceGroup', function ($q) use ($request) {
                $q->where('city', $request->city);
            });
        }

        if ($request->filled('genre')) {
            $query->whereHas('ageGroup.danceGroup', function ($q) use ($request) {
                $q->where('genre', $request->genre);
            });
        }

        if ($request->filled('required_level')) {
            $query->where('required_level', $request->required_level);
        }

        $admissions = $query->get()->map(function ($admission) {
            $ageGroup = $admission->ageGroup;

            return array_merge($admission->toArray(), [
                'dance_group' => $ageGroup?->danceGroup,
                'groupName' => $ageGroup?->danceGroup?->name ?? 'Nezināms kolektīvs',
                'ageGroupName' => $ageGroup?->name,
                'ageGroup' => $ageGroup?->age_group,
            ]);
        });

        return response()->json([
            'data' => $admissions
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Admission $admission)
    {
        $admission->delete();
        return new AdmissionResource($admission);
    }
}
