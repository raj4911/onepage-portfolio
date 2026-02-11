@extends('layouts.app')

@section('content')

  <section id="hero" class="hero section dark-background">
    @foreach($heroes as $hero)
    <img src="{{Storage::url($hero->image)}}" alt="" data-aos="fade-in" class="bg-transparent">

    <div class="container" data-aos="zoom-out" data-aos-delay="100">
      <h2 class="">{{ $hero->title}}</h2>
      <p class="">I'm <span class="typed " data-typed-items="{{$hero->typed1}},{{$hero->typed2}}"></span><span class="typed-cursor typed-cursor--blink"></span></p>
      <div class="social-links text-dark">
        <a href="#"><i class="bi bi-twitter-x"></i></a>
        <a href="#"><i class="bi bi-facebook"></i></a>
        <a href="#"><i class="bi bi-instagram"></i></a>
        <a href="#"><i class="bi bi-linkedin"></i></a>
      </div>
    </div>
    @endforeach

  </section><!-- /Hero Section -->

@endsection

