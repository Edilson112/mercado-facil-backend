<!DOCTYPE html>
<html x-data="data()" lang="en">
<head>
    <x-head></x-head>
   @livewireStyles
@livewireScripts

    <style>
        .wrapper {
            display: none;
        }
        footer{
            display: none;
        }
    </style>

</head>
<body>
<div id="loading">
    <div id="loading-center">
    </div>
</div>
<div class="wrapper">
    <x-sidebar></x-sidebar>
    <x-navbar></x-navbar>
    <div id="content-page" class="content-page">
        <div class="container-fluid">
            @yield('content')
            {{ $slot ?? '' }}
        </div>
    </div>
</div>
<x-footer></x-footer>
<script src="{{ asset('assets/js/jquery.min.js') }}"></script>
<script src="{{ asset('assets/js/popper.min.js') }}"></script>
<script src="{{ asset('assets/js/bootstrap.min.js') }}"></script>
<!-- Appear JavaScript -->
<script src="{{ asset('assets/js/jquery.appear.js') }}"></script>
<!-- Countdown JavaScript -->
<script src="{{ asset('assets/js/countdown.min.js') }}"></script>
<!-- Counterup JavaScript -->
<script src="{{ asset('assets/js/waypoints.min.js') }}"></script>
<script src="{{ asset('assets/js/jquery.counterup.min.js') }}"></script>
<!-- Wow JavaScript -->
<script src="{{ asset('assets/js/wow.min.js') }}"></script>
<!-- Apexcharts JavaScript -->
<script src="{{ asset('assets/js/apexcharts.js') }}"></script>
<!-- Slick JavaScript -->
<script src="{{ asset('assets/js/slick.min.js') }}"></script>
<!-- Select2 JavaScript -->
<script src="{{ asset('assets/js/select2.min.js') }}"></script>
<!-- Owl Carousel JavaScript -->
<script src="{{ asset('assets/js/owl.carousel.min.js') }}"></script>
<!-- Magnific Popup JavaScript -->
<script src="{{ asset('assets/js/jquery.magnific-popup.min.js') }}"></script>
<!-- Smooth Scrollbar JavaScript -->
<script src="{{ asset('assets/js/smooth-scrollbar.js') }}"></script>
<!-- lottie JavaScript -->
<script src="{{ asset('assets/js/lottie.js') }}"></script>
<!-- am core JavaScript -->
<script src="{{ asset('assets/js/core.js') }}"></script>
<!-- am charts JavaScript -->
<script src="{{ asset('assets/js/charts.js') }}"></script>
<!-- am animated JavaScript -->
<script src="{{ asset('assets/js/animated.js') }}"></script>
<!-- am kelly JavaScript -->
<script src="{{ asset('assets/js/kelly.js') }}"></script>
<!-- am maps JavaScript -->
<script src="{{ asset('assets/js/maps.js') }}"></script>
<!-- am worldLow JavaScript -->
<script src="{{ asset('assets/js/worldLow.js') }}"></script>
<!-- Style Customizer -->
<script src="{{ asset('assets/js/style-customizer.js') }}"></script>
<!-- Chart Custom JavaScript -->
<script src="{{ asset('assets/js/chart-custom.js') }}"></script>
<!-- Custom JavaScript -->
<script src="{{ asset('assets/js/custom.js') }}?v={{ time() }}"></script>
{{--<script src="{{ asset('assets/js/flatpickr.js') }}"></script>--}}

{{--add--}}
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>


{{--datepicker--}}
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://npmcdn.com/flatpickr/dist/l10n/pt.js"></script>
<script>
    flatpickr(".datepicker", {
        dateFormat: "d/m/Y",
        locale: "pt",
    });
</script>
{{--datepicker--}}

<script>
    window.addEventListener('closeModal', event => {
        setTimeout(function () {
            $(".close-modal").modal('hide');
        }, 1000);
    })
</script>

{{-- CORRIGIDO: Livewire 3 usa addEventListener ao invés de Livewire.on --}}
<script>
    window.addEventListener('reloadComponent', () => {
        window.location.reload();
    });
</script>

<script>
    $(document).ready(function() {
        $('.js-example-basic-multiple').select2();
        $('.js-states').select2();
    });
</script>
<script>
    new TomSelect("#select-state");
</script>

@include('flatpickr::components.script')
@stack('scripts')
   @livewireStyles
@livewireScripts
</body>
</html>