# NUCLICKS Database Folder

| File | Purpose |
|---|---|
| `nuclicks_schema.sql` | Schema only. Use for staging/production setup. |
| `nuclicks_seed_demo.sql` | Safe demo seed only. Use for local or staging demos. |
| `nuclicks_client_demo.sql` | Schema + safe demo data for client testing. |
| `nuclicks_production.sql` | Complete local XAMPP demo import. |
| `nuclicks_reset_local.sql` | Local reset helper only. Not for production. |
| `migrations/` | Migration-style SQL notes/files. |
| `backup/` | Backup instructions. Do not commit private backups. |

For production, import `nuclicks_schema.sql`, then create a secure first admin account. Do not use demo passwords or demo learner data for real deployment.
