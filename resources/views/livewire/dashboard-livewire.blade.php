<div class="row">
    @if (checkTenantId())
        @if(subscription_ended())
            <x-alert-end-subscription></x-alert-end-subscription>
        @endif
    @endif

    <div class="col-lg-4">
        <div class="iq-card bg-danger iq-card-stretch iq-card-height-half">
            <div class="iq-card-body box iq-box-relative">
                <div class="d-flex flex-wrap justify-content-between align-items-center">
                    <div class="col-3 p-0">
                        <div class="icon iq-icon-box iq-bg-success rounded" data-wow-delay="0.2s">
                            <i class="ri-user-star-fill"></i>
                        </div>
                    </div>
                    <div class="col-9 pr-0 right-border-block position-relative">
                        <h5 class="text-white mt-2">Nr. de mutuários</h5>
                        <span class="text-white" style="font-size: 20px"></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="iq-card bg-danger iq-card-stretch iq-card-height-half">
            <div class="iq-card-body box iq-box-relative">
                <div class="d-flex flex-wrap justify-content-between align-items-center">
                    <div class="col-3 p-0">
                        <div class="icon iq-icon-box iq-bg-success rounded" data-wow-delay="0.2s">
                            <i class="ri-loader-2-fill"></i>
                        </div>
                    </div>
                    <div class="col-9 pr-0 right-border-block position-relative">
                        <h5 class="text-white mt-2">Empréstimos activos</h5>
                        <span class="text-white" style="font-size: 20px"></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
