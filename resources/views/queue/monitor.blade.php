@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Queue Monitoring Dashboard</h1>

    <div class="card">
        <div class="card-header">
            Queue Statistics
        </div>
        <div class="card-body">
            <h5 class="card-title">Pending Jobs</h5>
            <ul class="list-group mb-3">
                @foreach($pendingJobs as $queue => $count)
                    <li class="list-group-item">
                        {{ $queue }}: {{ $count }} jobs pending
                    </li>
                @endforeach
            </ul>

            <h5 class="card-title">Failed Jobs</h5>
            <p>{{ $failedJobsCount }} jobs have failed.</p>

            <h5 class="card-title">Last Completed Batch Operations</h5>
            <ul class="list-group mb-3">
                @foreach($lastCompletedBatches as $batch)
                    <li class="list-group-item">
                        Batch ID: {{ $batch->id }} - Processed in {{ $batch->processing_time }} seconds
                    </li>
                @endforeach
            </ul>

            <h5 class="card-title">Average Processing Time</h5>
            <p>{{ $averageProcessingTime }} seconds</p>
        </div>
    </div>
</div>
@endsection