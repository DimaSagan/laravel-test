<div class="footer__container">

    <div class="footer__wrapper">
        <div class="footer__header header-footer">
            <div class="header-footer__logo">
                <img src="{{ $header['logo'] }}" alt="logo">
            </div>
            <div class="header-footer__contacts">
                <div class="header-footer__contacts-wrapper">
                    <div>
                        <a href="#">admin@example.com</a>
                        <a href="#">ticket@example.com</a>
                        <p>ул. Тестовая 1</p>
                    </div>
        
                    <div>
                        <a href="tel:{{$header['contacts']['phone']}}">{{$header['contacts']['phone']}}</a>
                        <p>Касса</p>
                    </div>
        
                    <div>
                        <p>08:00 - 22:00 с пн.-пт.</p>
                        <p>График работы</p>
                    </div>
                </div>
            </div>
        </div>
    
         <div class="footer__menu menu-footer">

                <div class="menu-footer__items">
                    <h3>{{$footer['menu']['title']}}</h3>
                    <div>
                        @foreach($footer['menu']['items'] as $item)
                        <a href="">{{$item}}</a>
                        @endforeach
                    </div>
                </div>

                <div class="menu-footer__info">
                    <h3>{{$footer['info']['title']}}</h3>
                    <div>
                        <img src="/img/icon/MasterCard.svg" alt="Master Card">
                        <img src="/img/icon/Visa.svg" alt="Visa">
                    </div>
                    <p>{{$footer['info']['description']}}</p>
                </div>
            </div>
    
            
    </div>

    <div class="footer__copyright copyright-footer">
                <div class="copyright-footer__socials">
                    @foreach($header['socials'] as $social)
                    <a href="{{$social['link']}}" class="social-icon">
                        <img src="{{$social['icon']}}" alt="icon">
                    </a>
                    @endforeach
                </div>
                <div class="copyright-footer__info">
                    <p>{{$footer['copyright']}}</p>
                </div>
            </div>

</div>