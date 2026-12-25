# BJJ Academy Manager — Whitelabel (MIT)

A self-contained, zero-dependency PHP 8.1+ & SQLite web application for managing a **Brazilian Jiu-Jitsu (Gi & No-Gi)** academy's positional curriculum, belt & stripe progression, tablet kiosk attendance, sparring/competition logs, certificates, and optional Dolibarr store.

Part of the **DoGymPortal** sovereign martial arts portal ecosystem, released under the **MIT License**.

## Quick Start (Local)
```bash
./run-local.sh
```
Then visit `http://localhost:8080/portal/setup` to create the Head Coach account.

## Exporting & Importing Data (Governing Body / Federation Sync)

All academy records are stored in a standard SQLite database (`portal/data/bjj.sqlite`). You can export or import CSVs directly using the `sqlite3` CLI (or download a full database snapshot from **Admin → Club Settings & Updates**):

```bash
# 1. Always back up first
sqlite3 portal/data/bjj.sqlite ".backup 'backups/pre-sync.sqlite'"

# 2. Export members, belt certifications, or competition/spar records to CSV
sqlite3 -header -csv portal/data/bjj.sqlite "SELECT id, name, email, belt_rank, created_at FROM users;" > members.csv
sqlite3 -header -csv portal/data/bjj.sqlite "SELECT * FROM grade_certifications;" > promotions.csv
sqlite3 -header -csv portal/data/bjj.sqlite "SELECT * FROM fight_records;" > matches.csv

# 3. Import an IBJJF / federation CSV into a staging table for reconciliation
sqlite3 portal/data/bjj.sqlite ".mode csv" ".import federation_roster.csv staging_federation"
```

## Optional Local Sample Data (Testing & Review)

To populate your local gitignored SQLite database with sample Admin/Instructor and Member accounts, grading progress, training logs, bout records, and journal entries:

```bash
php seed-dev.php
./run-local.sh
```

> `seed-dev.php` is CLI-only (it returns `403 Forbidden` over HTTP) and writes only to the gitignored `portal/data/*.sqlite` file.

## Linking Technique Videos in the Portal

1. **Local MP4 / WebM Videos (Self-Hosted):** Drop `.mp4` or `.webm` files into `portal/videos/` (gitignored). They are automatically listed and streamed in **Video Vault** (`/portal/videos`) with HTTP byte-range seek support.
2. **YouTube Technique Demonstrations:** Add or embed your club's or governing body's YouTube links in `portal/app/views/video.php` (Video Vault) or `portal/app/views/grade.php` (per-grade sidebar links).
