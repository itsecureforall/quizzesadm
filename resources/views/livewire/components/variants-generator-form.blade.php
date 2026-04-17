<x-modal :modalTitle="$titleModal" :eventName="$eventModal" :modalType="'add'" :modalSize="'modal-md'">
    <div>
        <div class="mb-3">
            <div class="form-group">
                <label class="form-label" for="variantsNumber">Spécifiez un nombre</label>
                <select
                    class="form-select @error('variantsNumber') is-invalid state-invalid @enderror"
                    wire:model.live.debounce.150ms="variantsNumber">
                    @for($i = 1; $i <= 20; $i++)
                        <option value="{{$i}}">{{$i}}</option>
                    @endfor
                </select>
            </div>
            @error('variantsNumber') <div style="display: block" class="invalid-feedback"> {{$message}}</div> @enderror
        </div>

        <small class="d-none text-dark fw-medium d-block">Précisez le nombre de questions par ensemble de tests :</small>

        <div class="d-none">
            <label for="selectRandom" class="form-label">Disponibilité</label>
            <div class="form-check mt-3">
                <input wire:model.live.debounce.150ms="selectRandom" value="off" class="form-check-input" type="radio" id="selectRandom_1">
                <label class="form-check-label" for="selectRandom_1"> Toutes les questions créées pour ce test  </label>
            </div>
            <div class="form-check">
                <input wire:model.live.debounce.150ms="selectRandom" value="on" class="form-check-input" type="radio" id="selectRandom_2">
                <label class="form-check-label" for="selectRandom_2"> Sélection aléatoire d'un nombre défini de questions parmi toutes les questions </label>
            </div>
        </div>

    </div>

</x-modal>
@push('scripts')

@endpush
