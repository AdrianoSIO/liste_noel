<?php

use App\Livewire\Actions\Logout;
use function Livewire\Volt\action;

$logout = action(function (Logout $logoutAction) {
    $logoutAction();
    $this->redirect('/', navigate: true);
});
?>
@php
    $roleId = Auth::check() ? Auth::user()->getRoleId() : null;
    print_r($roleId);
@endphp

<nav class="navbar">
    <div class="navbar-brand">
        <a href="{{ route('home') }}">Noel</a>
        <div class="burger" id="burger">
            <span></span>
            <span></span>
            <span></span>
        </div>
    </div>

    <ul class="nav-links" id="nav-links">
        {{-- Lien visible par tout le monde --}}
        <li><a href="{{ route('home') }}">Accueil</a></li>

        <li><a href="{{ route('cadeau') }}">Cadeaux</a></li>
        
    </ul>
</nav>

{{-- Burger menu script --}}
<script>
    const burger = document.getElementById('burger');
    const navLinks = document.getElementById('nav-links');

    burger.addEventListener('click', () => {
        navLinks.classList.toggle('active');
    });
</script>
