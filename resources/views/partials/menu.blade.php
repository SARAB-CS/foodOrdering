<section class="menu" id="menu">

    <div class="section-title">
        <h2>قائمة الطعام <span class="en">| Our Menu</span></h2>
        <p>اضغط على أي طبق لتشوف تفاصيله | Tap any dish for details</p>
    </div>

    @foreach($categories as $category)

        @php
            $sectionId = match ($category->name_en) {
                'Main Dishes' => 'main',
                'Desserts' => 'desserts',
                'Drinks' => 'drinks',
                default => 'category-' . $category->id,
            };
        @endphp

        <div class="category" id="{{ $sectionId }}">

            <div class="category-title">
                <h3>{{ $category->name_ar }}</h3>
                <span class="en">{{ $category->name_en }}</span>
                <span class="jp">{{ $category->name_jp }}</span>
            </div>

            <div class="products">

                @foreach($category->products as $product)

                    <div class="card" tabindex="0" role="button"
                        data-product-id="{{ $product->id }}"
                        data-ar="{{ $product->name_ar }}"
                        data-en="{{ $product->name_en }}"
                        data-jp="{{ $product->name_jp }}"
                        data-desc="{{ $product->description }}"
                        data-price="{{ $product->price }}"
                        data-cat="{{ $category->name_ar }}"
                        data-cat-en="{{ $category->name_en }}"
                        data-ing-ar="{{ $product->ingredients_ar }}"
                        data-ing-en="{{ $product->ingredients_en }}">

                        <div class="photo">
                            <span>{{ $product->name_jp }}</span>
                        </div>

                        <div class="card-content">
                            <h4>{{ $product->name_ar }}</h4>

                            <div class="english-name">
                                {{ $product->name_en }}
                            </div>

                            <p class="description">
                                {{ $product->description }}
                            </p>

                            <div class="price">
                                {{ $product->price }} SAR
                            </div>

                            <span class="more">التفاصيل | Details ›</span>
                        </div>

                    </div>

                @endforeach

            </div>
        </div>

    @endforeach

</section>