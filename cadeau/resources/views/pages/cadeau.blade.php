@extends('layouts.default')
@section('contenu')
<h2>Page des cadeaux</h2>
<p>Bienvenue sur la page d'accueil du site</p>
<div class="centered-content">
    <h2>Page des cadeaux</h2>
    
    <table>
        <thead>
            <tr>
                <th>identifiant du cadeau</th>
                <th>c'est quoi</th>
                <th>lien page</th>
                <th>prix</th>
            </tr>
        </thead>
    <tbody>
@foreach($cadeau as $cadeaux)
<tr>
                <td >{{ $cadeaux->id_cadeau }}</td>
                <td >{{ $cadeaux->nom_cadeau }}</td>
                <td >{{ $cadeaux->lien_page }}</td>
                <td >{{$cadeaux->prix }}</td>
@endforeach              
@stop