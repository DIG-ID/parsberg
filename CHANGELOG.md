# Changelog

All notable changes to this theme are documented in this file.
The format follows [Keep a Changelog](https://keepachangelog.com/en/1.1.0/)
and this project adheres to [Semantic Versioning](https://semver.org/).

This changelog starts at 1.1.0; earlier history is in the git log.

## [1.1.0] — 2026-12-02

### Added
- Click-to-load placeholder for the Google Map on the contact page ("Karte laden"), in the site's style. The map loads automatically when the visitor has given Cookiebot marketing consent.
- Notice in the contact form when Google reCAPTCHA has no consent, with a button to open the Cookiebot settings.

### Changed
- Montserrat is now self-hosted in the theme (`assets/fonts/montserrat`); no font requests to Google servers on the site or the login page (GDPR).
- Google reCAPTCHA (Contact Form 7) loads only on pages with a form and only after Cookiebot marketing consent; the token is added on submit.
- Google Maps API is no longer loaded on page load.
- Pinned `webpack` to `~5.98.0` so the Laravel Mix build works on a clean install.

### Fixed
- Font preload pointed to Google and its `function_exists()` check used the wrong function name.
- Map section on the contact page was closed with `</div>` instead of `</section>`.

### Removed
- Google Fonts `@import` from the login page stylesheet and the `preconnect` to `fonts.gstatic.com`.
