@extends('layouts.admin')

@section('title', 'Site Settings')

@section('content')

<div class="panel" style="padding:0;overflow:hidden;">

  <div class="settings-tabs" role="tablist">
    <button type="button" class="settings-tab active" data-tab="brand" role="tab" aria-selected="true">Brand &amp; Identity</button>
    <button type="button" class="settings-tab" data-tab="colors" role="tab" aria-selected="false">Brand Colors</button>
    <button type="button" class="settings-tab" data-tab="contact" role="tab" aria-selected="false">Contact Info</button>
    <button type="button" class="settings-tab" data-tab="social" role="tab" aria-selected="false">Social Links</button>
    <button type="button" class="settings-tab" data-tab="password" role="tab" aria-selected="false">Password</button>
  </div>

  <form method="post" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data">
    @csrf @method('PUT')

    <div class="settings-panel" data-panel="brand">
      <div class="form-row">
        <div class="form-group">
          <label>Site Name</label>
          <input type="text" name="site_name" value="{{ old('site_name', $settings['site_name'] ?? '') }}">
        </div>
        <div class="form-group">
          <label>Tagline</label>
          <input type="text" name="tagline" value="{{ old('tagline', $settings['tagline'] ?? '') }}">
        </div>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label>Sub-tagline</label>
          <input type="text" name="sub_tagline" value="{{ old('sub_tagline', $settings['sub_tagline'] ?? '') }}">
        </div>
        <div class="form-group">
          <label>Organisation Status</label>
          <input type="text" name="org_status" value="{{ old('org_status', $settings['org_status'] ?? '') }}">
        </div>
      </div>

      <div class="form-group">
        <label>Logo</label>

        @if(!is_dir(public_path('storage')))
          <div class="alert alert-error" style="font-size:12.5px;padding:10px 14px;">
            Public storage link is missing, so the logo can't be previewed or served.
            Run <code>php artisan storage:link</code>, then refresh this page.
          </div>
        @endif

        @if(!empty($settings['logo_path'] ?? null))
          @php
            // Normalize the stored path so it always resolves to /storage/... on
            // disk, regardless of whether "storage/" was already included when saved.
            $logoRelative = ltrim(str_replace('storage/', '', $settings['logo_path']), '/');
            $logoUrl = asset('storage/'.$logoRelative);
          @endphp
          <div class="logo-preview">
            <img
              src="{{ $logoUrl }}"
              alt="Current logo"
              onerror="this.closest('.logo-preview').classList.add('logo-preview-broken'); this.remove();"
            >
            <div class="logo-preview-fallback">
              <i class="fas fa-image"></i>
              <span>No preview</span>
            </div>
          </div>
        @endif

        <input type="file" name="logo" accept=".jpg,.jpeg,.png,.svg,.webp">
      </div>

      <div class="form-group">
        <label>Footer Text</label>
        <input type="text" name="footer_text" value="{{ old('footer_text', $settings['footer_text'] ?? '') }}">
      </div>
    </div>

    <div class="settings-panel" data-panel="colors" hidden>
      <div class="form-row">
        <div class="form-group">
          <label>Primary (Navy)</label>
          <input type="color" name="color_primary" value="{{ old('color_primary', $settings['color_primary'] ?? '#0F2A44') }}">
        </div>
        <div class="form-group">
          <label>Secondary (Teal)</label>
          <input type="color" name="color_secondary" value="{{ old('color_secondary', $settings['color_secondary'] ?? '#1E8A8A') }}">
        </div>
      </div>
      <div class="form-group" style="max-width:260px;">
        <label>Accent (Gold)</label>
        <input type="color" name="color_accent" value="{{ old('color_accent', $settings['color_accent'] ?? '#E7A93B') }}">
      </div>
      <p style="color:var(--muted);font-size:12.5px;">Note: color values are saved for reference; to apply them site-wide update the CSS variables in <code>public/css/site.css</code>.</p>
    </div>

    <div class="settings-panel" data-panel="contact" hidden>
      <div class="form-row">
        <div class="form-group">
          <label>Address</label>
          <input type="text" name="address" value="{{ old('address', $settings['address'] ?? '') }}">
        </div>
        <div class="form-group">
          <label>Email</label>
          <input type="email" name="email" value="{{ old('email', $settings['email'] ?? '') }}">
        </div>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label>Phone</label>
          <input type="text" name="phone" value="{{ old('phone', $settings['phone'] ?? '') }}">
        </div>
        <div class="form-group">
          <label>Website</label>
          <input type="text" name="website" value="{{ old('website', $settings['website'] ?? '') }}">
        </div>
      </div>
    </div>

    <div class="settings-panel" data-panel="social" hidden>
      <div class="form-row">
        <div class="form-group">
          <label>Facebook URL</label>
          <input type="url" name="facebook_url" value="{{ old('facebook_url', $settings['facebook_url'] ?? '') }}">
        </div>
        <div class="form-group">
          <label>Twitter / X URL</label>
          <input type="url" name="twitter_url" value="{{ old('twitter_url', $settings['twitter_url'] ?? '') }}">
        </div>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label>LinkedIn URL</label>
          <input type="url" name="linkedin_url" value="{{ old('linkedin_url', $settings['linkedin_url'] ?? '') }}">
        </div>
        <div class="form-group">
          <label>Instagram URL</label>
          <input type="url" name="instagram_url" value="{{ old('instagram_url', $settings['instagram_url'] ?? '') }}">
        </div>
      </div>
    </div>

    <div class="settings-panel-footer" data-panel-footer="brand colors contact social">
      <button type="submit" class="btn-primary">Save Settings</button>
    </div>
  </form>

  <div class="settings-panel" data-panel="password" hidden>
    <form method="post" action="{{ route('admin.settings.password') }}" style="max-width:420px;">
      @csrf @method('PUT')
      <div class="form-group">
        <label>Current Password</label>
        <input type="password" name="current_password" required>
      </div>
      <div class="form-group">
        <label>New Password</label>
        <input type="password" name="new_password" required minlength="8">
      </div>
      <div class="form-group">
        <label>Confirm New Password</label>
        <input type="password" name="new_password_confirmation" required minlength="8">
      </div>
      <button type="submit" class="btn-primary">Update Password</button>
    </form>
  </div>

