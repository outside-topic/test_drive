@extends('components.layouts.home-layout')

@section('content')


<section class="course_filter_sec mt-5">
    <div class="container">
        <div class="course-filter-premium">

            <form class="filter-bar" action="/courses/search">
                <div class="input-group">
                    <input type="text" name="q" placeholder="Search programs, categories..." />
                </div>

                <button type="submit" class="search-btn">
                    Search
                </button>
            </form>

            <div class="filter-divider"></div>

            <div class="filter-categories">
                <a href="/courses" class="filter-chip {{ request()->is("courses") && !request()->category ? "active" : "" }}">All</a>
                @foreach ($categories as $category)
                    <a href="/courses?category={{ $category->name }}" class="filter-chip {{ request()->get('category') == $category->name ? 'active' : '' }}">{{ $category->name }}</a>
                @endforeach
            </div>

        </div>
    </div>
</section>


<section class="all-courses-lists">
    <div class="container">
        <div class="row">

            @foreach ($courses as $course)
                <div class="col-md-4 mb-4">
                    <x-frontend.course-card :course="$course" />
                </div>
            @endforeach

        </div>

        {{ $courses->links("vendor.pagination.customized-1") }}
    </div>
</section>

@endsection