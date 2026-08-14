@extends('layouts.app')

@section('content')
    <x-navbar />

    <main>
        <x-hero />
        <x-servicios />
        <x-pasos-mejoravit :pasos="config('tramites.mejoravit')" :show-costs="config('tramites.show_costs')" />
        <x-pasos-afore :pasos="config('tramites.afore')" :show-costs="config('tramites.show_costs')" />
        <x-proceso />
        <x-cifras />
        <x-nosotros />
        <x-faq />
        <x-contacto :errors="$errors" :old="old()" :enviado="session('enviado', false)" />
    </main>

    <x-footer />
@endsection
