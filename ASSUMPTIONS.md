# Assumptions and Design Decisions

The original assignment specifies visitor names and photos, automatic slideshow playback for a specific duration, returning visitor photos, and asks the developer to address identification, privacy/consent, file validation, upload limits and simultaneous uploads. The following details are not fixed by the assignment.

| ID | Assumption / decision | Reason and impact |
|---|---|---|
| A01 | Returning visitors use a unique recovery code, not a name alone. | Names are not unique; a code retrieves the correct visitor record. |
| A02 | Recovery code is randomly generated and shown once. | Reduces guessing and avoids storing the raw code. |
| A03 | Multiple photos can be selected in one request. | Practical interpretation of asking visitors for photos. |
| A04 | JPG, JPEG, PNG and WebP are accepted. | Common web image formats. |
| A05 | Maximum size is 5 MB per photo. | Initial documented limit; change only after adjusting PHP server limits. |
| A06 | Maximum is 10 files per request. | Bounds request size and processing work. |
| A07 | Slideshow duration defaults to 8 seconds. | Assignment asks for a specific duration but does not specify a value. |
| A08 | Slideshow refresh defaults to 10 seconds. | New photos become eligible without a full page reload. |
| A09 | Consent is required before public display. | Assignment explicitly raises public-photo privacy and consent. |
| A10 | Consent is recorded with purpose and policy version. | Provides an auditable record of permission. |
| A11 | Consent withdrawal hides photos from future slideshow responses. | Provides a practical opt-out mechanism. |
| A12 | Photo files are stored outside the public web root. | Reduces direct unauthorized file access. |
| A13 | Original filename is metadata only; storage names are random. | Prevents collisions and path manipulation. |
| A14 | Upload validation uses extension, MIME and image-content checks. | A filename alone does not prove file content. |
| A15 | Valid files in a multi-file request may succeed when another file fails. | Partial failure is reported per file. |
| A16 | Database records are committed in a transaction; filesystem files are compensated on DB failure. | A DB transaction cannot roll back filesystem operations. |
| A17 | Photos with consent become active immediately after upload; admin can hide or delete them. | The assignment says the slideshow plays as soon as upload completes. A mandatory moderation queue would delay that behavior. |
| A18 | Old and new eligible photos are shown in upload order, oldest first. | Provides predictable slideshow ordering. |
| A19 | Admin account is created manually using a CLI script. | Avoids shipping a known default password. |
| A20 | Removal requests are recorded for admin action; withdrawal immediately hides photos. | Separates stopping display from permanent deletion. |
| A21 | MySQL/MariaDB InnoDB is used. | Supports foreign keys and transactions. |
| A22 | The application is developed locally with XAMPP first. | Matches the selected technology stack. |
| A23 | Bootstrap is loaded from a CDN in this starter. | Keeps the repository small; local hosting can be added for offline operation. |
| A24 | No public deployment URL is supplied. | No deployment has been performed or verified. |

## Scope limitations

This project is an educational starter implementation, not a legal compliance certification or production security audit. Public deployment requires HTTPS, hardened server configuration, backups, retention policy, monitoring, and review of the applicable privacy law and consent wording.
