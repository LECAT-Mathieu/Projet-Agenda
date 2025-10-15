@extends('frontOffice_Template')



@section('content')

    @if(auth()->user()) 

        <a class="btn btn-warning btn-xl" href="{{ route('agenda') }}">Accèder à mon agenda </a>


    @else    
        <!-- Formulaire de connexion -->
        <form action="{{ route('user_connexion') }}" method="POST">

            @csrf

            <div class="form-group">
                <label for="identifiant" class="form-label">Identifiant :</label>
                <input type="text" class="form-control" id="identifiant" name="identifiant" required>
                @error('identifiant')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="mot_de_passe" class="form-label">Mot de passe :</label>
                <input type="password" class="form-control" id="password" name="password" required>
                @error('mot_de_passe')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">Connexion</button>
        </form>

    @endif


@endsection