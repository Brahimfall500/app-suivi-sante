@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h2><i class="fas fa-edit me-2"></i>Modifier l'Activité</h2>
                </div>

                <div class="card-body">
                    <form method="POST" action="{{ route('activities.update', $activity) }}">
                        @csrf
                        @method('PUT')

                        <div class="row mb-4">
                            <label for="type" class="col-md-4 col-form-label text-md-end">
                                <i class="fas fa-tag me-2"></i>{{ __('Type d\'activité') }}
                            </label>
                            <div class="col-md-6">
                                <select id="type" class="form-select @error('type') is-invalid @enderror" name="type" required>
                                    <option value="">Choisir une activité</option>
                                    @foreach(['Course à pied', 'Vélo', 'Natation', 'Musculation', 'Yoga', 'Marche', 'Autre'] as $option)
                                        <option value="{{ $option }}" {{ old('type', $activity->type) == $option ? 'selected' : '' }}>
                                            {{ $option }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('type')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-4">
                            <label for="activity_date" class="col-md-4 col-form-label text-md-end">
                                <i class="fas fa-calendar me-2"></i>{{ __('Date') }}
                            </label>
                            <div class="col-md-6">
                                <input id="activity_date" type="date" 
                                    class="form-control @error('activity_date') is-invalid @enderror" 
                                    name="activity_date" value="{{ old('activity_date', $activity->activity_date->format('Y-m-d')) }}" required>
                                @error('activity_date')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-4">
                            <label for="duration" class="col-md-4 col-form-label text-md-end">
                                <i class="fas fa-clock me-2"></i>{{ __('Durée (minutes)') }}
                            </label>
                            <div class="col-md-6">
                                <input id="duration" type="number" min="1" 
                                    class="form-control @error('duration') is-invalid @enderror" 
                                    name="duration" value="{{ old('duration', $activity->duration) }}" required>
                                @error('duration')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-4">
                            <label for="distance" class="col-md-4 col-form-label text-md-end">
                                <i class="fas fa-road me-2"></i>{{ __('Distance (km)') }}
                            </label>
                            <div class="col-md-6">
                                <input id="distance" type="number" step="0.01" min="0" 
                                    class="form-control @error('distance') is-invalid @enderror" 
                                    name="distance" value="{{ old('distance', $activity->distance) }}">
                                @error('distance')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-4">
                            <label for="calories" class="col-md-4 col-form-label text-md-end">
                                <i class="fas fa-fire me-2"></i>{{ __('Calories brûlées') }}
                            </label>
                            <div class="col-md-6">
                                <input id="calories" type="number" min="0" 
                                    class="form-control @error('calories') is-invalid @enderror" 
                                    name="calories" value="{{ old('calories', $activity->calories) }}" required>
                                @error('calories')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-4">
                            <label for="notes" class="col-md-4 col-form-label text-md-end">
                                <i class="fas fa-notes-medical me-2"></i>{{ __('Notes') }}
                            </label>
                            <div class="col-md-6">
                                <textarea id="notes" class="form-control @error('notes') is-invalid @enderror" 
                                    name="notes" rows="3">{{ old('notes', $activity->notes) }}</textarea>
                                @error('notes')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-0">
                            <div class="col-md-6 offset-md-4">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-2"></i>{{ __('Mettre à jour') }}
                                </button>
                                <a href="{{ route('activities.index') }}" class="btn btn-secondary ms-2">
                                    <i class="fas fa-times me-2"></i>{{ __('Annuler') }}
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 