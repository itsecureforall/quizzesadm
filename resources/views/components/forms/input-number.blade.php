@props(['name', 'placeholder', 'label'])
<div class="form-group">
    <label class="form-label" for="{{$name}}">{{$label}}</label>
    <input placeholder="{{$placeholder}}" class="form-control @error($name) is-invalid state-invalid @enderror" id="{{$name}}" type="number" name="{{ $name }}" {{ $attributes }}>
</div>
@error($name) <div style="display: block" class="invalid-feedback"> {{$message}}</div> @enderror
