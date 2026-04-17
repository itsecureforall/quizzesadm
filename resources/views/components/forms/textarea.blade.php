@props(['name', 'label', 'content'])
<label class="form-label" for="{{$name}}">{{$label}}</label>
<textarea name="{{ $name }}" class="form-control form-control-sm @error($name) is-invalid state-invalid @enderror" {{ $attributes }}>{{$content}}</textarea>
