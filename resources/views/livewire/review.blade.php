<div>
    
    <div  class="testimonail-section mt-150 mb-150" >
        <div class="container">
            <div class="row">
                <div  class="col-lg-10 offset-lg-1 text-center">
                    <div class="testimonial-sliders">
                        @foreach ($opinions as $opinion)
                        <div class="single-testimonial-slider">
                            <div  class="client-avater">
                                <img src="assets/img/avaters/avatar1.png" alt="">
                            </div>
                            <div class="client-meta">
                                <h3>{{ $opinion->name }} <span>{{ $opinion->subject }}</span></h3>
                                <p class="testimonial-body">
                                    {{ $opinion->message }} </p>
                                </p>
                                <div class="last-icon">
                                    <i class="fas fa-quote-right"></i>
                                </div>
                            </div>
                        </div>
                        @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
    
</div>
