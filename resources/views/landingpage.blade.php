<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $product->productName }}</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>
    {{-- Pixel codes will be added here dynamically later --}}

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Cairo:wght@400;700;900&display=swap');
        :root {
            --primary-color: #f39c12;
            --dark-blue: #2c3e50;
            --light-blue: #34495e;
            --text-light: #ecf0f1;
        }
        body { 
            font-family: 'Cairo', sans-serif; 
            margin: 0; 
            background-color: var(--light-blue); 
            color: var(--text-light);
            text-align: right;
            direction: rtl;
        }
        .container { max-width: 900px; margin: 0 auto; padding: 0 15px; }
        .header { background-color: var(--dark-blue); padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; }
        .logo { font-size: 1.8rem; font-weight: 900; color: white; }
        .logo span { color: var(--primary-color); }
        .social-link a { color: white; text-decoration: none; font-weight: 700; }
        .hero { padding: 60px 20px; text-align: center; }
        .hero-title { font-size: 2.2rem; font-weight: 700; margin-bottom: 40px; color: white; }
        .swiper { width: 100%; max-width: 550px; height: 400px; margin: 30px auto; border-radius: 15px; background-color: var(--dark-blue); }
        .swiper-slide { display: flex; justify-content: center; align-items: center; }
        .swiper-slide img { display: block; width: 100%; height: 100%; object-fit: cover; }
        .swiper-button-next, .swiper-button-prev { color: var(--primary-color) !important; }
        .swiper-pagination-bullet-active { background: var(--primary-color) !important; }
        .price-container { display: flex; justify-content: center; align-items: baseline; gap: 20px; margin: 30px 0; }
        .price { font-size: 2.8rem; font-weight: 900; color: var(--primary-color); }
        .old-price { font-size: 1.8rem; text-decoration: line-through; color: #95a5a6; }
        .buttons-wrapper { display: flex; flex-direction: column; align-items: center; gap: 15px; margin-top: 30px; }
        .main-buttons-container { display: flex; justify-content: center; align-items: center; flex-wrap: wrap; gap: 15px; }
        .btn { border: none; padding: 15px 35px; font-size: 1.1rem; font-weight: 700; border-radius: 50px; cursor: pointer; font-family: 'Cairo', sans-serif; transition: all .3s ease; display: flex; align-items: center; gap: 8px; }
        .btn:hover { transform: translateY(-3px); box-shadow: 0 4px 15px rgba(0,0,0,.2); }
        .btn-order { background-color: var(--primary-color); color: var(--dark-blue); }
        .btn-order span { display: block; font-size: .8rem; font-weight: 400; text-align: center; }
        .btn-video { background-color: var(--dark-blue); color: white; }
        .btn-whatsapp { background-color: #25D366; color: white; padding: 15px 40px; text-decoration: none; }
        .btn-whatsapp:hover { background-color: #1EBE57; color: white; }
        .order-section { padding: 40px 0; display: none; }
        .order-form-wrapper { position: relative; max-width: 600px; margin: 20px auto; }
        .order-form { background: var(--dark-blue); padding: 40px; border-radius: 20px; box-shadow: 0 15px 50px rgba(0,0,0,.2); text-align: center; }
        .order-form h2 { color: white; font-size: 1.8rem; margin-top: 0; }
        .order-form p { color: #bdc3c7; margin-bottom: 30px; }
        .form-group { margin-bottom: 20px; }
        .form-group input, .form-group select { width: 100%; padding: 15px; border: 2px solid var(--light-blue); border-radius: 8px; font-size: 1rem; font-family: 'Cairo', sans-serif; box-sizing: border-box; background-color: var(--light-blue); color: white; transition: all .3s ease; }
        .form-group input::placeholder { color: #95a5a6; }
        .form-group input:focus, .form-group select:focus { outline: none; border-color: var(--primary-color); background-color: var(--dark-blue); }
        .submit-button { width: 100%; background: #27ae60; color: white; border: none; padding: 16px; font-size: 1.3rem; border-radius: 8px; font-weight: 700; cursor: pointer; transition: all .3s ease; }
        .submit-button:hover { background-color: #229954; }
        .video-popup { display: none; position: fixed; z-index: 1000; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,.85); justify-content: center; align-items: center; }
        .video-popup-content { position: relative; width: 90%; max-width: 800px; }
        .video-popup-content .video-wrapper { position: relative; padding-bottom: 56.25%; height: 0; overflow: hidden; }
        .video-popup-content .video-wrapper iframe { position: absolute; top: 0; left: 0; width: 100%; height: 100%; }
        .close-btn { position: absolute; top: -15px; right: -15px; color: black; background-color: white; width: 40px; height: 40px; border-radius: 50%; display: flex; justify-content: center; align-items: center; font-size: 28px; font-weight: bold; cursor: pointer; border: 2px solid #333; line-height: 1; z-index: 1001; }
        .order-form-wrapper .close-btn { right: 10px; top: 10px; }
        @media (max-width: 768px) { .video-popup-content { width: 100vw; height: 100vh; max-width: 100%; border-radius: 0; } .video-popup-content .video-wrapper { height: 100%; padding-bottom: 0; } .close-btn { top: 20px; right: 20px; background-color: rgba(0,0,0,.5); color: white; border: 2px solid white; } .order-form-wrapper .close-btn { background-color: rgba(0,0,0,.5); color: white; border: 2px solid white; } }
    </style>
</head>
<body>
    <header class="header">
        <div class="logo">متجرك<span>.</span>ما</div>
        <div class="social-link"><a href="#" target="_blank">Suivez-nous</a></div>
    </header>
    <main>
        <section class="hero">
            <div class="container">
                <h1 class="hero-title">{{ $product->pageTitle }}</h1>
                <div class="swiper">
                    <div class="swiper-wrapper">
                        <div class="swiper-slide"><img src="{{ asset('storage/' . $product->image1) }}" alt="صورة المنتج 1"></div>
                        <div class="swiper-slide"><img src="{{ asset('storage/' . $product->image2) }}" alt="صورة المنتج 2"></div>
                        <div class="swiper-slide"><img src="{{ asset('storage/' . $product->image3) }}" alt="صورة المنتج 3"></div>
                    </div>
                    <div class="swiper-pagination"></div>
                    <div class="swiper-button-next"></div>
                    <div class="swiper-button-prev"></div>
                </div>
                <div class="price-container">
                    <div class="old-price">{{ $product->oldPrice }} DH</div>
                    <div class="price">{{ $product->newPrice }} DH</div>
                </div>
                <div class="buttons-wrapper">
                    <div class="main-buttons-container" id="main-buttons">
                        <button class="btn btn-video" onclick="showVideo()"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="5 3 19 12 5 21 5 3"></polygon></svg> مشاهدة الفيديو</button>
                        <button class="btn btn-order" onclick="showOrderForm()">اطلب الآن <span>توصيل سريع</span></button>
                    </div>
                    <a href="https://wa.me/{{ $product->whatsappNumber }}?text=أريد طلب {{ $product->productName }}" target="_blank" class="btn btn-whatsapp"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24" fill="currentColor"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.894 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.451-4.437-9.887-9.888-9.888-5.452 0-9.887 4.434-9.889 9.886-.001 2.267.655 4.398 1.908 6.166l-.387 1.417 1.431-.375z"></path></svg> اطلب عبر الواتساب</a>
                </div>
            </div>
        </section>
        <section class="order-section" id="order-section">
            <div class="container">
                <div class="order-form-wrapper">
                    <span class="close-btn" onclick="hideOrderForm()">&times;</span>
                    <form class="order-form" id="orderform">
                        <h2>✨ املأ الاستمارة للطلب الآن ✨</h2>
                        <p>سيقوم فريقنا بالاتصال بك في أقرب وقت لتأكيد طلبيتك.</p>
                        <input type="hidden" id="Produit" name="Produit" value="{{ $product->productName }}"/>
                        <input type="hidden" id="DateOrder" name="DateOrder" value=""/>
                        <input type="hidden" id="Source" name="Source" value=""/>
                        <div class="form-group"><input type="text" name="Nom" id="Nom" placeholder="الاسم الكامل" required></div>
                        <div class="form-group"><input type="tel" name="Tele" id="Tele" placeholder="الهاتف" required maxlength="10" pattern="[0-9]{10}"></div>
                        <div class="form-group"><input type="text" name="Ville" id="Ville" placeholder="المدينة" required></div>
                        <div class="form-group"><input type="text" name="Adresse" id="Adresse" placeholder="العنوان الكامل" required></div>
                        <div class="form-group">
                            <select name="Prix" id="Prix" required>
                                <option value="">اختر العرض</option>
                                <option value="{{ $product->offer1Value }}">{{ $product->offer1Text }}</option>
                                <option value="{{ $product->offer2Value }}">{{ $product->offer2Text }}</option>
                            </select>
                        </div>
                        <div class="form-group"><button id="btn_test" type="submit" class="submit-button">تأكيد الشراء</button></div>
                    </form>
                </div>
            </div>
        </section>
    </main>
    <div class="video-popup" id="video-popup">
        <div class="video-popup-content">
            <span class="close-btn" onclick="hideVideo()">&times;</span>
            <div class="video-wrapper">
                <iframe src="{{ $product->videoUrl }}" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
            </div>
        </div>
    </div>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
        const swiper = new Swiper('.swiper', { loop: true, autoplay: { delay: 2500, disableOnInteraction: false }, pagination: { el: '.swiper-pagination', clickable: true }, navigation: { nextEl: '.swiper-button-next', prevEl: '.swiper-button-prev' } });
        function showOrderForm() { document.getElementById('order-section').style.display = 'block'; document.getElementById('main-buttons').style.display = 'none'; document.getElementById('order-section').scrollIntoView({ behavior: 'smooth' }); }
        function hideOrderForm() { document.getElementById('order-section').style.display = 'none'; document.getElementById('main-buttons').style.display = 'flex'; }
        function showVideo() { document.getElementById('video-popup').style.display = 'flex'; }
        function hideVideo() { document.getElementById('video-popup').style.display = 'none'; var iframe = document.querySelector('.video-popup iframe'); if (iframe) { iframe.src = iframe.src; } }
        $(document).ready(function() {
            var request;
            $("#orderform").submit(function(event) {
                event.preventDefault();
                $('#DateOrder').val(new Date().toLocaleString("fr-CA", { timeZone: "Africa/Casablanca" }));
                $('#Source').val(window.location.href);
                if (request) { request.abort(); }
                var $form = $(this);
                var $inputs = $form.find("input, select, button, textarea");
                var serializedData = $form.serialize();
                $inputs.prop("disabled", true);
                request = $.ajax({
                    url: "YOUR_GOOGLE_SHEET_WEB_APP_URL", // !! IMPORTANT: Replace with your Google Sheet URL
                    type: "post",
                    data: serializedData
                });
                request.done(function(response, textStatus, jqXHR) {
                    console.log("Success! Data sent.");
                    // Fire purchase events here if needed
                    var thankYouHTML = `<div style="display: flex; justify-content: center; align-items: center; height: 100vh; text-align: center; background-color: var(--light-blue);"><div style="background-color: var(--dark-blue); padding: 50px; border-radius: 20px; max-width: 500px; margin: 0 auto;"><h1 style="color: #27ae60; font-size: 2.5rem;">✅ شكراً لك!</h1><p style="font-size: 1.2rem; color: var(--text-light);">لقد تم استلام طلبك بنجاح.</p><p style="font-size: 1.2rem; color: var(--text-light);">سيتصل بك فريقنا في أقرب وقت ممكن لتأكيد الطلب.</p></div></div>`;
                    $('body').html(thankYouHTML);
                });
                request.fail(function(jqXHR, textStatus, errorThrown) {
                    console.error("Error: " + textStatus, errorThrown);
                    alert("حدث خطأ. الرجاء المحاولة مرة أخرى.");
                });
                request.always(function() {
                    $inputs.prop("disabled", false);
                });
            });
        });
    </script>
</body>
</html>
