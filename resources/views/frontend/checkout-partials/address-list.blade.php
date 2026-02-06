@forelse ($addressCollection as $address)
    <div class="col-12 mb-2">
        <label class="custom-control custom-radio">
            <input type="radio" name="{{ $fieldName }}" value="{{ $address->id }}"
                class="custom-control-input"
                {{ $address->is_default == 1 ? 'checked' : '' }}
                @if(isset($onChange)) onchange="{{ $onChange }}" @endif>
            <span class="custom-control-label" style="cursor: pointer; display: flex; width: 100%;">
                <span class="flex-grow-1">
                    @if(!isset($hideNames) || !$hideNames)
                        <strong>{{ $address->firstname }} {{ $address->lastname }}</strong>
                    @endif
                    @if ($address->address1)
                        {{ $address->address1 }}
                    @endif
                    @if ($address->address2)
                        {{ $address->address2 }}
                    @endif
                    {{ $address->city }}
                    @if ($address->province && $address->province->title)
                        , {{ $address->province->title }}
                    @endif
                    @if ($address->country && $address->country->title)
                        , {{ $address->country->title }}
                    @endif
                    @if ($address->zipcode)
                        {{ $address->zipcode }}
                    @endif
                </span>
                @if ($address->is_default == 1)
                    <span class="badge bg-soft-warning ml-2 mt-2">Default</span>
                @endif
            </span>
        </label>
    </div>
@empty
    <div class="alert alert-info">
        <i class="fas fa-info-circle mr-2"></i>
        <strong>{{ $emptyMessage ?? 'No saved addresses.' }}</strong>
    </div>
@endforelse
