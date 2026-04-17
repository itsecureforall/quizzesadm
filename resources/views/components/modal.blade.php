@props(['modalTitle','eventName','modalType', 'modalSize'])
<div wire:ignore.self class="modal {{$modalSize}} fade" id="{{$eventName}}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">{{$modalTitle}}</h1>
                <button @click="$dispatch('{{$eventName}}-close')" type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                {{$slot}}
            </div>
            <div class="modal-footer">
                <button
                    @click="$dispatch('{{$eventName}}-save')"
                    type="button"
                    :class="{'btn-primary': '{{$modalType}}' === 'add'}"
                    class="btn">{{$modalType == 'add' ? 'Sauvegarder' : 'Modifier'}}</button>
                <button @click="$dispatch('{{$eventName}}-close')" type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
            </div>
        </div>
    </div>
</div>
<script>
    document.addEventListener('livewire:init', () => {
        Livewire.on('{{$eventName}}-show', (event) => {
            $("#{{$eventName}}").modal('show');
        });

        Livewire.on('{{$eventName}}-close', (event) => {
            $("#{{$eventName}}").modal('hide');
        });
    });
</script>
