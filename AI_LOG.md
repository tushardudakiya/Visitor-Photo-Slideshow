# AI Interaction Log

These entries describe actual interactions in this project conversation. Add future entries as development continues.

| # | Date | Prompt / interaction | Outcome | Verification / correction |
|---|---|---|---|---|
| 1 | 2026-11-30 | Analyze the original Visitor Photo Slideshow assignment and separate requirements from assumptions. | Produced requirement blueprint. | Compared against the uploaded assignment image. |
| 2 | 2026-11-30 | Review Core PHP + MySQL code carefully, identify errors/security issues, provide complete corrected files and tests. | Established the code-review standard. | No source code was attached at that point. |
| 3 | 2026-11-30 | Approve Phase 1 blueprint and start Phase 2. | Proceeded to architecture planning. | Checked architecture against selected stack and assignment. |
| 4 | 2026-11-30 | Prepare the Core PHP + MySQL technology stack and application architecture. | Defined layers, modules, slideshow API and security design. | Reviewed module responsibilities. |
| 5 | 2026-11-30 | Review code carefully and do not claim untested code is error-free. | Reaffirmed review and test requirements. | No pre-existing project source files were available. |
| 6 | 2026-11-30 | Provide the complete final project as a ZIP including PHP, SQL, assets and documentation, tested before packaging. | Generated the educational starter project and package. | PHP/JS syntax and HTTP smoke tests passed; MySQL integration remains untested because no PDO driver/MySQL server is available in the packaging environment. |

## Genuine AI mistakes found and corrected

### Mistake 1 – Slideshow skipped its first image on initial load
- **AI-generated issue:** The initial JavaScript called `showNext()` inside `refresh()` and again in the promise continuation.
- **How noticed:** Code review showed that a successful first fetch could advance the index twice, skipping the first photo.
- **Correction:** Removed the second call and let `refresh()` own initial rendering.
- **Verification:** `node --check assets/js/slideshow.js` passed. Browser playback still needs local end-to-end testing.

### Mistake 2 – Later consent withdrawal was not checked by every public image path
- **AI-generated issue:** The first image endpoint checked only the consent row attached to a photo; an admin restore could potentially reactivate a photo whose visitor had later withdrawn consent.
- **How noticed:** Security review compared the slideshow API, image endpoint and admin restore query and found inconsistent authorization checks.
- **Correction:** Added a later-revocation check to public image delivery and prevented restoring photos covered by a later revocation.
- **Verification:** PHP syntax lint passed. MySQL integration and direct-image authorization tests must still be run in XAMPP.
