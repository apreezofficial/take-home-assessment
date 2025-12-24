@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Course Materials</h1>

    <div class="mb-3">
        <a href="{{ route('courses.materials.upload', $course->id) }}" class="btn btn-primary">Upload New Material</a>
    </div>

    @if($materials->isEmpty())
        <div class="alert alert-warning">No materials found for this course.</div>
    @else
        <table class="table">
            <thead>
                <tr>
                    <th>File Name</th>
                    <th>Type</th>
                    <th>Uploaded On</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($materials as $material)
                    <tr>
                        <td>{{ $material->filename }}</td>
                        <td>{{ $material->type }}</td>
                        <td>{{ $material->created_at->format('d-m-Y H:i') }}</td>
                        <td>
                            <a href="{{ route('materials.download', $material->id) }}" class="btn btn-success">Download</a>
                            <form action="{{ route('materials.destroy', $material->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this material?');">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection