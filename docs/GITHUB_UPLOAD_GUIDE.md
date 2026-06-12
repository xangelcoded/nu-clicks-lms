# NUCLICKS GitHub Upload Guide

## Purpose

This guide explains how to publish the NUCLICKS package to GitHub safely, so teammates and the client can clone it without leaking secrets or real learner data.

## Before Uploading

1. Run `php scripts/check.php` and confirm it passes.
2. Confirm there is no `.env` file in the project. Only `.env.example` belongs in the repository.
3. Confirm `.gitignore` is present and covers `.env`, uploads, and private backups.
4. Confirm no real learner names, scores, or contact details exist in any SQL file. Only the safe demo seed belongs in Git.
5. Confirm `database/backup/` contains only its `README.md`, never real backup dumps.

## First Upload Steps

1. Create a new GitHub repository (private is recommended until the client approves publishing).
2. In the project folder, initialize and push:

   ```bash
   git init
   git add .
   git commit -m "Initial client-ready NUCLICKS LMS handoff"
   git branch -M main
   git remote add origin https://github.com/YOUR_USERNAME/nu-clicks-lms.git
   git push -u origin main
   ```

3. Open the repository on GitHub and spot-check: `.env` must not appear, and `README.md` should render on the front page.

## Updating the Repository

1. Pull first: `git pull origin main`.
2. Make changes, then run `php scripts/check.php` again.
3. Commit with a clear message and push:

   ```bash
   git add .
   git commit -m "Describe the change"
   git push
   ```

## Inviting Teammates and the Client

1. Repository **Settings > Collaborators** to invite teammates with write access.
2. Give the client read access, or send a release ZIP from the repository.
3. Point new teammates to `TEAMMATE_README.md` and `docs/TEAM_COLLABORATION_GUIDE.md` first.

## Never Commit

- `.env` or any file with real passwords
- Real learner data or real partner contact data
- Private database backups
- Server credentials, hosting panel logins, or API keys
