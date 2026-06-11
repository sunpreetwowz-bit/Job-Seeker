@extends('front.layouts.app')

@section('content')

<section class="section-3 py-5 bg-2">
    <div class="container">
        <div class="row align-items-center mb-2">
            <div class="col-md-8">
                <h2 class="mb-1" style="font-family: Inter-Bold, sans-serif; letter-spacing: -0.02em;">Find Jobs</h2>
                <p class="text-muted mb-0">Filter and discover roles that fit your goals</p>
            </div>
            <div class="col-md-4 mt-3 mt-md-0">
                <div class="d-flex justify-content-md-end">
                    <select name="sort" id="sort" class="form-select" style="max-width: 180px;">
                        <option value="1" {{ (Request::get('sort') == '1') ? 'selected' : '' }}>Latest</option>
                        <option value="0" {{ (Request::get('sort') == '0') ? 'selected' : '' }}>Oldest</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="row pt-5">
            <div class="col-md-4 col-lg-3 sidebar mb-4">
                <form action="" method="post" name="searchForm" id="searchForm">
                    <div class="card border-0 shadow p-4">
                        <div class="mb-4">
                            <h2>Keywords</h2>
                            <input type="text" value="{{ Request::get('keyword') }}" name="keyword" id="keyword" placeholder="Keywords" class="form-control">
                        </div>

                        <div class="mb-4">
                            <h2>Location</h2>
                            <input type="text" value="{{ Request::get('location') }}" name="location" id="location" placeholder="Location" class="form-control">
                        </div>

                        <div class="mb-4">
                            <h2>Category</h2>
                            <select name="category" id="category" class="form-control">
                                <option value="">Select a Category</option>
                                @if ($categories->isNotEmpty())
                                    @foreach ($categories as $category)
                                        <option {{ (Request::get('category') == $category->id) ? 'selected' : ''  }} value="{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach
                                @endif
                            </select>
                        </div>

                        <div class="mb-4">
                            <h2>Job Type</h2>
                            @if ($jobTypes->isNotEmpty())
                                @foreach ($jobTypes as $jobType)
                                    <div class="form-check mb-2">
                                        <input {{ (in_array($jobType->id,$jobTypeArray) ? 'checked' : '') }} class="form-check-input " name="job_type" id="job-type-{{ $jobType->id }}" type="checkbox" value="{{ $jobType->id }}" >
                                        <label class="form-check-label " for="job-type-{{ $jobType->id }}">{{ $jobType->name }}</label>
                                    </div>
                                @endforeach
                            @endif
                        </div>

                        <div class="mb-4">
                            <h2>Experience</h2>
                            <select name="experience" id="experience" class="form-control">
                                <option value="">Select Experience</option>
                                <option value="1" {{ (Request::get('experience') == 1) ? 'selected' : '' }}>1 Year</option>
                                <option value="2" {{ (Request::get('experience') == 2) ? 'selected' : '' }}>2 Years</option>
                                <option value="3" {{ (Request::get('experience') == 3) ? 'selected' : '' }}>3 Years</option>
                                <option value="4" {{ (Request::get('experience') == 4) ? 'selected' : '' }}>4 Years</option>
                                <option value="5" {{ (Request::get('experience') == 5) ? 'selected' : '' }}>5 Years</option>
                                <option value="6" {{ (Request::get('experience') == 6) ? 'selected' : '' }}>6 Years</option>
                                <option value="7" {{ (Request::get('experience') == 7) ? 'selected' : '' }}>7 Years</option>
                                <option value="8" {{ (Request::get('experience') == 8) ? 'selected' : '' }}>8 Years</option>
                                <option value="9" {{ (Request::get('experience') == 9) ? 'selected' : '' }}>9 Years</option>
                                <option value="10" {{ (Request::get('experience') == 10) ? 'selected' : '' }}>10 Years</option>
                                <option value="10_plus" {{ (Request::get('experience') == '10_plus') ? 'selected' : '' }}>10+ Years</option>
                            </select>
                        </div>

                        <button class="btn btn-primary" type="submit">Search</button>
                        <a href="{{ route('jobs') }}" class="btn btn-secondary mt-3">Reset</a>
                    </div>
            </form>
            </div>

            <div class="col-md-8 col-lg-9 ">
                <div class="job_listing_area">
                    <div class="job_lists">
                    <div class="row">

                        @if ($jobs->isNotEmpty())
                        @foreach ($jobs as $job)
                            @include('front.partials.job-card', ['job' => $job])
                        @endforeach
                            <div class="col-md-12">
                                {{ $jobs->withQueryString()->links() }}
                            </div>
                        @else
                        <div class="col-md-12 text-center py-5">
                            <i class="fa fa-search fa-3x text-muted mb-3 d-block"></i>
                            <h4 class="text-muted">No jobs found</h4>
                            <p class="text-muted">Try adjusting your filters or <a href="{{ route('jobs') }}">reset your search</a>.</p>
                        </div>
                        @endif

                    </div>
                    </div>
                </div>
            </div>



        </div>
    </div>
</section>

@endsection

@section('customJs')
    <script type="text/javascript">
        $("#searchForm").submit(function (e) {
            e.preventDefault();

            var url = '{{ route("jobs") }}?';

            var keywords = $("#keyword").val();
            var location = $("#location").val();
            var category = $("#category").val();
            var experience = $("#experience").val();
            var sort = $("#sort").val();

            // first we will get checkbox value in array format
            var checkedJobTypes = $("input:checkbox[name='job_type']:checked").map(function(){
                return $(this).val();
            }).get();

            // if keyword has a value
            if(keywords != ""){
                url += '&keyword='+keywords;
            }

            // if location field has a value
            if(location != ""){
                url += '&location='+location;
            }

            // if category field has a value
            if(category != ""){
                url += '&category='+category;
            }

            // if experience field has a value
            if(experience != ""){
                url += '&experience='+experience;
            }

            // if user has checked job types
            if(checkedJobTypes.length > 0){
                url += '&jobType='+checkedJobTypes;
            }

            // sort jobs
            url += '&sort='+sort;

            window.location.href=url;

        });

        $("#sort").change(function (e) {
            $("#searchForm").submit();

        });
    </script>
@endsection
