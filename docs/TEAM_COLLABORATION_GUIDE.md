# NUCLICKS Team Collaboration Guide

## Branches

| Branch | Purpose |
|---|---|
| `main` | Stable client-ready version |
| `dev` | Integration branch |
| `ui-polish` | UI/UX improvements |
| `backend-db` | Backend and database improvements |
| `content-assets` | Course content and image updates |
| `qa-docs` | Testing and documentation |
| `deployment` | Hosting and environment config |
| `client-feedback` | Client testing fixes |

## Workflow

1. Pull latest changes.
2. Create a feature branch.
3. Work on one feature only.
4. Test locally or in staging.
5. Update docs if needed.
6. Commit with a clear message.
7. Push branch.
8. Open pull request.
9. Another teammate reviews it.
10. Merge only after testing.

## Commands

```bash
git checkout main
git pull origin main
git checkout -b feature/course-image-manager
```

After editing:

```bash
git status
git add .
git commit -m "Improve course image manager"
git push -u origin feature/course-image-manager
```

## Pull Request Rules

- Explain what changed.
- Include screenshots if UI changed.
- Mention database changes if any.
- Mention files edited.
- Mention test results.
- Do not merge broken code.
- Do not commit `.env`.
- Do not commit private backups.
- Do not commit real user data.
- Do not change schema without updating database docs.
- Do not change routes without testing role access.
