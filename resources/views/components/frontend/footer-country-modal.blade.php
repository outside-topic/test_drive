@props(["office"])

{{-- {{ dd($address->address) }} --}}

<!-- Office Details Modal -->
<div class="modal fade" id="officeModal-{{ $office->id }}" tabindex="-1" aria-labelledby="officeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content office-modal-content">
            <div class="modal-header office-modal-header">
                <div class="modal-title-wrapper">
                    <img loading="lazy" id="modalOfficeFlag" src="{{asset("storage/".$office->image)}}" alt="" class="modal-office-flag">
                    <div>
                        <h5 class="modal-title" id="officeModalLabel">{{ $office->office_name }}</h5>
                        <span class="modal-office-type" id="modalOfficeType"></span>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body office-modal-body">
                <div class="row">

                    <!-- Office Information -->
                    <div class="col-md-12">
                        <div class="office-info-section">
                            <h6 class="info-section-title">
                                <i class="fas fa-building me-2"></i>
                                Office Information
                            </h6>
                            <div class="office-detail-list">
                                <div class="office-detail-item">
                                    <i class="fas fa-map-marker-alt"></i>
                                    <div>
                                        <span class="detail-label">Address</span>
                                        <span class="detail-value" id="modalOfficeAddress">{{ $office->address }}</span>
                                    </div>
                                </div>
                                <div class="office-detail-item">
                                    <i class="fas fa-phone"></i>
                                    <div>
                                        <span class="detail-label">Phone</span>
                                        <a href="#" class="detail-value detail-link" id="modalOfficePhone">{{ $office->phone_1 }}</a>
                                    </div>
                                </div>
                                <div class="office-detail-item">
                                    <i class="fas fa-envelope"></i>
                                    <div>
                                        <span class="detail-label">Email</span>
                                        <a href="mailto:{{ $office->email }}" class="detail-value detail-link" id="modalOfficeEmail">{{ $office->email }}</a>
                                    </div>
                                </div>
                                {{-- <div class="office-detail-item">
                                    <i class="fas fa-clock"></i>
                                    <div>
                                        <span class="detail-label">Hours</span>
                                        <span class="detail-value" id="modalOfficeHours"></span>
                                    </div>
                                </div> --}}
                            </div>
                        </div>
                    </div>


                </div>
            </div>
            <div class="modal-footer office-modal-footer">
                <div class="modal-actions">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i>
                        Close
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

