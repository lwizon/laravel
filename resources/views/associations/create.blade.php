@extends('layout')

@section('content')

<style>
    /* === BACKGROUND DÉMONIAQUE === */
    .demon-bg {
        background: radial-gradient(circle at top, #1a1a2e, #000);
        min-height: 80vh;
        padding: 4rem 0;
        animation: fadeIn 1s ease-out;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* === CARTE GLOW === */
    .demon-card {
        background: rgba(255, 255, 255, 0.06);
        backdrop-filter: blur(12px);
        border-radius: 20px;
        padding: 2.5rem;
        box-shadow:
            0 0 30px rgba(0, 140, 255, 0.2),
            inset 0 0 20px rgba(255, 255, 255, 0.05);
        color: #fff;
        animation: float 4s ease-in-out infinite;
    }

    @keyframes float {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-6px); }
    }

    /* === TITRE === */
    .demon-title {
        font-size: 2.5rem;
        font-weight: 800;
        text-align: center;
        margin-bottom: 2rem;
        background: linear-gradient(90deg, #00c6ff, #0072ff);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        text-shadow: 0 0 20px rgba(0, 140, 255, 0.6);
    }

    /* === INPUTS === */
    .form-control,
    .form-select {
        background: rgba(0, 0, 0, 0.5);
        border: 1px solid rgba(255, 255, 255, 0.15);
        color: #fff;
        border-radius: 12px;
        padding: 0.7rem 1rem;
        transition: all 0.3s ease;
    }

    .form-control:focus,
    .form-select:focus {
        background: rgba(0, 0, 0, 0.7);
        border-color: #00c6ff;
        box-shadow: 0 0 15px rgba(0, 198, 255, 0.6);
        color: #fff;
    }

    label {
        font-weight: 600;
        margin-bottom: 0.3rem;
        color: #d0e7ff;
    }

    /* === BOUTONS === */
    .btn-demon {
        background: linear-gradient(135deg, #0072ff, #00c6ff);
        border: none;
        color: #fff;
        font-weight: 700;
        padding: 0.7rem 1.6rem;
        border-radius: 999px;
        box-shadow: 0 0 25px rgba(0, 198, 255, 0.7);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .btn-demon:hover {
        transform: scale(1.07);
        box-shadow: 0 0 40px rgba(0, 198, 255, 1);
    }

    .btn-back {
        border-radius: 999px;
        padding: 0.7rem 1.4rem;
    }

    /* === ERREURS === */
    .alert-danger {
        background: rgba(255, 0, 0, 0.15);
        border: 1px solid rgba(255, 0, 0, 0.4);
        color: #ffb3b3;
        border-radius: 12px;
    }
</style>

<div class="demon-bg">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6">

                <div class="demon-card">

                    <div class="demon-title">
                        ➕ Création d’une Association
                    </div>

                    {{-- ERREURS --}}
                    @if ($errors->any())
                        <div class="alert alert-danger mb-4">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('associations.store') }}" method="POST">
                        @csrf

                        {{-- DOMAINE --}}
                        <div class="mb-3">
                            <label>Domaine</label>
                            <select name="domaine_id" class="form-select" required>
                                <option value="">— Choisir un domaine —</option>
                                @foreach ($domaines as $domaine)
                                    <option value="{{ $domaine->id }}"
                                        {{ old('domaine_id') == $domaine->id ? 'selected' : '' }}>
                                        {{ $domaine->nom }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- NOM --}}
                        <div class="mb-3">
                            <label>Nom</label>
                            <input type="text" name="nom" class="form-control"
                                   value="{{ old('nom') }}" required>
                        </div>

                        {{-- VILLE --}}
                        <div class="mb-3">
                            <label>Ville</label>
                            <input type="text" name="ville" class="form-control"
                                   value="{{ old('ville') }}" required>
                        </div>

                        {{-- EMAIL --}}
                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" name="mail" class="form-control"
                                   value="{{ old('mail') }}" required>
                        </div>

                        {{-- TEL --}}
                        <div class="mb-4">
                            <label>Téléphone</label>
                            <input type="text" name="tel" class="form-control"
                                   value="{{ old('tel') }}" required>
                        </div>

                        {{-- ACTIONS --}}
                        <div class="d-flex justify-content-between align-items-center mt-4">
                            <button type="submit" class="btn btn-demon">
                                🚀 Créer
                            </button>

                            <a href="{{ route('associations.index') }}" class="btn btn-secondary btn-back">
                                ↩ Retour
                            </a>
                        </div>

                    </form>

                </div>

            </div>
        </div>
    </div>
</div>

@endsection
