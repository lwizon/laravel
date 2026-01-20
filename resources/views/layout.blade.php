<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des Associations</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Bootstrap --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

    {{-- Google Font --}}
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;900&display=swap" rel="stylesheet">

    <style>
        /* === GLOBAL === */
        body {
            font-family: 'Inter', sans-serif;
            background: radial-gradient(circle at top, #0f0f1a, #000);
            color: #fff;
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* === NAVBAR === */
        .navbar {
            background: rgba(0, 0, 0, 0.6) !important;
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(0, 198, 255, 0.25);
            box-shadow: 0 0 30px rgba(0, 198, 255, 0.25);
        }

        .navbar-brand {
            font-weight: 900;
            font-size: 1.4rem;
            background: linear-gradient(90deg, #00c6ff, #00ffcc);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-shadow: 0 0 20px rgba(0, 198, 255, 0.7);
        }

        .nav-link {
            font-weight: 600;
            color: #ccefff !important;
            position: relative;
            margin-left: 1rem;
            transition: color 0.2s ease;
        }

        .nav-link:hover {
            color: #00c6ff !important;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: -4px;
            width: 0;
            height: 2px;
            background: linear-gradient(90deg, #00c6ff, #00ffcc);
            transition: width 0.25s ease;
        }

        .nav-link:hover::after {
            width: 100%;
        }

        /* === CONTENU === */
        main {
            animation: fadeIn 0.8s ease-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* === FOOTER === */
        footer {
            margin-top: 4rem;
            padding: 1.5rem 0;
            text-align: center;
            font-size: 0.85rem;
            color: #7fdfff;
            opacity: 0.8;
        }
        /* === TABLE DARK GLASS === */
.table-dark-glass {
    background: rgba(15, 15, 25, 0.85);
    backdrop-filter: blur(10px);
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 0 40px rgba(0, 198, 255, 0.15);
}

.table-dark-glass table {
    margin: 0;
    color: #e6f7ff;
}

.table-dark-glass thead {
    background: linear-gradient(90deg, #00c6ff, #0072ff);
    color: #fff;
}

.table-dark-glass th {
    text-transform: uppercase;
    letter-spacing: 0.08em;
    font-size: 0.8rem;
    border: none;
}

.table-dark-glass td {
    border-color: rgba(255,255,255,0.08);
    vertical-align: middle;
}

.table-dark-glass tbody tr {
    transition: background 0.2s ease, transform 0.2s ease;
}

.table-dark-glass tbody tr:hover {
    background: rgba(0, 198, 255, 0.08);
    transform: scale(1.005);
}
/* === TABLE DARK NEON === */
.association-table-wrapper {
    background: linear-gradient(
        145deg,
        rgba(15, 20, 35, 0.95),
        rgba(5, 10, 20, 0.95)
    );
    border-radius: 22px;
    padding: 10px;
    box-shadow:
        0 0 40px rgba(0, 198, 255, 0.15),
        inset 0 0 30px rgba(255,255,255,0.03);
    overflow: hidden;
}

.association-table-wrapper table {
    color: #e6f7ff;
}

.association-table-wrapper thead {
    background: linear-gradient(90deg, #00c6ff, #0072ff);
    color: white;
}

.association-table-wrapper th {
    font-size: 0.8rem;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    border: none;
}

.association-table-wrapper td {
    border-color: rgba(255,255,255,0.08);
}

.association-table-wrapper tbody tr {
    transition: all 0.25s ease;
}

.association-table-wrapper tbody tr:hover {
    background: rgba(0, 198, 255, 0.08);
    transform: scale(1.01);
}

/* BADGE DOMAINE */
.badge-domain {
    background: linear-gradient(135deg, #00c6ff, #00f2fe);
    color: #002b3d;
    padding: 8px 16px;
    border-radius: 999px;
    font-weight: 600;
    box-shadow: 0 0 15px rgba(0,198,255,0.6);
}

/* ACTION BUTTONS */
.action-btn {
    border-radius: 50%;
    width: 38px;
    height: 38px;
    padding: 0;
}
.custom-alert {
    background: rgba(25, 135, 84, 0.15); /* vert clair transparent */
    color: #d1fae5; /* texte bien lisible */
    border: 1px solid #198754;
    border-radius: 12px;
    padding: 16px;
    text-align: center;
    font-weight: 600;
}

    </style>
</head>

<body>

<nav class="navbar navbar-expand-lg fixed-top">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">
            ⚡ Mon Site
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('home') }}">Accueil</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('associations.index') }}">Associations</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

{{-- ESPACE POUR NAV FIXE --}}
<div style="height: 80px;"></div>

<div class="container mt-4">

    @if (session('success'))
        <div class="alert alert-success custom-alert mb-4">
            {{ session('success') }}
        </div>
    @endif

    @yield('content')

</div>


<footer>
    © {{ date('Y') }} — Gestion des Associations 
</footer>

{{-- Bootstrap JS --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
