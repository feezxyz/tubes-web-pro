@include('partials.header')

    <!-- ALERT MESSAGES -->
    <div class="container mt-3" style="position: absolute; z-index: 999; top: 80px; left: 0; right: 0;">
      @if(session('success'))
      <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
      @endif
      @if(session('error'))
      <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
      @endif
    </div>

    <!-- SLIDER -->
    <section class="slider_section" id="home">
      <div id="customCarousel1" class="carousel slide" data-bs-ride="carousel">

        <div class="carousel-inner">

          <div class="carousel-item active">
            <div class="container">
              <div class="row">
                <div class="col-md-7 col-lg-6">
                  <div class="detail-box">
                    <h1>Harga Terjangkau</h1>
                    <p>
                      Dapatkan penawaran harga sewa yang kompetitif dan transparan,
                      tanpa biaya tersembunyi.
                    </p>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="carousel-item">
            <div class="container">
              <div class="row">
                <div class="col-md-7 col-lg-6">
                  <div class="detail-box">
                    <h1>Fleksibel dan Praktis</h1>
                    <p>
                      Bebas memilih durasi sewa dan jenis mobil sesuai kebutuhan.
                    </p>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="carousel-item">
            <div class="container">
              <div class="row">
                <div class="col-md-7 col-lg-6">
                  <div class="detail-box">
                    <h1>Kendaraan Terawat</h1>
                    <p>
                      Mobil selalu dalam kondisi prima dan siap digunakan.
                    </p>
                  </div>
                </div>
              </div>
            </div>
          </div>

        </div>

        <!-- INDICATOR -->
        <div class="container">
          <ol class="carousel-indicators">
            <li data-bs-target="#customCarousel1" data-bs-slide-to="0" class="active"></li>
            <li data-bs-target="#customCarousel1" data-bs-slide-to="1"></li>
            <li data-bs-target="#customCarousel1" data-bs-slide-to="2"></li>
          </ol>
        </div>

      </div>
    </section>

  </div>
  <!-- end slider section -->


  <!-- offer section -->

  <section class="offer_section layout_padding-bottom">
    <div class="offer_container">
      <div class="container">
        <div class="row">

          <!-- PAKET NIKAHAN -->
          <div class="col-md-6">
            <div class="box shadow rounded">
              <div class="img-box">
                <img src="{{ asset('images/o1.jpg') }}" alt="Paket Nikahan" class="img-fluid">
              </div>
              <div class="detail-box text-center p-3">
                <h5>Paket Nikahan</h5>
                <h6 class="text-danger fw-bold">
                  Diskon <span>20%</span>
                </h6>
                <p class="fs-5 fw-bold text-primary">
                  Rp 1.500.000
                </p>
                <a href="{{ route('booking') }}" class="btn btn-primary">
                  <i class="fa fa-calendar-check me-1"></i> Booking Paket
                </a>
              </div>
            </div>
          </div>

          <!-- PAKET LIBURAN -->
          <div class="col-md-6">
            <div class="box shadow rounded">
              <div class="img-box">
                <img src="{{ asset('images/o2.png') }}" alt="Paket Liburan" class="img-fluid">
              </div>
              <div class="detail-box text-center p-3">
                <h5>Paket Liburan</h5>
                <h6 class="text-success fw-bold">
                  Diskon <span>15%</span>
                </h6>
                <p class="fs-5 fw-bold text-primary">
                  Rp 2.000.000
                </p>
                <a href="{{ route('booking') }}" class="btn btn-primary">
                  <i class="fa fa-plane me-1"></i> Booking Paket
                </a>
              </div>
            </div>
          </div>

        </div>
      </div>
    </div>
  </section>
  <!-- end offer section -->

  <!-- dm section -->
  <section class="food_section layout_padding-bottom" id="hm">
    <div class="container">
      <div class="heading_container heading_center">
        <h2>Daftar Mobil</h2>
      </div>

      <ul class="filters_menu">
        <li class="active" data-filter="*">All</li>
        <li data-filter=".Sedan">Sedan</li>
        <li data-filter=".MPV">MPV</li>
        <li data-filter=".SUV">SUV</li>
        <li data-filter=".HatchBack">HatchBack</li>
      </ul>

      <div class="filters-content">
        <div class="row grid">
          @forelse($mobils as $mobil)
          <div class="col-sm-6 col-lg-4 all {{ $mobil->kategori }}">
            <div class="box">
              <div class="img-box">
                <!-- Use actual image or placeholder -->
                <img src="{{ $mobil->gambar ? asset($mobil->gambar) : asset('images/f1.png') }}" alt="{{ $mobil->nama }}">
              </div>
              <div class="detail-box">
                <h5>{{ $mobil->nama }}</h5>
                <p>{{ Str::limit($mobil->deskripsi, 50) ?? 'Mobil nyaman untuk perjalanan anda.' }}</p>
                <div class="options">
                  <h6>Rp. {{ number_format($mobil->harga) }} / hari</h6>
                  <!-- Icon keranjang direct ke booking -->
                  <a href="{{ route('booking') }}" class="cart-btn">
                    <i class="fa-solid fa-cart-shopping"></i>
                  </a>
                </div>
              </div>
            </div>
          </div>
          @empty
          <div class="col-12 text-center">
              <p>Belum ada data mobil.</p>
          </div>
          @endforelse
        </div>
      </div>
    </div>
  </section>


  <!-- end food section -->

  <!-- about section -->

  <section class="about_section layout_padding" id="pr">
    <div class="container  ">

      <div class="row">
        <div class="col-md-6 ">
          <div class="img-box">
            <img src="{{ asset('images/about-img.png') }}" alt="">
          </div>
        </div>
        <div class="col-md-6">
          <div class="detail-box">
            <div class="heading_container">
              <h2>
                BarokahRent
              </h2>
            </div>
            <p>
              BarokahRent adalah layanan penyewaan mobil terpercaya yang menyediakan berbagai pilihan kendaraan berkualitas untuk memenuhi kebutuhan transportasi Anda. Dengan fokus pada kenyamanan, keamanan, dan pelayanan pelanggan yang unggul, BarokahRent berkomitmen untuk memberikan pengalaman sewa mobil yang tak terlupakan bagi setiap pelanggan.
            </p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- end about section -->

  <!-- book section -->
  <section class="book_section layout_padding">
    <div class="container">
      <div class="heading_container">
        <h2>
          Kirim Pengalaman Anda
        </h2>
      </div>
      <div class="row">
        <div class="col-md-6">
          <div class="form_container">
            <form action="">
              <div class="mb-3">
                <input type="text" class="form-control" placeholder="Nama" required />
              </div>
              <div class="mb-3">
                <input type="email" class="form-control" placeholder="Email" required />
              </div>
              <div class="mb-3">
                <textarea class="form-control" rows="4" placeholder="Pengalaman Anda"></textarea>
              </div>
              <div>
                <button type="submit" class="btn btn-primary">
                  Kirim
                </button>
              </div>
            </form>
          </div>
        </div>
        <div class="col-md-6">
          <div class="map_container ">
            <div><iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d1750.858186960384!2d107.574226!3d-6.925914!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e68e600bbddcdf7%3A0x8f660d12d1f648b7!2sHolis%201!5e1!3m2!1sid!2sid!4v1766243031625!5m2!1sid!2sid" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe></div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- end book section -->

  <!-- client section -->

  <section class="client_section layout_padding-bottom" id="ula">
    <div class="container">
      <div class="heading_container heading_center psudo_white_primary mb_45">
        <h2>
          Ulasan Penyewa
        </h2>
      </div>
      <div class="carousel-wrap row ">
        <div class="owl-carousel client_owl-carousel">
          <div class="item">
            <div class="box">
              <div class="detail-box">
                <p>
                  Unit mobil sangat terawat dan bersih. Pelayanan dari staf juga ramah dan membantu. Proses pemesanan mudah dan cepat. Sangat puas dengan pengalaman sewa mobil di BarokahRent!
                </p>
                <h6>
                  Satria Wibowo
                </h6>
                <p>
                  PNS
                </p>
              </div>
            </div>
          </div>
          <div class="item">
            <div class="box">
              <div class="detail-box">
                <p>
                  Mobil yang saya sewa dari BarokahRent dalam kondisi prima dan nyaman untuk perjalanan jauh. Harga sewa juga sangat bersaing dibandingkan dengan tempat lain. Saya pasti akan kembali menggunakan layanan mereka di masa depan.
                </p>
                <h6>
                  Santi Susanti
                </h6>
                <p>
                  ASN
                </p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- end client section -->

@include('partials.footer')

  <!-- jQuery -->
  <script src="{{ asset('js/jquery-3.4.1.min.js') }}"></script>
  <!-- Popper (kalau masih dipakai) -->
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js"
    integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo"
    crossorigin="anonymous"></script>
  <!-- Bootstrap -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
  <!-- Owl Carousel -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
  <!-- Isotope -->
  <script src="https://unpkg.com/isotope-layout@3.0.4/dist/isotope.pkgd.min.js"></script>
  <!-- Nice Select -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-nice-select/1.1.0/js/jquery.nice-select.min.js"></script>
  <!-- Custom JS -->
  <script src="{{ asset('js/custom.js') }}"></script>
  <!-- Google Map -->
  <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCh39n5U-4IoWpsVGUHWdqB6puEkhRLdmI&callback=myMap"></script>
</body>

</html>