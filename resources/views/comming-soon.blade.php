@extends('layouts.app')
@section('content')
    <section class="error-section centred" style="background-image: url({{asset('public/frontend/images/shape/shape-51.png')}}); background-size: cover; background-repeat: no-repeat;">
    	<div class="content-box">
    		<div class="inner-box">
    			<img class="mb-5" src="{{asset('public/frontend/images/work-progress_6581218.png')}}" />
    			<h2>Coming Soon</h2>
    			<a href="{{ route('/') }}" class="theme-btn btn-three"><span>Back to Home</span></a>
    		</div>
    	</div>
    </section>
@endsection