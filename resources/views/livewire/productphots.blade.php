<div>

    <div class="single-product mt-150 mb-150">
        <div class="testimonial-sliders">
            @foreach ($product->productphoto as $item)
            @php
            // Check if the imagepath is a JSON structure or a direct path
            $imagepath = $item->imagepath;

            // If the imagepath is JSON, decode it and extract the path
            if (is_string($imagepath) && str_starts_with($imagepath, '{')) {
                $decodedPath = json_decode($imagepath, true);
                $imagepath = $decodedPath['file'] ?? null;
            }

            // If the imagepath is an array, get the correct image path from the array
            if (is_array($imagepath)) {
                $imagepath = end($imagepath); // Use the last path in the array if applicable
            }

            // If the path is still not valid, use a default image
            $imagepath = $imagepath ?: 'default-image-path.jpg';
        @endphp
        <div class="single-testimonial-slider">
            <div class="client-avater">
                <img class="testimonial-image" 
                     src="{{ images($imagepath) }}" 
                     alt="Product Image">
            </div>
            <div class="client-meta">
                <p class="testimonial-body">
                    <div class="last-icon">
                        <i class="fas fa-quote-right"></i>
                    </div>
                </p>
            </div>
        </div>
    @endforeach
        </div>
    </div>
    

</div>
</div>