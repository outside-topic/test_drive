@extends('components.layouts.home-layout')

@section('content')

<section class="my-5 py-5 mb-0 pb-0">
    <div class="container">
        <h3>Search Result For: <i>{{ $query }}</i></h3>
    </div>
</section>

<section class="all-courses-lists">
    <div class="container">
        <div class="row">

            @forelse ($courses as $course)
                <div class="col-md-4 mb-4">
                    <x-frontend.course-card :course="$course" />
                </div>
            @empty
                <h3 class="text-center">No courses Found</h3>
            @endforelse

            

        </div>

        {{ $courses->links("vendor.pagination.customized-1") }}
    </div>
</section>

@endsection