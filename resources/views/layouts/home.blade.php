@extends('static.main')

@section('title')
    Главная
@endsection


@section('contant')
@include('include.header')
    <div class="slider-conteiner">
        <div class="slide-content">
            <div class="slide on">
                <img src="{{ asset('img/1.webp') }}" alt="">
            </div>
            <div class="slide">
                <img src="{{ asset('img/2.webp') }}" alt="">
            </div>
            <div class="slide">
                <img src="{{ asset('img/3.webp') }}" alt="">
            </div>
        </div>
        <div class="slide-btn">
            <button class="left">‹</button>
            <button class="right">›</button>
        </div>
    </div>

    <script src="js/jquery-4.0.0.js"></script>
    <script src="js/jquery.mask.min.js"></script>
    <script>
        let sliders = $('.slide');
        $('.right').click(function () {
            let curs = $('.slide.on');
            let next = curs.next('.slide')
            if (next.length == 0) next = sliders.first();
            curs.removeClass('on')
            next.addClass('on')
        })
        $('.left').click(function () {
            let curs = $('.slide.on');
            let prev = curs.prev('.slide')
            if (prev.length == 0) prev = sliders.last();
            curs.removeClass('on')
            prev.addClass('on')
        })

        setInterval(()=>{$('.right').click()},5000)
    </script>
@endsection
