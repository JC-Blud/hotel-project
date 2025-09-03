@extends ('templates.app')

@section('content')
{{-- background image --}}
<section class="bg-dark text-white position-relative">
  <!-- Background image -->
  <div class="position-absolute top-0 start-0 w-100 h-100">
    <img src="{{ asset('images/bg.jpg') }}"
         class="w-100 h-100 img-fluid object-fit-cover"
         alt="Hotel Lobby">

    <!-- Overlay gelap -->
    <div class="position-absolute top-0 start-0 w-100 h-100 bg-black" style="opacity: 0.5;"></div>
  </div>

  <div class="container h-100 d-flex flex-column justify-content-center align-items-center text-center position-relative" style="min-height: 100vh;">
    <h1 class="display-3 fw-bold text-light" style="font-size: 7rem; font-weight: 700;">Find Your Perfect Stay</h1>
    <p class="lead mb-4 text-light"  style="font-size: 1.5rem; font-weight: 400;">
      Experience luxury and comfort at Royale Maisoné. Book your dream<br>
      accommodation with us today.
    </p>
    <a href="#reservation" class="btn btn-warning btn-lg px-7 py-3 rounded-pill fw-semibold" style="background-color: #FF8000;">
      Book Now
    </a>
  </div>
</section>

<section class="px-0 py-5 m-0">
  <div class="container w-200">
    <!-- Title -->
    <div class="text-center mb-5">
      <h2 class="fw-semibold" style="font-size: 4rem;">Our Room Categories</h2>
      <p style="font-size: 1.5rem; font-weight: 500; opacity: 0.8;">
        Choose from our carefully curated selection of rooms designed to meet
        every traveler's needs and budget.
      </p>
    </div>

    <!-- Cards -->
    <div class="row g-4">
      <!-- Economy Room -->
      <div class="col-md-4">
        <div class="card h-100 shadow-sm border-0 rounded-4">
          <img src="{{ asset('images/economyclass.jpg') }}" class="card-img-top rounded-top-4" alt="Economy Room">
          <div class="card-body">
            <h5 class="card-title fw-bold text-dark">Economy Room</h5>
            <p class="card-text text-muted">
              Comfortable and affordable accommodation with essential amenities for budget-conscious travelers.
            </p>
            <div class="mb-3">
              <span class="badge bg-warning text-light">Free WiFi</span>
              <span class="badge bg-warning text-light">Air Conditioning</span>
              <span class="badge bg-warning text-light">Bathtub</span>
              <span class="badge bg-warning text-light">Daily Housekeeping</span>
            </div>
            <span class="fw-bold" style="font-size: 1rem;">Start From</span>
            <div class="d-flex justify-content-between">
              <span class="fw-bold text-success fs-5">$89<span class="fs-6">/night</span></span>
              <a href="#" class="btn btn-warning btn-sm fw-semibold rounded-pill">Book Now</a>
            </div>
          </div>
        </div>
      </div>

      <!-- Regular Room -->
      <div class="col-md-4">
        <div class="card h-100 shadow-sm border-0 rounded-4">
          <img src="{{ asset('images/regularclass.jpg') }}" class="card-img-top rounded-top-4" alt="Regular Room">
          <div class="card-body">
            <h5 class="card-title fw-bold" style="color: #000000;">Regular Room</h5>
            <p class="card-text text-muted">
              Well-appointed rooms with modern amenities and stylish decor for a comfortable stay.
            </p>
            <div class="mb-3">
              <span class="badge bg-warning text-light">Free WiFi</span>
              <span class="badge bg-warning text-light">Air Conditioning</span>
              <span class="badge bg-warning text-light">Mini Fridge</span>
              <span class="badge bg-warning text-light">Room Service</span>
              <span class="badge bg-warning text-light">Work Desk</span>
            </div>
            <span class="fw-bold" style="font-size: 1rem;">Start From</span>
            <div class="d-flex justify-content-between align-items-center">
              <span class="fw-bold text-success fs-5">$148<span class="fs-6">/night</span></span>
              <a href="#" class="btn btn-warning btn-sm fw-semibold rounded-pill">Book Now</a>
            </div>
          </div>
        </div>
      </div>

      <!-- VIP Suite -->
      <div class="col-md-4">
        <div class="card h-100 shadow-sm border-0 rounded-4">
          <img src="{{ asset('images/vipclass.jpg') }}" class="card-img-top rounded-top-4" alt="VIP Suite">
          <div class="card-body">
            <h5 class="card-title fw-bold" style="color: #000000;">VIP Suite</h5>
            <p class="card-text text-muted">
              Luxurious suite with premium amenities, separate living area, and exceptional service in Royale Maisoné.
            </p>
            <div class="mb-3">
              <span class="badge bg-warning text-light">Free WiFi</span>
              <span class="badge bg-warning text-light">Air Conditioning</span>
              <span class="badge bg-warning text-light">Premium Amenities</span>
              <span class="badge bg-warning text-light">Concierge Service</span>
              <span class="badge bg-warning text-light">Mini Bar</span>
            </div>
            <span class="fw-bold" style="font-size: 1rem;">Start From</span>
            <div class="d-flex justify-content-between align-items-center">
              <span class="fw-bold text-success fs-5">$298<span class="fs-6">/night</span></span>
              <a href="#" class="btn btn-warning btn-sm fw-semibold rounded-pill">Book Now</a>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<section class="py-5">
  <div class="container ">
    <h2 class="text-center fw-bold mb-3">Check Availability</h2>
    <p class="text-center text-muted mb-5">
      Find and book your perfect room for your desired dates.
    </p>

    <div class="card shadow-lg border-0 rounded-4 p-4">
      <div class="row g-4 align-items-center">

        <!-- Room Type -->
        <div class="col-md-3">
          <label class="form-label fw-semibold">Room Type</label>
          <select class="form-select shadow-sm rounded-3">
            <option>Economy</option>
            <option>Regular</option>
            <option>VIP Suite</option>
          </select>
        </div>

        <!-- Guest -->
        <div class="col-md-3">
          <label class="form-label fw-semibold">Guest</label>
          <select class="form-select shadow-sm rounded-3">
            <option>1 Guest</option>
            <option>2 Guests</option>
            <option>3 Guests</option>
            <option>4 Guests</option>
          </select>
        </div>

        <!-- Check-in Date -->
        <div class="col-md-3">
          <label class="form-label fw-semibold">Check-In Date</label>
          <input type="date" class="form-control shadow-sm rounded-3">
        </div>

        <!-- Check-out Date -->
        <div class="col-md-3">
          <label class="form-label fw-semibold">Check-Out Date</label>
          <input type="date" class="form-control shadow-sm rounded-3">
        </div>
      </div>

      <!-- Button -->
      <div class="text-center mt-4">
        <button class="btn btn-warning btn-lg px-5 rounded-pill shadow-sm fw-semibold btn-animate" style="background-color: #FF8000;">
          Search Available Rooms
        </button>
      </div>
    </div>
  </div>
