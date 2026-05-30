# NUCLICKS QA Checklist

## Project Cleanup

- [ ] No unnecessary files
- [ ] No old ZIP files
- [ ] No debug output
- [ ] No real `.env`
- [ ] `.env.example` exists
- [ ] `.gitignore` exists
- [ ] README updated
- [ ] Docs complete

## Database

- [ ] Schema imports with no errors
- [ ] Client demo import works
- [ ] No foreign-key errors
- [ ] Demo accounts work
- [ ] Registration codes work
- [ ] 100 pre-test items exist
- [ ] 100 post-test items exist
- [ ] Course images are valid
- [ ] Website changes save to database
- [ ] Real data is not committed

## Backend

- [ ] Login works
- [ ] Logout works
- [ ] Role access works
- [ ] Forms save
- [ ] Edit works
- [ ] Archive/delete works
- [ ] Uploads validate
- [ ] CSRF works
- [ ] Errors are user-friendly
- [ ] Debug mode is off for staging/production

## UI/UX

- [ ] Homepage works
- [ ] Campus background works
- [ ] Course images show
- [ ] Dashboards are consistent
- [ ] No developer words in normal user interface
- [ ] No broken buttons
- [ ] No inaccessible faculty buttons
- [ ] No horizontal scrollbar on normal desktop
- [ ] No fields extending outside cards
- [ ] Mobile responsive

## Client Testing

- [ ] Demo/staging URL works
- [ ] Demo accounts work
- [ ] Testing flow is documented
- [ ] Feedback checklist exists
- [ ] Known limitations listed
- [ ] Client-facing pages do not reveal developer notes

## Deployment

- [ ] Production database guide exists
- [ ] PHP/MySQL hosting guide exists
- [ ] Render guide exists for optional Docker deployment
- [ ] Netlify frontend guide exists
- [ ] Hugging Face demo guide exists only as optional guidance
- [ ] Backup/restore documented
- [ ] `APP_DEBUG=false` explained
- [ ] HTTPS requirement explained

## GitHub

- [ ] Repository created
- [ ] `main` branch pushed
- [ ] Docs included
- [ ] `.env` not uploaded
- [ ] Backups not uploaded
- [ ] Real learner data not uploaded
- [ ] Branch workflow explained
