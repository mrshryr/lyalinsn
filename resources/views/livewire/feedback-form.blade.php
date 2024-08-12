<div>

    <div class="container mt-5">
        <div class="row">
            <div class="col-lg-8 offset-lg-2">
                <div class="card p-4">
                    @if (session()->has('message'))
                        <div class="alert alert-success">
                            {{ session('message') }}
                        </div>
                    @endif
    
                    <form wire:submit.prevent="submitForm">
                        <div class="form-group">
                            <label for="name">Name</label>
                            <input type="text" class="form-control" id="name" wire:model="name">
                            @error('name')
                                <span class="text-danger">{{ $message }}</span> 
                            @enderror
                        </div>
    
                        <div class="form-group">
                            <label for="phone">Phone</label>
                            <input type="number" class="form-control" id="phone" wire:model="phone">
                            @error('phone') 
                                <span class="text-danger">{{ $message }}</span> 
                            @enderror
                        </div>
    
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" class="form-control" id="email" wire:model="email">
                            @error('email') 
                                <span class="text-danger">{{ $message }}</span> 
                            @enderror
                        </div>
    
                        <div class="form-group">
                            <label for="subject">Subject</label>
                            <input type="text" class="form-control" id="subject" wire:model="subject">
                            @error('subject') 
                                <span class="text-danger">{{ $message }}</span> 
                            @enderror
                        </div>
    
                        <div class="form-group">
                            <label for="message">Message</label>
                            <textarea class="form-control" id="message" rows="3" wire:model="message"></textarea>
                            @error('message') 
                                <span class="text-danger">{{ $message }}</span> 
                            @enderror
                        </div>
    
                        <div class="text-center">
                            <button type="submit" class="btn btn-primary">Submit Feedback</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    



</div>
