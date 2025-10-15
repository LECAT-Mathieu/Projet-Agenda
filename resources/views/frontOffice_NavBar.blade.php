
@if(auth()->user())    
<!-- Afficher le bouton "Se déconnecter" si l'utilisateur est connecté -->
<a href="{{ route('user_deconnexion') }}" class="btn btn-outline-secondary"
onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
Se déconnecter
</a>
<!-- Formulaire pour la déconnexion -->
<form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
    @csrf
</form>
@else
    <!-- Bouton pour ouvrir le modal pour s'inscrire -->
    <button type="button" class="btn btn-primary me-2" data-bs-toggle="modal" data-bs-target="#inscriptionModal">
        S'inscrire
    </button>
@endif
<!-- Modal des inscriptions -->
<div class="modal fade" id="inscriptionModal" tabindex="-1">
    <div class="modal-dialog">
        @include('frontOffice_Modal_Inscription')
    </div>
</div>