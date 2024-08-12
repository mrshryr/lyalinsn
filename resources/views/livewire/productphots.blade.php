<div>

    <div class="single-product mt-150 mb-150">
    
    <div class="testimonial-sliders">
    @foreach ($product ->productphoto as $item)
                                                <div class="single-testimonial-slider">
                                                    <div class="client-avater">
                                                        <img style="width: 25%; height:250%;max-width:none !important;border-radius:20px !important" src="{{asset($item->imagepath)}}" alt="">
                                                    </div>
                                                    <div class="client-meta">
                                                        <p class="testimonial-body">
                                                        <div class="last-icon">
                                                            <i class="fas fa-quote-right"></i>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
    </div>
</div>
</div>
