---
name: local-dev-environment
description: "User's Windows machine has XAMPP 8.2 at C:\\xampp8.2 (PHP 8.2.12) with other projects in htdocs; no WP-CLI/Docker"
metadata:
  node_type: memory
  type: reference
  originSessionId: c067fb5d-d2c7-4b69-a102-821a0362df5e
  modified: 2026-11-14T16:13:14.578Z
---

- XAMPP at C:\xampp8.2: PHP 8.2.12 (mysqli, curl, gd, intl, mbstring, openssl, zip, exif — no imagick), MySQL at C:\xampp8.2\mysql\bin. Apache/MySQL were NOT running on 2026-11-14.
- htdocs already holds other user projects: fitness-git, profit-media — never touch them.
- Available: composer, node/npm, git. Not installed: WP-CLI, Docker, mysql on PATH.
- Proposed (unconfirmed) location for the perfume site: C:\xampp8.2\htdocs\perfume with its own database. See [[perfume-store-project]].
