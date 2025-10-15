@extends('layout')

@section('content')
    <div class="hero">
        <div class="hero__container">
            <div class="hero__calendar">
                @foreach($calendar as $index => $day)
                    <a @class(['button','button--calendar','active'=> $loop->index < 1]) >{{$day['day']}}</a>
                 @endforeach
            </div>
            <section class="hero__movies movies">
                @foreach($movies as $movie)
                @include('components.movieCardComponent', ['movie' =>$movie])
                @endforeach
            </section>
        </div>
    </div>
@endsection