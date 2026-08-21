<ul class="tf-filter-group current-scrollbar mb_36">
    @foreach($subcategories as $subcategory)
        <li class="list-item d-flex gap-12 align-items-center">
            <input type="checkbox"
                   name="subcategory_ids[]"
                   value="{{ $subcategory->id }}"
                   class="filter-checkbox subcategory-filter"
                   {{ in_array($subcategory->id, request('subcategory_ids', [])) ? 'checked' : '' }}>
            <label>{{ $subcategory->name }}</label>
        </li>
    @endforeach
</ul>
