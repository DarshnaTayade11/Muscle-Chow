<ul class="tf-filter-group current-scrollbar mb_36">
    @foreach($threadCounts as $threadCount)
        <li class="list-item d-flex gap-12 align-items-center">
            <input type="checkbox"
                   name="threadcount_ids[]"
                   value="{{ $threadCount->id }}"
                   class="filter-checkbox threadcount-filter"
                   {{ in_array($threadCount->id, request('threadcount_ids', [])) ? 'checked' : '' }}>
            <label>{{ $threadCount->value }} ({{ $threadCount->subcategory->name }})</label>
        </li>
    @endforeach
</ul>
