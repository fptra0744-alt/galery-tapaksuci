<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<link href="{{ asset('output.css') }}" rel="stylesheet" />
<link href="{{ asset('main.css') }}" rel="stylesheet" />
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&display=swap"
rel="stylesheet" />
<link rel="stylesheet" href="https://unpkg.com/flickity@2/dist/flickity.min.css" />
<title>Galeri Tapaksuci</title>
<style>
    .transition-all {
        transition: all 0.3s ease;
    }
    .section-badge {
        display: inline-block;
        padding: 6px 16px;
        background: #FEE2E2;
        color: #DC2626;
        font-size: 12px;
        font-weight: 700;
        border-radius: 50px;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    .section-title {
        font-size: 36px;
        font-weight: 800;
        color: #1A1D26;
        margin-top: 12px;
        letter-spacing: -0.5px;
    }
    .nav-link {
        padding: 8px 16px;
        color: #4B5563;
        font-weight: 500;
        font-size: 14px;
        text-decoration: none;
        border-radius: 50px;
        transition: all 0.2s ease;
    }
    .nav-link:hover {
        background: #FEE2E2;
        color: #DC2626;
    }
    .nav-cta {
        padding: 8px 20px;
        background: #DC2626;
        color: white;
        font-weight: 600;
        font-size: 13px;
        text-decoration: none;
        border-radius: 50px;
        transition: all 0.2s ease;
    }
    .nav-cta:hover {
        background: #B91C1C;
        transform: translateY(-1px);
    }
    .slider-btn {
        width: 40px;
        height: 40px;
        background: black;
        border: none;
        border-radius: 50px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.2s ease;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    .slider-btn:hover {
    background: rgba(0, 0, 0, 0.1);
    transform: scale(1.05);

    }
    .slider-btn:hover img {
        filter: brightness(0) invert(1);
    }
</style>