</div>

<style>
  .settings-tabs {
    display: flex; flex-wrap: wrap; gap: 2px; background: #eef1f4;
    padding: 6px; border-bottom: 1px solid var(--border);
  }
  .settings-tab {
    border: none; background: transparent; padding: 10px 18px; font-size: 13.5px;
    font-weight: 600; color: var(--muted); cursor: pointer; border-radius: 8px;
  }
  .settings-tab:hover { background: rgba(0,0,0,.04); color: var(--navy); }
  .settings-tab.active { background: #fff; color: var(--navy); box-shadow: var(--shadow); }
  .settings-panel { padding: 26px; }
  .settings-panel-footer { padding: 0 26px 26px; }

  .logo-preview {
    position: relative; display: inline-flex; align-items: center; justify-content: center;
    height: 56px; min-width: 120px; background: #eef1f4; border-radius: 8px;
    margin-bottom: 10px; overflow: hidden; padding: 0 14px;
  }
  .logo-preview img { max-height: 40px; max-width: 200px; display: block; }
  .logo-preview-fallback {
    display: none; flex-direction: column; align-items: center; justify-content: center;
    color: var(--muted); font-size: 11px; gap: 3px;
  }
  .logo-preview-fallback i { font-size: 18px; }
  .logo-preview-broken { padding: 10px 16px; }
  .logo-preview-broken .logo-preview-fallback { display: flex; }
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
  var tabs = document.querySelectorAll('.settings-tab');
  var panels = document.querySelectorAll('.settings-panel');
  var footer = document.querySelector('.settings-panel-footer');

  tabs.forEach(function (tab) {
    tab.addEventListener('click', function () {
      var target = tab.getAttribute('data-tab');

      tabs.forEach(function (t) {
        t.classList.toggle('active', t === tab);
        t.setAttribute('aria-selected', t === tab ? 'true' : 'false');
      });

      panels.forEach(function (p) {
        p.hidden = p.getAttribute('data-panel') !== target;
      });

      // The "Save Settings" button belongs to the main form and should only
      // show while one of its own tabs (brand/colors/contact/social) is active.
      if (footer) {
        var footerTabs = footer.getAttribute('data-panel-footer').split(' ');
        footer.hidden = footerTabs.indexOf(target) === -1;
      }
    });
  });
});
</script>

@endsection