@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Assignment Submissions</h1>

    @if($submissions->isEmpty())
        <div class="alert alert-info">
            No submissions have been made for this assignment yet.
        </div>
    @else
        <table class="table">
            <thead>
                <tr>
                    <th>Student Name</th>
                    <th>Submission Date</th>
                    <th>File</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($submissions as $submission)
                    <tr>
                        <td>{{ $submission->student->name }}</td>
                        <td>{{ $submission->created_at->format('Y-m-d H:i') }}</td>
                        <td>
                            <a href="{{ route('submissions.download', $submission->id) }}" class="btn btn-link">
                                Download
                            </a>
                        </td>
                        <td>
                            <form action="{{ route('submissions.grade', $submission->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-primary">Grade</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection