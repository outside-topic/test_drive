@extends('components.layouts.home-layout')

@section('content')

{{-- {{ dd($request) }} --}}


<div class="text-center p-5">
    <h3>Your Brochure is Ready 🎉</h3>
    <p>Click below to download</p>

    <a href="{{ url('/request-common-brochure/download/'.$request->download_token) }}" 
       class="btn btn-primary">
        Download Now
    </a>
</div>

@endsection