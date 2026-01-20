@extends('layout')

@section('content')
<style>
/* ================= RESET & BASE ================= */
body {
    background: radial-gradient(circle at top, #020617, #000);
    color: #e5e7eb;
    overflow-x: hidden;
}

/* ================= BACKGROUND PARTICULES ================= */
.bg {
    position: fixed;
    inset: 0;
    z-index: -1;
    overflow: hidden;
}

.bg span {
    position: absolute;
    width: 6px;
    height: 6px;
    background: rgba(255,255,255,0.15);
    border-radius: 50%;
    animation: rise linear infinite;
}

@keyframes rise {
    from { transform: translateY(100vh) scale(0); }
    to { transform: translateY(-10vh) scale(1); }
}

/* ================= HERO ================= */
.hero {
    min-height: 90vh;
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
}

.hero h1 {
    font-size: 3.8rem;
    font-weight: 900;
    background: linear-gradient(90deg, #38bdf8, #a78bfa, #f472b6);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

.hero p {
    font-size: 1.4rem;
    opacity: 0.85;
    margin-top: 15px;
}

/* ================= BUTTONS ================= */
.btn-neon {
    padding: 14px 34px;
    border-radius: 50px;
    border: 2px solid #38bdf8;
    background: transparent;
    color: #38bdf8;
    font-size: 1.1rem;
    transition: 0.4s;
}

.btn-neon:hover {
    background: #38bdf8;
    color: #020617;
    box-shadow: 0 0 25px #38bdf8;
}

/* ================= STATS ================= */
.stat {
    font-size: 3.5rem;
    font-weight: bold;
    color: #38bdf8;
}

.stat.glow {
    text-shadow:
        0 0 10px rgba(56,189,248,0.6),
        0 0 25px rgba(56,189,248,0.4);
}

/* ================= CARDS ================= */
.card-glass {
    background: rgba(255,255,255,0.06);
    backdrop-filter: blur(12px);
    border-radius: 24px;
    padding: 35px;
    transition: 0.5s;
}

.card-glass:hover {
    transform: translateY(-18px) scale(1.04);
    box-shadow: 0 0 40px rgba(56,189,248,0.35);
}

/* ================= TYPEWRITER ================= */
.cursor {
    display: inline-block;
    width: 3px;
    height: 1.2em;
    background: #38bdf8;
    animation: blink 1s infinite;
}

@keyframes blink {
    50% { opacity: 0; }
}
</style>

{{-- BACKGROUND --}}
<div class="bg">
    @for ($i = 0; $i < 45; $i++)
        <span style="
            left: {{ rand(0,100) }}%;
            animation-duration: {{ rand(12,30) }}s;
            animation-delay: -{{ rand(0,20) }}s;
        "></span>
    @endfor
</div>

<div class="container">

    {{-- HERO --}}
    <div class="hero">
        <div>
            <h1>
                <span id="typewriter"></span><span class="cursor"></span>
            </h1>

            <p>
                Plateforme avancée de gestion des associations & domaines
            </p>

            <div class="mt-4">
                <a href="{{ route('associations.index') }}" class="btn-neon me-3">
                    📋 Associations
                </a>
                <a href="{{ route('associations.create') }}" class="btn-neon">
                    ➕ Ajouter
                </a>
            </div>
        </div>
    </div>

    {{-- STATS --}}
    <div class="row text-center mb-5">
        <div class="col-md-4">
            <div class="stat" data-count="{{ $associationsCount }}">0</div>
            <p>Associations enregistrées</p>
        </div>

        <div class="col-md-4">
            <div class="stat glow" data-count="{{ $domainesCount }}">0</div>
            <p>Domaines actifs</p>
        </div>

        <div class="col-md-4">
            <div class="stat" data-count="100">0</div>
            <p>% Satisfaction développeur</p>
        </div>
    </div>

    {{-- FEATURES --}}
    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="card-glass h-100">
                <h4>⚡ Performance</h4>
                <p>Requêtes optimisées, relations Eloquent propres.</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card-glass h-100">
                <h4>🧠 Architecture</h4>
                <p>Respect MVC, validation serveur, sécurité Laravel.</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card-glass h-100">
                <h4>🔥 Expérience</h4>
                <p>Interface moderne, fluide et immersive.</p>
            </div>
        </div>
    </div>

</div>

<script>
// TYPEWRITER
const text = "Bienvenue dans la gestion des associations";
let i = 0;
const el = document.getElementById("typewriter");

(function type() {
    if (i < text.length) {
        el.textContent += text.charAt(i++);
        setTimeout(type, 70);
    }
})();

// COUNTERS (smooth)
document.querySelectorAll('.stat').forEach(el => {
    const target = +el.dataset.count;
    let start = 0;
    const duration = 1500;
    const startTime = performance.now();

    function animate(now) {
        const progress = Math.min((now - startTime) / duration, 1);
        el.textContent = Math.floor(progress * target);
        if (progress < 1) requestAnimationFrame(animate);
        else el.textContent = target;
    }

    requestAnimationFrame(animate);
});
</script>
@endsection
