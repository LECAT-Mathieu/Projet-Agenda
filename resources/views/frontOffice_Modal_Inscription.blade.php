<div class="modal-content">

    <div class="modal-header">
        <h5 class="modal-title" id="inscriptionModalLabel">S'inscrire</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
    </div>

    <div class="modal-body">
        
        <form action="{{ route('user_Store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="identifiant" class="form-label">Identifiant :</label>
                <input type="text" class="form-control" id="identifiant" name="identifiant" required>
                @error('identifiant')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="password" class="form-label">Mot de passe :</label>
                <input type="password" class="form-control" id="password" name="password" required>
                @error('mot_de_passe')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            </br><button type="submit" class="btn btn-primary">Enregistrer</button>
        </form>

    </div>

</div>