# M1 local acceptance record

14 December 2026 · Chromium on Windows · WordPress 7.2 · PHP 8.3.37 · MariaDB 10.11 · Apache.

| Check | Result |
| --- | --- |
| Compose startup and second setup | Three healthy services. Existing installation preserved |
| WordPress login | Administrator reached the dashboard after credential rotation |
| Local mail | A test message was captured by Mailpit after setting a valid local sender |
| PHP | Lint passed across 24 theme PHP files |
| Asset build | Home and shared site ES modules built with local pinned libraries and preserved notices |
| Desktop and tablet | At 1920×1080, 1440×900, 1366×768, 1024×768 and 768×1024 the reduced-motion hero difference rounded to 0.00% at the test threshold |
| Phones | At 390×844 and 360×800 differences measured 12.82% and 16.94%. The reference header clips actions. The port uses a compact accessible menu, mobile poster and adjusted spacing |
| Internationalization | Server-rendered English and Arabic previews tested at all seven sizes |
| Interaction | Native menu, Escape, focus return, track transfer, WhatsApp preferences, next reflection and guided response passed |
| Motion | Desktop video, dust, pinning, navigation transitions, marquee pause, switching to reduced motion, Arabic phone poster and no-script preloader fallback passed |
| Fallback pages | 404 returned the expected status and heading |

Run `npm.cmd test` against the local site. The screenshot metric counts pixels whose summed absolute RGB difference exceeds 45. It covers the first viewport with reduced motion. It does not certify whole-page frame parity, cross-browser behavior, assistive technology compatibility or editorial accuracy. Normal-motion screenshots are captured at selected points. Check Safari, Firefox, real mobile devices, text enlargement, keyboard order and approved Arabic copy before release.

Initial WP-CLI setup warned about rewrite regeneration and a missing HTTP host. Two early preview requests occurred before the integration stylesheet was written. The completed site served the stylesheet and the tested page routes. No additional PHP log entries appeared during the completed browser run. The local password was regenerated because the setup prompt echoed its first value. Setup now suppresses that output.

M2 owns persistent trial submission, editable academy data and localized page mapping. Do not treat these M1 checks as production sign-off.
