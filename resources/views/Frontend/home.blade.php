@extends('frontend.layouts.app')

@section('content')
<section class="hero">
    <div class="container">
        <h1>{{ setting('hero_title', 'Utpol Sikder') }}</h1>
        <h2>{{ setting('hero_subtitle', 'Digital Marketing Expert, AI Specialist, Cybersecurity Enthusiast') }}</h2>
        <a href="#contact" class="btn btn-primary animate_animated animate_fadeInUp">Contact Me</a>
    </div>
</section>
<!-- Add animated sections, scroll effects, etc. -->
 @extends('frontend.layouts.app')

@endsection

@section('content')
<section class="hero">
    <div class="container">
        <h1>{{ config('portfolio.name') }}</h1>
        <h2>{{ config('portfolio.profession') }}</h2>
        <p>Founder & CEO of {{ config('portfolio.company') }}</p>
        <a href="#contact" class="btn btn-primary">Contact Me</a>
    </div>
</section>
<!-- Animated sections, scroll effects, etc. -->

@endsection

@extends('frontend.layouts.app')

@section('content')
<section class="hero animate__animated animate__fadeIn">
    <div class="container">
        <h1>{{ config('portfolio.name') }}</h1>
        <h2>{{ config('portfolio.profession') }}</h2>
        <p>Founder & CEO of {{ config('portfolio.company') }}</p>
        <a href="#contact" class="btn btn-primary">Contact Me</a>
    </div>
    @include('frontend.partials.theme-switcher')
</section>

<section class="services animate__animated animate__fadeInUp">
    <h3>{{ __('portfolio.services') }}</h3>
    <div class="row">
        @foreach(\App\Models\Service::all() as $service)
            <div class="col-md-4">
                <div class="service-box">
                    <i class="{{ $service->icon }}"></i>
                    <h4>{{ ml($service->title) }}</h4>
                    <p>{{ ml($service->description) }}</p>
                </div>
            </div>
        @endforeach
    </div>
</section>
@endsection