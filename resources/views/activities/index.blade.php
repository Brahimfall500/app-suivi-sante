@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="stats-card">
                <i class="fas fa-fire-flame-curved stats-icon"></i>
                <div class="stats-label">Calories Brûlées</div>
                <div class="stats-number">{{ number_format($activities->sum('calories')) }}</div>
                <div class="stats-trend">
                    <i class="fas fa-arrow-up me-1"></i>
                    <span>+12% cette semaine</span>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stats-card" style="background: linear-gradient(135deg, #3b82f6, #60a5fa);">
                <i class="fas fa-clock stats-icon"></i>
                <div class="stats-label">Heures d'Entraînement</div>
                <div class="stats-number">{{ number_format($activities->sum('duration') / 60, 1) }}</div>
                <div class="stats-trend">
                    <i class="fas fa-arrow-up me-1"></i>
                    <span>+5% ce mois</span>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stats-card" style="background: linear-gradient(135deg, #8b5cf6, #a78bfa);">
                <i class="fas fa-road stats-icon"></i>
                <div class="stats-label">Kilomètres Parcourus</div>
                <div class="stats-number">{{ number_format($activities->sum('distance'), 1) }}</div>
                <div class="stats-trend">
                    <i class="fas fa-arrow-up me-1"></i>
                    <span>+8% ce mois</span>
                </div>
            </div>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h2><i class="fas fa-list-check me-2"></i>Mes Activités</h2>
                    <a href="{{ route('activities.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>Nouvelle Activité
                    </a>
                </div>

                <div class="card-body">
                    @if (session('success'))
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                        </div>
                    @endif

                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th><i class="fas fa-calendar me-2"></i>Date</th>
                                <th><i class="fas fa-tag me-2"></i>Type</th>
                                <th><i class="fas fa-clock me-2"></i>Durée (min)</th>
                                <th><i class="fas fa-road me-2"></i>Distance (km)</th>
                                <th><i class="fas fa-fire me-2"></i>Calories</th>
                                <th><i class="fas fa-cog me-2"></i>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($activities as $activity)
                                <tr>
                                    <td>{{ $activity->activity_date->format('d/m/Y') }}</td>
                                    <td>{{ $activity->type }}</td>
                                    <td>{{ $activity->duration }}</td>
                                    <td>{{ $activity->distance ?? '-' }}</td>
                                    <td>{{ $activity->calories }}</td>
                                    <td>
                                        <div class="btn-group">
                                            <a href="{{ route('activities.edit', $activity) }}" 
                                               class="btn btn-sm btn-info me-2">
                                               <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('activities.destroy', $activity) }}" 
                                                  method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" 
                                                        onclick="return confirm('Êtes-vous sûr ?')">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 