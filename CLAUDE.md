# Natrul / Montado WordPress Theme

This is the Montado cork flooring theme for **montado.co.uk**, live and deployed instantly from this repo.

## Deploy pipeline — DO NOT use zips or manual cPanel uploads

Pushing to `main` on GitHub (`natrulworld-cell/Montado-theme`, public repo) triggers an **instant webhook deploy**:

1. GitHub sends a push webhook to `https://montado.co.uk/deploy.php` on the live server
2. That script runs `git reset --hard origin/main` in the server's repo checkout, copies the files into the live theme folder, and purges the LiteSpeed cache
3. Live within seconds — no manual steps

**To ship a change: edit files here, commit, push to `main`. That's it.**

### Infrastructure facts
- Host: `web4.bhx.cloudplatform.net`, cPanel user `natrulco`, SSH port 22
- Server repo checkout: `/home/natrulco/repositories/Montado-theme`
- Live theme folder: `/home/natrulco/montado.co.uk/wp-content/themes/natrul`
- Webhook script: `/home/natrulco/montado.co.uk/deploy.php`
- Deploy log: `/home/natrulco/deploy.log` (tail this to debug a deploy)
- Cache purge: `wp litespeed-purge all` (LiteSpeed Cache plugin is active on this site)
- Deploy SSH key: `C:\Users\Anima\Downloads\Montado-theme\deploy-key\montado_deploy` (private, gitignored — never commit it)
- Webhook secret: `C:\Users\Anima\Downloads\Montado-theme\deploy-key\webhook_secret.txt` (private, gitignored — never commit it)

### Known issue: GitHub Actions is blocked on this account
`natrulworld-cell` is a new/unverified GitHub account, so GitHub Actions silently never dispatches runs (registers workflows but zero executions — an anti-abuse hold, not a config error). That's why deploy uses a direct server-side PHP webhook instead of Actions. Also: webhook *deliveries* are occasionally throttled/dropped by GitHub on this account — if a push doesn't go live within ~30s, force it by SSHing in and running the deploy commands manually (see deploy.php for the exact git+cp+purge sequence), or redeliver the webhook via `gh api -X POST repos/natrulworld-cell/Montado-theme/hooks/<id>/deliveries/<id>/attempts`. The permanent fix is verifying the GitHub account (payment method / email verification).

### Fallback (manual, if the webhook is ever broken)
cPanel → Git Version Control → Montado-theme → "Update from Remote" then "Deploy HEAD Commit" (uses `.cpanel.yml` in this repo). This is the pre-webhook method, kept as a backup only.

### Hard rule — never leak secrets
Never run `git add <directory>` on anything that might contain `.txt`/`.key`/`*secret*` files — add files by name. A webhook secret was accidentally committed to the public `wildmint-build` repo this way once; it was caught and rotated, but don't repeat it. Check `git status` before committing.
