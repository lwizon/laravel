@extends('layout')

@section('content')

<style>
    /* === BACKGROUND === */
    .demon-bg {
        background: radial-gradient(circle at top, #1a1a2e, #000);
        min-height: 80vh;
        padding: 3rem 0;
        animation: fadeIn 1s ease-out;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* === TITRE === */
    .demon-title {
        font-size: 2.4rem;
        font-weight: 900;
        text-align: center;
        margin-bottom: 2rem;
        background: linear-gradient(90deg, #00ffcc, #00c6ff);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        text-shadow: 0 0 25px rgba(0, 255, 204, 0.6);
    }

    /* === CARTE === */
    .demon-card {
        background: rgba(255, 255, 255, 0.07);
        backdrop-filter: blur(14px);
        border-radius: 24px;
        padding: 2.5rem;
        box-shadow:
            0 0 40px rgba(0, 198, 255, 0.3),
            inset 0 0 25px rgba(255, 255, 255, 0.06);
        color: #fff;
        max-width: 720px;
        margin: auto;
    }

    /* === FORM === */
    label {
        font-weight: 600;
        color: #9adfff;
        margin-bottom: 0.4rem;
    }

    .form-control,
    .form-select {
        background: rgba(0, 0, 0, 0.4);
        border: 1px solid rgba(0, 198, 255, 0.4);
        color: #fff;
        border-radius: 12px;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #00c6ff;
        box-shadow: 0 0 15px rgba(0, 198, 255, 0.6);
        background: rgba(0, 0, 0, 0.6);
        color: #fff;
    }

    /* === BOUTONS === */
    .btn-demon-save {
        background: linear-gradient(135deg, #00ffcc, #00c6ff);
        border: none;
        color: #000;
        font-weight: 800;
        padding: 0.7rem 1.8rem;
        border-radius: 999px;
        box-shadow: 0 0 25px rgba(0, 255, 204, 0.8);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .btn-demon-save:hover {
        transform: scale(1.08);
        box-shadow: 0 0 40px rgba(0, 255, 204, 1);
    }

    .btn-demon-cancel {
        background: transparent;
        border: 2px solid rgba(255, 255, 255, 0.4);
        color: #fff;
        border-radius: 999px;
        padding: 0.7rem 1.6rem;
        transition: background 0.2s ease, transform 0.2s ease;
    }

    .btn-demon-cancel:hover {
        background: rgba(255, 255, 255, 0.1);
        transform: scale(1.05);
    }
</style>

<div class="demon-bg">
    <div class="container">

        {{-- TITRE --}}
        <div class="demon-title">
            ✏️ Modifier l’association
        </div>

        {{-- FORMULAIRE --}}
        <div class="demon-card">
            <form method="POST" action="{{ route('associations.update', $association->id) }}">
                @csrf
                @method('PUT')

                {{-- NOM --}}
                <div class="mb-3">
                    <label>Nom</label>
                    <input type="text"
                           name="nom"
                           class="form-control"
                           value="{{ old('nom', $association->nom) }}"
                           required>
                </div>

                {{-- VILLE --}}
                <div class="mb-3">
                    <label>Ville</label>
                    <input type="text"
                           name="ville"
                           class="form-control"
                           value="{{ old('ville', $association->ville) }}"
                           required>
                </div>

                {{-- EMAIL --}}
                <div class="mb-3">
                    <label>Email</label>
                    <input type="email"
                           name="mail"
                           class="form-control"
                           value="{{ old('mail', $association->mail) }}"
                           required>
                </div>

                {{-- TEL --}}
                <div class="mb-3">
                    <label>Téléphone</label>
                    <input type="text"
                           name="tel"
                           class="form-control"
                           value="{{ old('tel', $association->tel) }}"
                           required>
                </div>

                {{-- DOMAINE --}}
                <div class="mb-4">
                    <label>Domaine</label>
                    <select name="domaine_id" class="form-select" required>
                        <option value="">-- Choisir un domaine --</option>
                        @foreach ($domaines as $domaine)
                            <option value="{{ $domaine->id }}"
                                {{ old('domaine_id', $association->domaine_id) == $domaine->id ? 'selected' : '' }}>
                                {{ $domaine->nom }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- ACTIONS --}}
                <div class="d-flex justify-content-between align-items-center mt-4">
                    <a href="{{ route('associations.index') }}" class="btn btn-demon-cancel">
                        ↩️ Annuler
                    </a>

                    <button type="submit" class="btn btn-demon-save">
                        💾 Sauvegarder
                    </button>
                </div>
            </form>
        </div>

    </div>
</div>

@endsection
