@if($label)
    <label for="{{ $name }}" class="nw-label">{{ $label }}@if($required) <span class="text-danger">*</span>@endif</label>
@endif
<input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" value="{{ old($name, $value) }}"
       @if($required) required @endif
       {{ $attributes->merge(['class' => 'nw-input'.($errors->has($name) ? ' nw-input-error' : '')]) }}>
@error($name)
    <p class="mt-1 text-xs text-danger">{{ $message }}</p>
@enderror
@if($help && !$errors->has($name))
    <p class="mt-1 text-xs text-muted">{{ $help }}</p>
@endif
