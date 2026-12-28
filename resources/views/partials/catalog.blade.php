{{-- Prices and therapists from config/healtalks.php, for app.js --}}
<script>window.HT = {{ Js::from(config('healtalks.public') + ['onlinePayments' => config('healtalks.online_payments')]) }};</script>
