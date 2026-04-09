<!DOCTYPE html>
<html lang="id">
<head>
@include ('components._head')
</head>
<body class="font-[Poppins] bg-[#FFF5F5]" style="padding-bottom: 0;">

<!-- NAVBAR MINIMALIS -->
 @include ('components._navbar')

<!-- GALERI KEGIATAN SEKOLAH (CAROUSEL DINAMIS) -->
@include ('components._galeri')

<!-- INFORMASI TERKINI & AGENDA SEKOLAH -->
<section class="max-w-[1130px] mx-auto" style="margin-top: 80px;">
    <div class="flex" style="gap: 40px;">
        
        <!-- INFORMASI TERKINI (DINAMIS DARI POSTS) -->
        @include ('components._informasi')

        <!-- AGENDA SEKOLAH (DINAMIS DARI POSTS) -->
       @include ('components._agenda')

<!-- PETA SEKOLAH -->
@include ('components._peta')

<!-- MEGA FOOTER - WARNA MERAH -->
@include ('components._footer')
<!-- SCRIPTS -->
@include ('components._scripts')

</div>
</section>
</body>
</html>