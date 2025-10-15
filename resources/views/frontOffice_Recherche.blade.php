@extends('frontOffice_Template')


@section('content')

    <div class="card col-sm-6 center">

        <div class="card-header">
            Le resultat de votre recherche
        </div>
        @if($resultat)
                <div class="card-body">Titre : {{$resultat->titre}}</h5>
                    <p class="card-text">Description : {{$resultat->description}}</p>
                    <p class="card-text">Echéance : {{$resultat->echeance}}</p>
                    <p class="card-text">Priorité : {{$resultat->priorite}}</p>
                    <a class="btn btn-primary me-2" href="{{ route ('agenda_termine', $resultat->id_agenda) }}">Terminé ma tâche</a>
                </div>
                <div class="card-footer">
                    <a href="{{route ('agenda')}}" class="btn btn-primary">Retourné à votre agenda</a>
                </div>
        @else
            <div class="card-body">
                Aucun Resultat trouvé
            </div>
        @endif

    </div>

@endsection