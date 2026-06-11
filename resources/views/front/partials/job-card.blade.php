<div class="col-md-6 col-lg-4 mb-4">
    <div class="card job-card border-0 h-100">
        <div class="card-body">
            @if(!empty($featured))
                <span class="job-badge">Featured</span>
            @endif
            <h3 class="job-title">{{ $job->title }}</h3>
            <p class="job-excerpt">{{ Str::words(strip_tags($job->description), 12) }}</p>
            <div class="job-meta p-3">
                <p class="mb-0">
                    <i class="fa fa-map-marker"></i>
                    <span class="ps-1">{{ $job->location }}</span>
                </p>
                <p class="mb-0">
                    <i class="fa fa-clock-o"></i>
                    <span class="ps-1">{{ $job->jobType->name }}</span>
                </p>
                @if (!is_null($job->salary))
                    <p class="mb-0">
                        <i class="fa fa-usd"></i>
                        <span class="ps-1">{{ $job->salary }}</span>
                    </p>
                @endif
            </div>
            <div class="d-grid mt-3">
                <a href="{{ route('jobDetail', $job->id) }}" class="btn btn-primary">View Details</a>
            </div>
        </div>
    </div>
</div>
