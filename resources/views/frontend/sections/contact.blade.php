<section class="section alt">
  <div class="container">
    <div class="section-header">
      <span class="section-label">{{ $section->subtitle }}</span>
      <h2 class="section-title">{{ $section->title }}</h2>
    </div>

    @if(session('form_status') === 'ok')
      <div class="alert alert-success">{{ session('form_message') }}</div>
    @elseif($errors->any())
      <div class="alert alert-error">Please fill in your name, a valid email, and a message.</div>
    @endif

    <div class="contact-wrap">
      <div class="contact-info-card">
        <h3>Reach Us</h3>
        <ul>
          <li>{!! \App\Support\IconLibrary::svg('pin', 20) !!} {{ $settings['address'] ?? '' }}</li>
          <li>{!! \App\Support\IconLibrary::svg('mail', 20) !!} {{ $settings['email'] ?? '' }}</li>
          <li>{!! \App\Support\IconLibrary::svg('phone', 20) !!} {{ $settings['phone'] ?? '' }}</li>
          <li>{!! \App\Support\IconLibrary::svg('globe', 20) !!} {{ $settings['website'] ?? '' }}</li>
        </ul>
      </div>

      <form class="contact-form" method="post" action="{{ route('contact.store') }}">
        @csrf
        <div class="form-group">
          <label for="name">Full Name</label>
          <input type="text" id="name" name="name" value="{{ old('name') }}" required>
        </div>
        <div class="form-group">
          <label for="email">Email Address</label>
          <input type="email" id="email" name="email" value="{{ old('email') }}" required>
        </div>
        <div class="form-group">
          <label for="subject">Subject</label>
          <input type="text" id="subject" name="subject" value="{{ old('subject') }}">
        </div>
        <div class="form-group">
          <label for="message">Message</label>
          <textarea id="message" name="message" rows="5" required>{{ old('message') }}</textarea>
        </div>
        <button type="submit" class="btn" style="width:100%;justify-content:center;">Send Message</button>
      </form>
    </div>
  </div>
</section>
