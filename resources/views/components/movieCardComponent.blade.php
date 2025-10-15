<div class="card">
    <div class="card__img">
        <img src="{{$movie['poster']}}" onerror="this.src='/img/movies/000.png'" alt="poster">
        <div class="card__rating">
            {{$movie['rating']}}
        </div>
    </div>
    <div class="card__header">
        <h2>{{$movie['title']}}</h2>
        <div class="card__genre">
            @foreach($movie['genres'] as $genre)
            <div class="card__genre-item">
                {{$genre}}
            </div>
            @endforeach
        </div>
    </div>
    <div class="card__sessions">
        @foreach($movie['sessions'] as $session)
            <div class="session-item">
                <div class="session-item__header">
                    <div class="session-item__header-top">
                        {{$session['time']}}
                    </div>
                    <div class="session-item__header-bottom">
                        {{$session['format']}}
                        {{$session['price']}}
                    </div>
                </div>
                <div class="session-item__footer">
                    {{$session['room']}}
                </div>
            </div>
            @endforeach
    </div>
</div>