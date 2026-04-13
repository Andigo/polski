<select class="form-select form-select-lg mb-3" aria-label=".form-select-lg example"
    name="object_id" size="2" required>
    <option selected disabled>Выберите часть речи</option>
        @forelse ($results as $res)
          <option value="{{ $res->id }}"
            @if(old('object_id') == $res->id)
                selected
            @endif
            >
            {{ $res->title }}
          </option>
        @empty
          <option selected disabled>Все уже заполнено</option>
        @endforelse
</select>