# Architecture – Visitor Photo Slideshow

## Stack

- Core PHP 8.2+ (no PHP framework)
- MySQL/MariaDB with InnoDB
- PDO with native prepared statements
- HTML5, CSS3, Bootstrap 5 and vanilla JavaScript
- Apache/XAMPP, phpMyAdmin, Git and GitHub

## Layering

1. Presentation: visitor/admin PHP pages, Bootstrap templates and JavaScript.
2. Application: registration, recovery-code lookup, consent, uploads, image delivery and slideshow API.
3. Data: PDO and five `vps_` tables.
4. File storage: image files outside the public web root.

## Architecture diagram

```mermaid
flowchart TD
  V[Visitor Browser] --> P[PHP Pages]
  TV[TV / Computer] --> JS[Slideshow JavaScript]
  JS --> API[Slideshow JSON API]
  P --> APP[Core PHP Application Logic]
  API --> APP
  APP --> PDO[PDO]
  PDO --> DB[(MySQL)]
  APP --> FS[Protected Photo Storage]
  A[Administrator] --> ADM[Admin Pages]
  ADM --> APP
```

## Data model

- `vps_visitors`: visitor identity and recovery-code hash.
- `vps_consents`: consent history, purpose, policy version, grant/revoke timestamps.
- `vps_photos`: visitor, consent reference, file metadata, status and timestamps.
- `vps_admins`: administrator usernames and password hashes.
- `vps_settings`: slideshow duration and refresh settings.

Relationships:
- One visitor has many consent records.
- One visitor has many photos.
- Each photo references the consent record under which it was uploaded.
- Admin and settings tables are independent.

## Important workflows

### Registration and return
New registration creates a visitor and a random recovery code. Only its SHA-256 hash is stored. Returning visitors submit the code; the server hashes it and finds the visitor record.

### Upload and consent
The upload endpoint requires a CSRF token and explicit consent checkbox. Every file is independently checked for upload errors, size, extension, MIME type and image content. A random filename is created. Photo rows are committed in a PDO transaction. If the transaction fails, moved files are removed as compensating cleanup.

### Slideshow
The TV page periodically requests the JSON API. The API returns only active, undeleted photos linked to granted consent that has not been revoked. The image endpoint rechecks authorization before serving a file.

### Privacy
Consent withdrawal inserts a revocation record and hides currently active photos. A visitor can request removal of an individual photo. Admin can hide, restore or delete a photo.

## Security controls

- PDO prepared statements.
- HTML escaping with `htmlspecialchars`.
- CSRF tokens on state-changing forms.
- Session ID regeneration after authentication.
- Password hashes with `password_hash`.
- Random recovery codes with hashed storage.
- Fileinfo MIME detection and `getimagesize` verification.
- Random server-generated filenames.
- Upload storage outside web root.
- Controlled image delivery with access checks.
- Basic session-based rate limits for recovery and admin login.

## Concurrency

Each visitor upload is a separate HTTP request. Random filenames prevent collisions. Each request uses a database transaction for photo records. The slideshow reads only committed rows. Database rollback cannot undo file moves, so the application removes files moved by a failed request.

## Diagram and scope

The project uses simple PHP modules rather than a full MVC framework to remain understandable to a beginner and compatible with the selected Core PHP stack.
