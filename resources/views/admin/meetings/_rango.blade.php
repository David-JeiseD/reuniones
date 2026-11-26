@php $err = $errors->first($desde) ?: $errors->first($hasta); @endphp
<label class="form-label">{{ $label }} <span class="text-secondary fw-normal">(desde – hasta)</span></label>
<div class="input-group has-validation">
    <input type="time" name="{{ $desde }}" value="{{ old($desde) }}" class="form-control {{ $err ? 'is-invalid' : '' }}" aria-label="{{ $label }} desde">
    <span class="input-group-text">a</span>
    <input type="time" name="{{ $hasta }}" value="{{ old($hasta) }}" class="form-control {{ $err ? 'is-invalid' : '' }}" aria-label="{{ $label }} hasta">
    @if($err)<div class="invalid-feedback">{{ $err }}</div>@endif
</div>
