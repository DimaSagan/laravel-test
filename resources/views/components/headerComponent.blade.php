<div class="header__container">
    <div class="header__poster">
        <img src="{{$header['poster']}}" alt="poster">
    </div>

    <div class="header__menu-button" id="menu-button">
                <div id="menuOpen"><span></span></div>
            </div>

    <div class="header__wrapper">
        <div class="header__logo">
            <img src="{{ $header['logo'] }}" alt="logo">
        </div>
    
        <div class="header__location location">
            <div class="location__wrapper">
                <div class="location__item">
                    <p>{{$header['contacts']['city']}}</p>
                    <p>{{$header['contacts']['street']}}</p>
                </div>
                <div class="location__item">
                    <a href="tel:{{$header['contacts']['phone']}}">{{$header['contacts']['phone']}}</a>
                    <p>{{$header['contacts']['ticket']}}</p>
                </div>
            </div>
        </div>
    
        <div class="header__action action">
            <div class="action__social">
                @foreach($header['socials'] as $social)
                <a href="{{$social['link']}}" class="social-icon">
                    <img src="{{$social['icon']}}" alt="icon">
                </a>
                @endforeach
            </div>
            <button class="button">{{$header['button']}}</button>
            <!-- <div class="header__menu-button" id="menu-button">
                <div id="menuOpen"><span></span></div>
            </div> -->
        </div>
    </div>
    <div class="header__nav nav-header">
        <nav>
            @foreach($header['nav'] as $item)
            <a href="{{$item['link']}}"  @class(['nav-item','active' => request()->is(trim($item['link'], '/')) || request()->is(trim($item['link'], '/').'/*')])>
                {{$item['title']}}
            </a>
            @endforeach
        </nav>
        <div class="nav-header__action">
            @foreach($header['nav-action'] as $item)
            <button class="button">{{$item['content']}}</button>
            @endforeach
        </div>
    </div>
</div>