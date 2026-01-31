@extends('layout.layout')
@section('title', 'Universitas Nusantara')
@section('container')
    {{-- Banner Carousel --}}
    <div id="bannerCarousel" class="carousel slide pt-5" data-bs-ride="carousel" style="border-radius: 0; overflow: hidden;">
        <div class="carousel-inner rounded-4" style="border-radius: 0;">
            <div class="carousel-item active" style="height: 500px;">
                <img src="{{ asset('images/4.jpg') }}" class="d-block w-100" alt="Banner 1"
                    style="width: 100%; height: 100%; object-fit: cover;">
            </div>
            <div class="carousel-item" style="height: 500px;">
                <img src="{{ asset('images/5.jpg') }}" class="d-block w-100" alt="Banner 2"
                    style="width: 100%; height: 100%; object-fit: cover;">
            </div>
            <div class="carousel-item" style="height: 500px;">
                <img src="{{ asset('images/6.jpg') }}" class="d-block w-100" alt="Banner 3"
                    style="width: 100%; height: 100%; object-fit: cover;">
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#bannerCarousel" data-bs-slide="prev"
            style="width: 50px; height: 50px; background: #ff8c2b; border-radius: 50%; top: 50%; transform: translateY(-50%); left: 20px; border: none; opacity: 0.8; display: flex; align-items: center; justify-content: center; position: absolute;">
            <i class="bi bi-chevron-left" style="color: white; font-size: 24px;"></i>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#bannerCarousel" data-bs-slide="next"
            style="width: 50px; height: 50px; background: #ff8c2b; border-radius: 50%; top: 50%; transform: translateY(-50%); right: 20px; border: none; opacity: 0.8; display: flex; align-items: center; justify-content: center; position: absolute;">
            <i class="bi bi-chevron-right" style="color: white; font-size: 24px;"></i>
        </button>
        <div class="carousel-indicators" style="bottom: 20px;">
            <button type="button" data-bs-target="#bannerCarousel" data-bs-slide-to="0" class="active"
                style="background-color: rgba(255,255,255,0.6); width: 10px; height: 10px; border-radius: 50%;"></button>
            <button type="button" data-bs-target="#bannerCarousel" data-bs-slide-to="1"
                style="background-color: rgba(255,255,255,0.6); width: 10px; height: 10px; border-radius: 50%;"></button>
            <button type="button" data-bs-target="#bannerCarousel" data-bs-slide-to="2"
                style="background-color: rgba(255,255,255,0.6); width: 10px; height: 10px; border-radius: 50%;"></button>
        </div>
    </div>

    {{-- Icon Menu --}}
    <div class="container" style="margin-top: -120px; position: relative; z-index: 10; padding-bottom: 60px;">
        <div class="row justify-content-center" style="gap: 15px; padding: 40px 0;">
            <div class="col-lg-3 col-md-4 col-sm-6"
                style="min-width: 100px; max-width: 150px; flex: 0 1 calc(33.333% - 10px);">
                <a href="#" class="text-decoration-none"
                    style="background: transparent; padding: 20px 15px; border-radius: 12px; display: block; text-align: center; transition: all 0.3s ease;">
                    <div
                        style="width: 100px; height: 100px; background-color: #2d8a8a; color: white; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 32px; margin: 0 auto 10px;">
                        <i class="bi bi-building"></i>
                    </div>
                    <div style="font-size: 14px; font-weight: 600; color: #1e3a5f;">Pendaftaran Ujian</div>
                </a>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6"
                style="min-width: 100px; max-width: 150px; flex: 0 1 calc(33.333% - 10px);">
                <div
                    style="background: transparent; padding: 20px 15px; border-radius: 12px; display: block; text-align: center;">
                    <div
                        style="width: 100px; height: 100px; background-color: #2d8a8a; color: white; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 32px; margin: 0 auto 10px;">
                        <i class="bi bi-mortarboard"></i>
                    </div>
                    <div style="font-size: 14px; font-weight: 600; color: #1e3a5f;">Pengumuman</div>
                </div>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6"
                style="min-width: 100px; max-width: 150px; flex: 0 1 calc(33.333% - 10px);">
                <div
                    style="background: transparent; padding: 20px 15px; border-radius: 12px; display: block; text-align: center;">
                    <div
                        style="width: 100px; height: 100px; background-color: #2d8a8a; color: white; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 32px; margin: 0 auto 10px;">
                        <i class="bi bi-file-earmark-text"></i>
                    </div>
                    <div style="font-size: 14px; font-weight: 600; color: #1e3a5f;">Daftar Dosen</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Welcome --}}
    <div class="container my-5">
        <div
            style="background: #2d5a7b; color: white; padding: 60px 50px; margin: 50px 0; border-radius: 16px; box-shadow: 0 8px 32px rgba(45, 90, 123, 0.2);">
            <div class="row align-items-center" style="display: grid; grid-template-columns: 0.8fr 1.2fr; gap: 50px;">
                <div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 18px;">
                        <img src="{{ asset('images/4.jpg') }}" alt="Welcome Image 1"
                            style="width: 100%; height: 240px; object-fit: cover; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); grid-column: 1; grid-row: 1 / 3;">
                        <img src="{{ asset('images/5.jpg') }}" alt="Welcome Image 2"
                            style="width: 100%; height: 108px; object-fit: cover; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.1);">
                        <img src="{{ asset('images/6.jpg') }}" alt="Welcome Image 3"
                            style="width: 100%; height: 108px; object-fit: cover; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.1);">
                    </div>
                </div>
                <div>
                    <div
                        style="color: #ff8c2b; font-size: 12px; font-weight: 700; letter-spacing: 2px; margin-bottom: 15px; text-transform: uppercase;">
                        ABOUT UNIVERSITAS NUSANTARA</div>
                    <h2 style="font-weight: 700; margin-bottom: 20px; font-size: 36px; line-height: 1.3;">Selamat Datang di
                        Universitas Nusantara</h2>
                    <p style="font-size: 15px; line-height: 1.8; margin-bottom: 30px; opacity: 0.95;">
                        Sebagai perguruan tinggi terkemuka di Indonesia, Universitas Nusantara berkomitmen untuk mencetak
                        generasi unggul yang berdaya saing global melalui pendidikan berkualitas, penelitian inovatif, dan
                        pengabdian kepada masyarakat untuk membangun bangsa yang lebih baik.
                    </p>
                    <div
                        style="display: flex; gap: 80px; margin-top: 25px; justify-content: flex-start; align-items: center;">
                        <div style="text-align: left; display: flex; flex-direction: column; align-items: flex-start;">
                            <span
                                style="font-size: 48px; font-weight: 700; display: block; margin-bottom: 10px; line-height: 1;">2k+</span>
                            <span style="font-size: 14px; opacity: 0.85; line-height: 1.4;">Student</span>
                        </div>
                        <div style="text-align: left; display: flex; flex-direction: column; align-items: flex-start;">
                            <span
                                style="font-size: 48px; font-weight: 700; display: block; margin-bottom: 10px; line-height: 1;">3.5</span>
                            <span style="font-size: 14px; opacity: 0.85; line-height: 1.4;">Average CGPA</span>
                        </div>
                        <div style="text-align: left; display: flex; flex-direction: column; align-items: flex-start;">
                            <span
                                style="font-size: 48px; font-weight: 700; display: block; margin-bottom: 10px; line-height: 1;">95%</span>
                            <span style="font-size: 14px; opacity: 0.85; line-height: 1.4;">Graduates</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Programs --}}
    <div class="container my-5" style="padding: 50px 0; margin: 30px 0;">
        <h2 style="text-align: center; font-weight: 700; margin-bottom: 50px; color: #1e3a5f; font-size: 28px;">Program
            Unggulan Kami</h2>
        <div class="row">
            <div class="col-md-4 col-sm-6">
                <a href="#" class="text-decoration-none"
                    style="background: white; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.08); transition: all 0.4s; display: block; color: inherit; position: relative;">
                    <div
                        style="width: 100%; aspect-ratio: 3 / 4; object-fit: cover; position: relative; background: url() center/cover;">
                        <div
                            style="position: absolute; bottom: 0; left: 0; right: 0; background: linear-gradient(to top, rgba(33,94,97,0.85), rgba(33,94,97,0.3)); padding: 20px; color: white; display: flex; align-items: flex-end; height: 100%;">
                            <h5 style="font-weight: 600; color: white; font-size: 20px;">Business</h5>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-4 col-sm-6">
                <a href="#" class="text-decoration-none"
                    style="background: white; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.08); transition: all 0.4s; display: block; color: inherit; position: relative;">
                    <div
                        style="width: 100%; aspect-ratio: 3 / 4; object-fit: cover; position: relative; background: url('1.jpg') center/cover;">
                        <div
                            style="position: absolute; bottom: 0; left: 0; right: 0; background: linear-gradient(to top, rgba(33,94,97,0.85), rgba(33,94,97,0.3)); padding: 20px; color: white; display: flex; align-items: flex-end; height: 100%;">
                            <h5 style="font-weight: 600; color: white; font-size: 20px;">IT & Software</h5>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-4 col-sm-6">
                <a href="#" class="text-decoration-none"
                    style="background: white; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.08); transition: all 0.4s; display: block; color: inherit; position: relative;">
                    <div
                        style="width: 100%; aspect-ratio: 3 / 4; object-fit: cover; position: relative; background: url('2.jpg') center/cover;">
                        <div
                            style="position: absolute; bottom: 0; left: 0; right: 0; background: linear-gradient(to top, rgba(33,94,97,0.85), rgba(33,94,97,0.3)); padding: 20px; color: white; display: flex; align-items: flex-end; height: 100%;">
                            <h5 style="font-weight: 600; color: white; font-size: 20px;">Design</h5>
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </div>

    {{-- Layanan --}}
    <div class="container my-5">
        <div 
            style="background: white; padding: 50px 30px; margin: 50px 0; border-radius: 16px; box-shadow: 0 4px 15px rgba(0,0,0,0.08);">
            <h2 style="text-align: center; font-weight: 700; margin-bottom: 15px; color: #1e3a5f; font-size: 28px;">Layanan
                Helpdesk</h2>
            <p style="text-align: center; color: #999; font-size: 15px; margin-bottom: 40px;">Kami membantu menyelesaikan
                masalah online dan permasalahan layanan offline</p>

            <div class="row">
                <div class="col-md-4">
                    <div
                        style="background: #f8f9fa; padding: 30px; border-radius: 12px; margin-bottom: 20px; border-left: 5px solid #2d8a8a; transition: all 0.3s ease;">
                        <div style="font-weight: 700; color: #1e3a5f; margin-bottom: 12px; font-size: 16px;">
                            <i class="bi bi-telephone-fill"></i> Unit Layanan Terpadu
                        </div>
                        <div style="font-size: 13px; color: #666; line-height: 1.8;">
                            <strong>Jam Operasional:</strong> 08.00-17.00, Hari Kerja<br>
                            <strong>Telpon:</strong> (021) 1234-5678<br>
                            <strong>Email:</strong> ult@firestamp.ac.id
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div
                        style="background: #f8f9fa; padding: 30px; border-radius: 12px; margin-bottom: 20px; border-left: 5px solid #2d8a8a; transition: all 0.3s ease;">
                        <div style="font-weight: 700; color: #1e3a5f; margin-bottom: 12px; font-size: 16px;">
                            <i class="bi bi-chat-dots-fill"></i> Kantorik
                        </div>
                        <div style="font-size: 13px; color: #666; line-height: 1.8;">
                            <strong>Hubungi Kami:</strong> Chat Online<br>
                            <strong>Jam Operasional:</strong> Setiap Hari 24 Jam<br>
                            <strong>Email:</strong> kantorik@firestamp.ac.id
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div
                        style="background: #f8f9fa; padding: 30px; border-radius: 12px; margin-bottom: 20px; border-left: 5px solid #2d8a8a; transition: all 0.3s ease;">
                        <div style="font-weight: 700; color: #1e3a5f; margin-bottom: 12px; font-size: 16px;">
                            <i class="bi bi-clock-fill"></i> Half dan Join Karir
                        </div>
                        <div style="font-size: 13px; color: #666; line-height: 1.8;">
                            <strong>Jam Operasional:</strong> Jam Kerja (08:00 - 17:00)<br>
                            <strong>Telpon:</strong> (021) 9876-5432<br>
                            <strong>Email:</strong> hr@firestamp.ac.id
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
