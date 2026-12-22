# Public submission security

Configuration is in `config/public_submissions.php`. No credentials belong in this file.

## Limits

Each form has independent counters. All POST attempts count, including invalid requests.

| Identity | Minute | Hour | Day |
| --- | ---: | ---: | ---: |
| IP address | 10 | 60 | 300 |
| Normalised email address | 5 | 15 | 50 |

These are rolling expiry windows starting at the first attempt, not calendar hours/days. Laravel returns HTTP 429 and Retry-After when a limit is reached. Keep the existing user-facing error handling.

Use a persistent application cache shared by all web workers/servers. An array cache cannot enforce limits across requests. Configure trusted proxies correctly so the application sees the real visitor IP; never trust arbitrary forwarded headers. Shared networks and unverified email ownership make these abuse controls imperfect.

## Duplicate receipts

Matching validated content within ten minutes reuses the original submission reference and notification status without sending mail again. Fingerprints include the form, consent text, normalised field values and attachment content hashes. Supporting attachment order is ignored. Only a keyed fingerprint, form key, record ID and expiry are stored in the receipt table. Attachments are not stored.

Expired receipts are renewed or removed in bounded batches during normal submission processing. No scheduler is needed. Expired receipts may remain while there is no traffic. Original persisted submission tokens retain their existing idempotency behaviour. Content matching is deliberately exact after basic whitespace, line-ending and email normalisation; it is not semantic spam detection.

## Attachments

Keep the existing PDF, DOC, DOCX, JPG, JPEG, PNG and WebP formats, 2 MB per file and five-supporting-document limit. Server checks include file extensions, actual MIME/signatures, image type, dimensions and pixel-count bounds, and DOCX XML/package validation. DOCX limits are 1,000 entries, 25 MB expanded bytes and 4 MB main document XML. Encrypted packages, malformed XML, document types and VBA project entries are rejected.

Enable PHP Fileinfo, ZIP and DOM in the web runtime. GD is not required. Image metadata is checked with PHP's built-in `getimagesize()`, without full image decoding or a decoded-memory estimate. The configured image limits remain 8,000 pixels per side and 24 megapixels. No image rewriting occurs, so email attachments retain their bytes. Metadata validation does not guarantee that the entire image can be decoded.

Allow at least six uploaded files and a POST body comfortably above 12 MB plus multipart overhead. Use a private PHP upload temporary directory outside the web root with restrictive permissions. Normal completion and mail failures attempt immediate deletion. Failed deletion logs `Submission temporary upload cleanup failed.` without filenames, paths or submitted content. Configure hosting log alerts for this event and investigate OS permissions/disk problems. PHP/OS temporary-file lifecycle remains necessary after abrupt worker termination.

File structure validation is not malware scanning. PDF/DOC active content and sophisticated malicious files may still pass. Recipients must treat attachments as untrusted and use their email/endpoint protection. No scanner, permanent attachment storage or automatic email resending is introduced.

## Incomplete notifications

Opening an admin submission listing checks its module for notification attempts still marked processing after five minutes. Scans are limited to once a minute and warnings for a given reference to once an hour using the application cache. Logs contain only the form, reference and elapsed minutes.

For a manual check, run `php artisan submissions:check-notifications`. It checks all five modules, reports stale attempts and logs warnings without resending email or changing records. No scheduler is registered. With no admin visits or manual checks, stale attempts will not be discovered until the next check. Configure production log monitoring and restrict log access/retention. SMTP acceptance still does not prove inbox delivery.

## Deployment

Apply only `2026_12_24_000001_create_submission_content_receipts_table.php`; no seeders are required. Existing submission/CMS tables are not altered. Use HTTPS, accurate server time and the existing UTC database connection. Retain the existing stable application key, CSRF/session settings, honeypot and authenticated TLS SMTP configuration. After deploying changed configuration, rebuild the normal production configuration cache using the hosting deployment process.
