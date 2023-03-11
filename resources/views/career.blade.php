@extends('layouts.app')
@section('contents')


<!-- Full Screen Search Start -->
    <div class="modal fade" id="searchModal" tabindex="-1">
        <div class="modal-dialog modal-fullscreen">
            <div class="modal-content" style="background: rgba(9, 30, 62, .7);">
                <div class="modal-header border-0">
                    <button type="button" class="btn bg-white btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body d-flex align-items-center justify-content-center">
                    <div class="input-group" style="max-width: 600px;">
                        <input type="text" class="form-control bg-transparent border-primary p-3" placeholder="Type search keyword">
                        <button class="btn btn-primary px-4"><i class="bi bi-search"></i></button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Full Screen Search End -->


    <!-- Blog Start -->
    <div class="container-fluid py-5 wow fadeInUp" data-wow-delay="0.1s">
        <div class="container py-5">
            <div class="row g-5">
                <!-- Blog list Start -->
                <div class="col-lg">
                    <div class="row g-5">
                        <div class="col-md-6 " data-wow-delay="0.1s">
                            <div class="section-title text-center position-relative pb-3 mb-5 mx-auto" style="max-width: 600px;">
                                <h5 class="fw-bold text-primary text-uppercase">Careers</h5>
                                
                            </div>
                        </div>
                        
                        
                    </div>
                    <div class="row">
                        <div class="col-md">
                            <div class="col-md">
                               <b> <p>Thank you for your interest in joining our team. However, we regret to inform you that our hiring process is currently closed. Please check our website or career page for future updates on job openings. We appreciate your understanding and encourage you to keep checking back for future opportunities</p>
                               </b>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Blog list End -->
            </div>
        </div>
    </div>
    <!-- Blog End -->


    <!-- Vendor Start -->
    
@endsection