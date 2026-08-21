<div class="row">

    <div class="col-md-8">

        <div class="mb-3">
            <label class="form-label">Meal Name</label>
            <input type="text"
                   name="meal_name"
                   class="form-control"
                   value="{{ old('meal_name', $product->meal_name ?? '') }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Category</label>

            <select class="form-select" name="category_id">

                <option value="">Select Category</option>

                @foreach($categories as $category)

                    <option value="{{ $category->id }}"
                        {{ old('category_id', $product->category_id ?? '') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>

                @endforeach

            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Sub Category</label>

            <select class="form-select" name="sub_category_id">

                <option value="">Select Sub Category</option>

                <!-- @foreach($subcategories as $subcategory)

                    <option value="{{ $subcategory->id }}"
                        {{ old('sub_category_id', $product->sub_category_id ?? '') == $subcategory->id ? 'selected' : '' }}>
                        {{ $subcategory->name }}
                    </option>

                @endforeach -->

            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Description</label>

            <textarea class="form-control"
                      rows="5"
                      name="description">{{ old('description', $product->description ?? '') }}</textarea>
        </div>

    </div>

    <div class="col-md-4">

        <div class="mb-3">
            <label class="form-label">Price</label>

            <input type="text"
                   name="price"
                   class="form-control"
                   value="{{ old('price', $product->price ?? '') }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Image</label>

            <input type="file"
                   class="form-control"
                   name="thumbnail">

            @if(isset($product) && $product->thumbnail)
                <img src="{{ asset('public/assets/images/products/'.$product->thumbnail) }}"
                     width="100"
                     class="mt-2">
            @endif
        </div>

    </div>

</div>

<script>
    $(document).ready(function() {

        $('select[name="category_id"]').change(function() {

            let category_id = $(this).val();
            alert(category_id);
            $.ajax({
                url: '/admin/get-subcategories/' + category_id,
                type: 'GET',
                success: function(data) {
alert(data);
                    let html = '<option value="">Select Sub Category</option>';

                    $.each(data, function(key, value) {
                        html += '<option value="' + value.id + '">' + value.name + '</option>';
                    });

                    $('select[name="sub_category_id"]').html(html);
                }
            });

        });

    });
</script>