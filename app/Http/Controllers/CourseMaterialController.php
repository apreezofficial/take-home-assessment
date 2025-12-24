<?php

namespace App\Http\Controllers;

use App\Repositories\CourseMaterialRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Response;

class CourseMaterialController extends Controller
{
    protected $courseMaterialRepository;

    public function __construct(CourseMaterialRepositoryInterface $courseMaterialRepository)
    {
        $this->courseMaterialRepository = $courseMaterialRepository;
    }

    public function upload(Request $request, $courseId)
    {
        $request->validate([
            'material' => 'required|file|max:100000', // 100MB for videos
        ]);

        $file = $request->file('material');
        $materialType = $file->getClientOriginalExtension();

        // Store the file in S3
        $path = $this->courseMaterialRepository->store($file, $courseId, $materialType);

        // Return response
        return response()->json(['path' => $path], 201);
    }

    public function index($courseId)
    {
        $materials = $this->courseMaterialRepository->findByCourse($courseId);
        return view('courses.materials', compact('materials'));
    }

    public function show($id)
    {
        $material = $this->courseMaterialRepository->find($id);
        return view('courses.material', compact('material'));
    }

    public function destroy($id)
    {
        $this->courseMaterialRepository->delete($id);
        return response()->json(['message' => 'Material deleted successfully'], 200);
    }

    public function download($id)
    {
        $material = $this->courseMaterialRepository->find($id);
        $url = Storage::disk('s3')->temporaryUrl($material->path, now()->addMinutes(15));

        return Response::redirectTo($url);
    }
}