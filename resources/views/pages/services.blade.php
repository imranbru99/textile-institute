@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Textilewell offers Textile Aptitude Diagnostic, Pattern Math Coaching, Fiber Science Block, Broadway Weaving Lab, Textile Learner Cohort, and Studio Director Progress Review across St. Louis, Central West End, Clayton, Soulard & Metro STL.</p>
        <div class="grid-3">
            @foreach([
                ['textile-aptitude-diagnostic','Textile Aptitude Diagnostic','https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?auto=format&fit=crop&w=1600&q=80'],
                ['pattern-math-coaching','Pattern Math Coaching','https://images.unsplash.com/photo-1556761175-5973dc3718d1?auto=format&fit=crop&w=1600&q=80'],
                ['fiber-science-block','Fiber Science Block','https://images.unsplash.com/photo-1516321318823-688fb6bea4d6?auto=format&fit=crop&w=1600&q=80'],
                ['broadway-weaving-lab','Broadway Weaving Lab','https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1600&q=80'],
                ['textile-learner-cohort','Textile Learner Cohort','https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=1600&q=80'],
                ['studio-director-progress-review','Studio Director Progress Review','https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad"><h3>{{ $title }}</h3></div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
