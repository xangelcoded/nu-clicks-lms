# NUCLICKS Hugging Face Spaces Guide

## Important Limitation

Hugging Face Spaces can run the NUCLICKS Docker image as a temporary public demo, but it is not the recommended main production host. Spaces storage is ephemeral (uploads disappear on restart), free Spaces sleep when idle, and there is no built-in MySQL — the database must be hosted externally. Use Spaces only to show the app publicly for a short time.

## Requirements

- A Hugging Face account
- An externally hosted MySQL/MariaDB database that allows remote connections, with `database/nuclicks_client_demo.sql` imported for demo data

## Steps

1. Create a new Space and choose the **Docker** SDK with a blank template.
2. Upload the project files to the Space repository (or push with Git).
3. Spaces route traffic to an internal port (7860 by default). The included `Dockerfile` exposes port 80, so set the port in the Space `README.md` metadata:

   ```yaml
   ---
   title: NUCLICKS LMS Demo
   sdk: docker
   app_port: 80
   ---
   ```

4. In the Space **Settings > Variables and secrets**, add the environment values: `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL` (the Space URL), and the external `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` as secrets.
5. Wait for the build, then open the Space URL and log in with the demo accounts.

## Spaces Limitations

- Ephemeral filesystem: course images and submissions uploaded during the demo are lost when the Space restarts or rebuilds.
- Free Spaces sleep after inactivity; the first visit after idle is slow.
- Public Spaces are visible to anyone. Use only safe demo data, never real learner data.
- Outbound database connections depend on the external database allowing remote access.

## Recommendation

Use Hugging Face Spaces for a short-lived public demo only. For client testing and production, follow `docs/PHP_MYSQL_HOSTING_GUIDE.md` or `docs/RENDER_DEPLOYMENT_GUIDE.md`.
