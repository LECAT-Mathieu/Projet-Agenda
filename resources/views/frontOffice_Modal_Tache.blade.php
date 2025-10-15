<div class="modal-content">

    <div class="modal-header">
        <h5 class="modal-title" id="creationTacheModal">Créer une tâche</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
    </div>

    <div class="modal-body">
        
        <form action="{{ route('agenda_create') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="titre" class="form-label">Titre :</label>
                <input type="text" class="form-control" id="titre" name="titre" required>
                @error('titre')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="description" class="form-label">Description :</label>
                <input type="text" class="form-control" id="description" name="description" required>
                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="echeance" class="form-label">Echéance :</label>
                <input type="date" class="form-control" id="echeance" name="echeance" required>
                @error('échéance')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <fieldset>
                    <legend>Selectionné une Priorité:</legend>
                        <div>
                            <input type="radio" id="basse" name="priorite" value="basse"/>
                            <label for="basse">Basse</label>
                        </div>
                        <div>
                            <input type="radio" id="moyenne" name="priorite" value="moyenne"/>
                            <label for="moyenne">Moyenne</label>
                        </div>
                        <div>
                            <input type="radio" id="elevee" name="priorite" value="elevee"/>
                            <label for="elevee">Elevée</label>
                        </div>
                </fieldset>
                @error('échéance')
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