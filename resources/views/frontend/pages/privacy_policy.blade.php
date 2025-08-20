@extends('frontend.layouts.master')

@section('content')
<section>
    <div class="container my-5">
        <div class="row">
            <div class="col-12 col-md-6 col-lg-4">
                 {!! $privacy_policy->content !!}
            </div>
        </div>
    </div>
</section>
@endsection