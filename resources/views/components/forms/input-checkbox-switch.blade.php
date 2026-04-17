@props(['name'])
<label class="switch switch-primary switch-sm me-4 pe-2">
    <input type="checkbox" class="switch-input @error($name) is-invalid state-invalid @enderror" id="{{$name}}" name="{{ $name }}" {{ $attributes }}>
    <span class="switch-toggle-slider">
        <span class="switch-on">
          <span class="switch-off"></span>
        </span>
    </span>
</label>
