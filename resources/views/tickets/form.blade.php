<div class="mb-4">

    <label for="title" class="form-label">

        Título de la solicitud
        <span class="text-danger">*</span>

    </label>

    <input type="text" id="title" name="title" maxlength="255"
        class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $ticket->title ?? '') }}"
        placeholder="Ejemplo: La computadora no enciende" required>

    @error('title')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror

</div>

<div class="row g-3 mb-4">

    <div class="col-md-6">

        <label for="category" class="form-label">

            Categoría
            <span class="text-danger">*</span>

        </label>

        <select id="category" name="category" class="form-select @error('category') is-invalid @enderror" required>

            <option value="">Seleccionar categoría</option>

            @foreach (\App\Models\SupportTicket::CATEGORIES as $category)
                <option value="{{ $category }}" @selected(old('category', $ticket->category ?? '') === $category)>

                    {{ ucfirst($category) }}

                </option>
            @endforeach

        </select>

        @error('category')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror

    </div>

    <div class="col-md-6">

        <label for="priority" class="form-label">

            Prioridad
            <span class="text-danger">*</span>

        </label>

        <select id="priority" name="priority" class="form-select @error('priority') is-invalid @enderror" required>

            <option value="">Seleccionar prioridad</option>

            @foreach (\App\Models\SupportTicket::PRIORITIES as $priority)
                <option value="{{ $priority }}" @selected(old('priority', $ticket->priority ?? '') === $priority)>

                    {{ ucfirst($priority) }}

                </option>
            @endforeach

        </select>

        @error('priority')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror

    </div>

</div>

<div class="mb-4">

    <label for="description" class="form-label">

        Descripción del problema
        <span class="text-danger">*</span>

    </label>

    <textarea id="description" name="description" rows="6" maxlength="5000"
        class="form-control @error('description') is-invalid @enderror"
        placeholder="Describe detalladamente el problema que estás presentando..." required>{{ old('description', $ticket->description ?? '') }}</textarea>

    @error('description')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror

    <small class="text-muted">
        Proporciona información suficiente para identificar el problema.
    </small>

</div>

<div class="alert alert-light border">

    <i class="bi bi-info-circle text-primary me-2"></i>

    El estado de la solicitud será gestionado por el administrador
    de soporte técnico.

</div>

<div class="d-flex flex-wrap justify-content-end gap-2 border-top pt-4">

    <a href="{{ route('tickets.index') }}" class="btn btn-outline-secondary">

        Cancelar

    </a>

    <button type="submit" class="btn btn-primary">

        <i class="bi bi-check-lg me-1"></i>

        {{ $buttonText ?? 'Guardar solicitud' }}

    </button>

</div>
