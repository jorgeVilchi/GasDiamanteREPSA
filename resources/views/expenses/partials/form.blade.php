<div class="mb-4">
    <label class="block font-medium mb-1">Proveedor</label>
    <select name="provider_id" class="w-full border rounded px-3 py-2">
        @foreach ($providers as $provider)
            <option value="{{ $provider->id }}"
                {{ old('provider_id', $expense->provider_id ?? '') == $provider->id ? 'selected' : '' }}>
                {{ $provider->name }}
            </option>
        @endforeach
    </select>
</div>

<div class="mb-4">
    <label class="block font-medium mb-1">Monto</label>
    <input type="number" step="0.01" name="amount"
        value="{{ old('amount', $expense->amount ?? '') }}"
        class="w-full border rounded px-3 py-2">
</div>

<div class="mb-4">
    <label class="block font-medium mb-1">Concepto</label>
    <input type="text" name="concept"
        value="{{ old('concept', $expense->concept ?? '') }}"
        class="w-full border rounded px-3 py-2">
</div>

<div class="mb-4">
    <label class="block font-medium mb-1">Fecha</label>
    <input type="date" name="date"
        value="{{ old('date', isset($expense) ? $expense->date->format('Y-m-d') : '') }}"
        class="w-full border rounded px-3 py-2">
</div>

<div class="mb-4">
    <label class="block font-medium mb-1">Descripción</label>
    <textarea name="description"
        class="w-full border rounded px-3 py-2">{{ old('description', $expense->description ?? '') }}</textarea>
</div>
