{{-- $image: Productgallery row, $accessoryGroups: collection with items --}}
@php
    // Get stored tags from database
    $storedTags = is_array($image->accessory_tags ?? null) ? $image->accessory_tags : [];

    // Get old input from validation failure (if any)
    $oldTags = old('gallery_accessory_tags.' . $image->id, []);

    // Merge: old input takes precedence over stored values
    $gTags = [];
    if (!empty($oldTags)) {
        foreach ($oldTags as $groupId => $value) {
            // Find group name from accessoryGroups
            $group = $accessoryGroups->firstWhere('id', $groupId);
            if ($group) {
                $gTags[$group->name] = $value;
            }
        }
    } else {
        $gTags = $storedTags;
    }
@endphp
@if (($accessoryGroups ?? collect())->isEmpty())

@else
    <div class="gallery-acc-tag-picks small" style="max-height: 280px; overflow-y: auto;">
        @foreach ($accessoryGroups as $accGroup)
            @php
                $tagForGroup = null;
                foreach ($gTags as $tk => $tv) {
                    if (strcasecmp(trim((string) $tk), trim((string) $accGroup->name)) === 0) {
                        $tagForGroup = $tv;
                        break;
                    }
                }
            @endphp
            <div class="mb-2 pb-2 border-bottom border-light">
                <div class="fw-semibold text-body mb-1">{{ $accGroup->name }}</div>
                <div class="d-flex flex-wrap gap-2 align-items-center">
                    <div class="form-check m-0">
                        <input class="form-check-input" type="radio"
                               name="gallery_accessory_tags[{{ (int) $image->id }}][{{ (int) $accGroup->id }}]"
                               value=""
                               id="gal-cb-{{ (int) $image->id }}-g{{ (int) $accGroup->id }}-any"
                            {{ $tagForGroup === null || $tagForGroup === '' ? 'checked' : '' }}>
                        <label class="form-check-label text-muted" for="gal-cb-{{ (int) $image->id }}-g{{ (int) $accGroup->id }}-any">Any</label>
                    </div>
                    @foreach ($accGroup->items as $accItem)
                        @php
                            $isSel = $tagForGroup !== null && $tagForGroup !== '' && strcasecmp((string) $tagForGroup, (string) $accItem->item_name) === 0;
                        @endphp
                        <div class="form-check m-0">
                            <input class="form-check-input" type="radio"
                                   name="gallery_accessory_tags[{{ (int) $image->id }}][{{ (int) $accGroup->id }}]"
                                   value="{{ e($accItem->item_name) }}"
                                   id="gal-cb-{{ (int) $image->id }}-g{{ (int) $accGroup->id }}-i{{ $loop->index }}"
                                {{ $isSel ? 'checked' : '' }}>
                            <label class="form-check-label" for="gal-cb-{{ (int) $image->id }}-g{{ (int) $accGroup->id }}-i{{ $loop->index }}">{{ $accItem->item_name }}</label>
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
    <small class="text-muted d-block mt-1">Pick at most one option per group (or <strong>Any</strong>).</small>
@endif
