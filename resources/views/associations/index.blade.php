@extends('layout')

@section('content')

<style>
/* ===== OVERKILL STYLE ===== */

body {
    background: radial-gradient(circle at top, #0b1020, #000);
    color: #eaeaea;
}

.page-title {
    font-size: 3rem;
    font-weight: 800;
    color: #00c6ff;
    text-shadow: 0 0 25px rgba(0,198,255,.6);
}

.glass {
    background: rgba(255,255,255,0.05);
    backdrop-filter: blur(20px);
    border-radius: 20px;
    box-shadow: 0 0 50px rgba(0,0,0,.6);
    padding: 30px;
}

.table-dark-custom {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0 15px;
}

.table-dark-custom thead th {
    color: #9aa7ff;
    font-size: .85rem;
    text-transform: uppercase;
    letter-spacing: 2px;
}

.table-dark-custom tbody tr {
    background: linear-gradient(135deg, #111827, #020617);
    border-radius: 15px;
    transition: all .3s ease;
}

.table-dark-custom tbody tr:hover {
    transform: scale(1.015);
    box-shadow: 0 0 25px rgba(0,198,255,.3);
}

.table-dark-custom td {
    padding: 18px;
    vertical-align: middle;
}

.badge-domain {
    padding: 8px 16px;
    border-radius: 999px;
    font-weight: 600;
    color: #000;
}

/* Domain colors */
.badge-education { background: #38bdf8; }
.badge-sport { background: #4ade80; }
.badge-culture { background: #facc15; }

/* Buttons */
.action-btn {
    width: 42px;
    height: 42px;
    border-radius: 50%;
    border: none;
    font-size: 18px;
    color: #000;
}

.btn-edit {
    background: #facc15;
}

.btn-delete {
    background: #f43f5e;
    color: #fff;
}

.search-input {
    background: #020617;
    border: none;
    color: #00c6ff;
    padding: 12px 20px;
    border-radius: 999px;
}
</style>


<div class="d-flex justify-content-between align-items-center mb-5">
    <h1 class="page-title">📘 Liste des Associations</h1>

    <a href="{{ route('associations.create') }}" class="btn btn-info btn-lg rounded-pill shadow">
        ➕ Nouvelle association
    </a>
</div>

<input type="text"
       id="search"
       class="search-input mb-4 w-100"
       placeholder="🔍 Rechercher une association...">

<div class="glass">
    <table class="table-dark-custom">
        <thead>
            <tr>
                <th>Nom</th>
                <th>Ville</th>
                <th>Email</th>
                <th>Téléphone</th>
                <th>Domaine</th>
                <th class="text-end">Actions</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($associations as $association)
            <tr>
                <td class="fw-bold">{{ $association->nom }}</td>
                <td>{{ $association->ville }}</td>
                <td>{{ $association->mail }}</td>
                <td>{{ $association->tel }}</td>
                <td>
                    @if($association->domaine)
                        <span class="badge-domain badge-{{ Str::slug($association->domaine->nom) }}">
                            {{ $association->domaine->nom }}
                        </span>
                    @else
                        —
                    @endif
                </td>
                <td class="text-end">
                    <a href="{{ route('associations.edit', $association->id) }}"
                       class="action-btn btn-edit me-2">
                        ✏️
                    </a>

                    <form action="{{ route('associations.destroy', $association->id) }}"
                          method="POST"
                          class="d-inline"
                          onsubmit="return confirmDelete(this)">
                        @csrf
                        @method('DELETE')
                        <button class="action-btn btn-delete">🗑️</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<script>
/* SEARCH */
document.getElementById("search").addEventListener("keyup", function () {
    let value = this.value.toLowerCase();
    document.querySelectorAll("tbody tr").forEach(row => {
        row.style.display = row.innerText.toLowerCase().includes(value)
            ? ""
            : "none";
    });
});

/* DELETE ANIMATION */
function confirmDelete(form) {
    if (!confirm("💀 Supprimer définitivement cette association ?")) return false;

    const row = form.closest("tr");
    row.style.opacity = 0;
    row.style.transform = "translateX(100px)";
    row.style.transition = "all .4s ease";

    setTimeout(() => form.submit(), 400);
    return false;
}

/* STAGGER LOAD */
document.querySelectorAll("tbody tr").forEach((row, i) => {
    row.style.opacity = 0;
    row.style.transform = "translateY(30px)";
    setTimeout(() => {
        row.style.transition = "all .5s ease";
        row.style.opacity = 1;
        row.style.transform = "translateY(0)";
    }, i * 120);
});
</script>

@endsection
