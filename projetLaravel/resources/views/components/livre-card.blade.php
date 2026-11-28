{{-- Composant « carte livre » : <x-livre-card :livre="$livre" /> --}}
@props(['livre'])

<div class="card book-card h-100">
    <div class="book-cover" style="--couleur: {{ $livre->categorie->couleur ?? '#6c757d' }}">
        <div class="book-title">{{ $livre->titre }}</div>
    </div>

    <div class="card-body d-flex flex-column">
        <h5 class="card-title">{{ $livre->titre }}</h5>
        <p class="card-text text-muted mb-3">{{ $livre->auteur?->nom_complet ?? 'Auteur inconnu' }}</p>

        @if ($livre->categorie)
            <span class="badge category-badge mb-3" style="background-color: {{ $livre->categorie->couleur }};">
                <i class="{{ $livre->categorie->icone }} me-1"></i>{{ $livre->categorie->nom }}
            </span>
        @endif

        <div class="mt-auto d-flex justify-content-between align-items-center gap-2">
            <a href="{{ route('livres.show', $livre->id) }}" class="btn btn-primary btn-sm px-3">
                Voir la fiche <i class="fas fa-arrow-right ms-1"></i>
            </a>
            @unless ($livre->disponible)
                <small class="text-secondary"><span class="availability-dot borrowed"></span>Emprunté</small>
            @else
                <small class="text-secondary"><span class="availability-dot available"></span>Disponible</small>
            @endunless
        </div>
    </div>
</div>
