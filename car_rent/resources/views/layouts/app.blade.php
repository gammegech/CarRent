
@extends('layouts.clean') {{-- inherite clean.blade.php file and add a chiledContent --}}

    @section('chiledContent') {{-- used to insert --}}
    @include('layouts.partials.header') {{-- this is used for bring the hear of the HTML --}}
      @yield('content') {{--this is place holder --}}
    <footer></footer>
    @endsection
