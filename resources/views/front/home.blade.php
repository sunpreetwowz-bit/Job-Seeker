@extends('front.layouts.app')

@section('content')

<section class="hero-section d-flex align-items-center">
    <div class="container py-5">
        <div class="row">
            <div class="col-12 col-xl-8">
                <h1>Find your dream job today</h1>
                <p class="hero-subtitle">Explore curated opportunities from trusted companies. Search by role, location, or category and take the next step in your career.</p>
                <div class="banner-btn mt-4">
                    <a href="{{ route('jobs') }}" class="btn btn-primary">Browse All Jobs</a>
                </div>
                <div class="hero-stats">
                    <div class="hero-stat">
                        <strong>1,000+</strong>
                        <span>Active listings</span>
                    </div>
                    <div class="hero-stat">
                        <strong>500+</strong>
                        <span>Companies hiring</span>
                    </div>
                    <div class="hero-stat">
                        <strong>50+</strong>
                        <span>Job categories</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section-1 pb-5">
    <div class="container">
        <form action="{{ route('jobs') }}" method="get">
            <div class="card search-card border-0 p-4 p-md-5">
                <div class="row g-3 align-items-end">
                    <div class="col-md-3">
                        <label class="form-label small text-muted mb-1">Keywords</label>
                        <input type="text" class="form-control" name="keyword" id="keyword" placeholder="Job title or skill">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small text-muted mb-1">Location</label>
                        <input type="text" class="form-control" name="location" id="location" placeholder="City or region">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small text-muted mb-1">Category</label>
                        <select name="category" id="category" class="form-select">
                            <option value="">All Categories</option>
                            @if($allCategories->isNotEmpty())
                               @foreach ($allCategories as $category)
                               <option value="{{ $category->id }}">{{ $category->name }}</option>
                               @endforeach
                           @endif
                        </select>
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary w-100">Search Jobs</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</section>

<section class="section-2 bg-2 py-5">
    <div class="container">
        <div class="section-heading">
            <h2>Browse by Category</h2>
            <p>Explore opportunities across industries that match your expertise</p>
        </div>
        <div class="row">
            @if ($categories->isNotEmpty())
                @foreach ($categories as $category)
                    <div class="col-lg-3 col-md-4 col-sm-6">
                        <div class="category-card">
                            <a href="{{ route('jobs').'?category='.$category->id }}">
                                <div class="category-icon"><i class="fa fa-briefcase"></i></div>
                                <h4>{{ $category->name }}</h4>
                                <p class="category-count">View open positions</p>
                            </a>
                        </div>
                    </div>
                @endforeach
            @endif
        </div>
    </div>
</section>

@if ($featuredJobs->isNotEmpty())
<section class="section-3 py-5">
    <div class="container">
        <div class="section-heading">
            <h2>Featured Jobs</h2>
            <p>Hand-picked opportunities from top employers</p>
        </div>
        <div class="row">
            @foreach ($featuredJobs as $featuredJob)
                @include('front.partials.job-card', ['job' => $featuredJob, 'featured' => true])
            @endforeach
        </div>
    </div>
</section>
@endif

<section class="section-3 bg-2 py-5">
    <div class="container">
        <div class="section-heading">
            <h2>Latest Jobs</h2>
            <p>Recently posted positions you might be interested in</p>
        </div>
        <div class="row">
            @if ($latestJobs->isNotEmpty())
                @foreach ($latestJobs as $latestJob)
                    @include('front.partials.job-card', ['job' => $latestJob])
                @endforeach
            @else
                <div class="col-12 text-center text-muted py-4">
                    <p>No jobs available at the moment. Check back soon!</p>
                </div>
            @endif
        </div>
        <div class="text-center mt-4">
            <a href="{{ route('jobs') }}" class="btn btn-outline-primary">View All Jobs</a>
        </div>
    </div>
</section>

@endsection
