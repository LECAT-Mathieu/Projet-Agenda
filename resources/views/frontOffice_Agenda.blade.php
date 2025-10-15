@extends('frontOffice_Template')


@section('content')

        <!-- Bouton pour ouvrir le modal pour créer une tâche -->
        <button type="button" class="btn btn-primary me-2" data-bs-toggle="modal" data-bs-target="#creationTacheModal">
            Créer une tâche
        </button>

        <!--  Barre de recherche -->
        <nav class="navbar navbar-light bg-light">
            <form action="{{ route('agenda_recherche') }}" method="POST" class="form-inline">
                @csrf
                <input class="form-control mr-sm-2" type="text" placeholder="Rechercher une tâche" aria-label="Search" name="recherche">
                <button class="btn btn-outline-success my-2 my-sm-0" type="submit">Recherche</button>
            </form>
        </nav>

        <!-- Barre de progression -->
        <p> Pourcentage de tache terminée :</p>
        <div class="progress">
            <div class="progress-bar" role="progressbar" style="width: {{$pourcentage}}%;" aria-valuenow="12" aria-valuemin="0" aria-valuemax="100">{{$pourcentage}}</div>
        </div>

        <!-- Modal de création de tâche -->
        <div class="modal fade" id="creationTacheModal" tabindex="-1">
            <div class="modal-dialog modal-xl">
                @include('frontOffice_Modal_Tache')
            </div>
        </div>

    @if($agendaCour->isEmpty())
        <p>Aucun tâche en cours pour cet utilisateur.</p>
    @else()    
        <h1> Mes Tâche En Cours </h1>
        <div class="table-responsive">
            <table class="table align-middle table-dark table-striped-columns">
                <thead>
                    <tr>
                        <th scope="col">Titre</th>
                            <th scope="col">Description</th>
                            <th scope="col">Echéance</th>
                            <th scope="col">Priorité <a class="btn btn-primary me-2" href="{{ route ('agenda_priorite') }}">Trier par priorité</a></th>
                            <th scope="col">Terminé <a class="btn btn-primary me-2" href="{{ route ('agenda_echeance') }}">Trier par échéance</a></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($agendaCour as $tache)
                        <tr>
                            <th scope="row">{{$tache->titre}}</th>
                            <th scope="row">{{$tache->description}}</th>
                            <th scope="row">{{$tache->echeance}}</th>
                            @if($tache->priorite === "elevee")
                            <th class="table-danger" scope="row">{{$tache->priorite}}</th>
                            @elseif($tache->priorite === "moyenne")
                            <th class="table-warning" scope="row">{{$tache->priorite}}</th>
                            @else()
                            <th class="table-success" scope="row">{{$tache->priorite}}</th>
                            @endif
                            <th scope="row"><a class="btn btn-primary me-2" href="{{ route ('agenda_termine', $tache->id_agenda) }}">Terminé</a></th>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
    @endif
    @if($agendaTermine->isEmpty())
        <p>Aucun tâche terminée pour cet utilisateur.</p>
    @else
        <h1> Mes Tâche Terminée </h1>
            <div class="table-responsive">
                    <table class="table align-middle table-dark table-striped-columns">
                        <thead>
                            <tr>
                                <th scope="col">Titre</th>
                                <th scope="col">Description</th>
                                <th scope="col">Echéance</th>
                                <th scope="col">Priorité</th>
                                <th scope="col">Terminé</th>
                                <th scope="col">Supprimé</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($agendaTermine as $tache)
                                    <tr>
                                        <th scope="row">{{$tache->titre}}</th>
                                        <th scope="row">{{$tache->description}}</th>
                                        <th scope="row">{{$tache->echeance}}</th>
                                        @if($tache->priorite === "elevee")
                                            <th class="table-danger" scope="row">{{$tache->priorite}}</th>
                                        @elseif($tache->priorite === "moyenne")
                                            <th class="table-warning" scope="row">{{$tache->priorite}}</th>
                                        @else()
                                            <th class="table-success" scope="row">{{$tache->priorite}}</th>
                                        @endif
                                        <th scope="row"><a class="btn btn-primary me-2" href="{{ route ('agenda_pas_termine', $tache->id_agenda) }}">Annulé</a></th>
                                        <th scope="row">
                                            <form action="{{ route('agenda_delete', $tache->id_agenda) }}" method="POST" style="display:inline-block;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger me-2" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette tâche ?')">Supprimer</button>
                                            </form>
                                        </th>
                                    </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
    @endif

@endsection