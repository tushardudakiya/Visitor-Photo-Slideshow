# Manual Test Plan

Run these tests in XAMPP after importing the SQL file and configuring `.env`. Record date, browser, result and evidence in `test_results.md`.

| ID | Test | Steps | Expected result |
|---|---|---|---|
| T01 | Registration | Register with a valid name. | Visitor record created and one-time recovery code shown. |
| T02 | Recovery code | Copy code, sign out/clear visitor session, submit code. | Correct visitor session restored. |
| T03 | Invalid recovery | Submit an invalid code repeatedly. | Generic error; rate limit eventually blocks attempts. |
| T04 | Valid photo | Upload a real JPG/PNG/WebP and grant consent. | File stored; photo record saved; success shown. |
| T05 | No consent | Submit upload without checking consent. | Upload rejected. |
| T06 | Invalid extension | Try a PDF renamed `.jpg`. | File rejected. |
| T07 | MIME mismatch | Rename PNG bytes to `.jpg`. | File rejected. |
| T08 | Oversized file | Upload file larger than configured maximum. | File rejected with size message. |
| T09 | Multi-file partial failure | Select one valid and one invalid image. | Valid image succeeds; invalid file error reported. |
| T10 | History | Open visitor history. | Only the signed-in visitor's photos appear. |
| T11 | Slideshow | Upload with consent and open TV page. | Photo appears automatically after API refresh. |
| T12 | Consent withdrawal | Withdraw consent and refresh TV API. | Visitor's photos are excluded. |
| T13 | Removal request | Request removal from history. | Photo status becomes deletion_requested. |
| T14 | Admin login | Create admin using CLI and sign in. | Admin dashboard opens. |
| T15 | Admin hide/restore | Hide then restore a photo while consent is valid. | Photo leaves and re-enters slideshow eligibility. |
| T16 | Admin delete | Delete a photo. | DB marks deleted and storage file is removed if accessible. |
| T17 | CSRF | Submit a state-changing form without a valid token. | Request rejected with HTTP 419. |
| T18 | SQL injection | Try SQL syntax in visitor name/recovery input. | Treated as data; no query manipulation. |
| T19 | XSS | Use HTML/script characters in visitor name. | Rendered as escaped text. |
| T20 | Concurrent upload | Upload from two browser sessions at the same time. | No filename collision; records remain associated with correct visitors. |