</section>

<footer class="text-white pt-5" style="background-color: #141D2D;">
  <div class="container">
    <div class="row">

      <!-- Brand -->
      <div class="col-md-3 mb-4">
        <div class="d-flex gap-3">
          <img src="{{ asset('images/icon.png') }}" alt="Logo" width="auto" height="50" class="mb-3">
          <p class="text-white">
            Experience luxury and comfort at Royale Maisoné. Book your dream accommodation with us today.
          </p>
        </div>
        <!-- Social icons -->
        <div class="d-flex gap-3 fs-4 social-icons">
          <a href="#"><i class="fab fa-google" style="color: #CA9B59"></i></a>
          <a href="#"><i class="fab fa-facebook" style="color: #CA9B59"></i></a>
          <a href="#"><i class="fab fa-instagram" style="color: #CA9B59"></i></a>
          <a href="#"><i class="fab fa-twitter" style="color: #CA9B59"></i></a>
        </div>
      </div>

      <!-- Contact Info -->
      <div class="col-md-4 offset-md-4 mb-4">
        <h5 class="text-light fw-bold mb-3">Contact info</h5>
        <ul class="list-unstyled text-white-50">
          <li class="text-light mb-2"><i class="fas fa-map-marker-alt me-2 text-warning"></i> 123 Luxury Boulevard, Buitenzorg, NY 10001</li>
          <li class="text-light mb-2"><i class="fas fa-phone me-2 text-warning"></i> +1 (555) 123-4567</li>
          <li class="text-light"><i class="fas fa-envelope me-2 text-warning"></i> info@royalemaisone.com</li>
        </ul>
      </div>

    </div>

    <!-- Copyright -->
    <div class="text-center py-3 border-top border-secondary mt-3">
      <small class="text-white-50">© 2025 Royale Maisoné. All rights reserved.</small>
    </div>
  </div>
</footer>
@endsection
