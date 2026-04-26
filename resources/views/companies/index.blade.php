<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="h4 mb-1">Companies</h1>
            <p class="text-muted mb-0">Manage your brand profiles and auto-reply rules.</p>
        </div>
    </x-slot>

    <div class="container py-4">
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white">
                <h2 class="h6 mb-0">Add company</h2>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('companies.store') }}">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label for="name" class="form-label">Company name</label>
                            <input
                                id="name"
                                name="name"
                                type="text"
                                class="form-control @error('name') is-invalid @enderror"
                                value="{{ old('name') }}"
                                required
                                maxlength="255"
                            >
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4">
                            <label for="tone_of_voice" class="form-label">Tone of voice</label>
                            <input
                                id="tone_of_voice"
                                name="tone_of_voice"
                                type="text"
                                class="form-control @error('tone_of_voice') is-invalid @enderror"
                                value="{{ old('tone_of_voice', 'Vriendelijk en professioneel') }}"
                                required
                                maxlength="255"
                            >
                            @error('tone_of_voice')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-3 d-flex align-items-end">
                            <div class="form-check">
                                <input
                                    type="checkbox"
                                    class="form-check-input"
                                    id="auto_reply_enabled"
                                    name="auto_reply_enabled"
                                    value="1"
                                    @checked(old('auto_reply_enabled'))
                                >
                                <label class="form-check-label" for="auto_reply_enabled">Enable auto reply</label>
                            </div>
                        </div>
                        <div class="col-md-1 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100">Save</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Name</th>
                                <th>Tone of Voice</th>
                                <th>Auto Reply</th>
                                <th class="text-end">Reviews</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($companies as $company)
                                <tr>
                                    <td>{{ $company->name }}</td>
                                    <td>{{ $company->tone_of_voice }}</td>
                                    <td>
                                        <span class="badge {{ $company->auto_reply_enabled ? 'bg-success' : 'bg-secondary' }}">
                                            {{ $company->auto_reply_enabled ? 'Enabled' : 'Disabled' }}
                                        </span>
                                    </td>
                                    <td class="text-end">{{ $company->reviews_count }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-muted">No companies yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
