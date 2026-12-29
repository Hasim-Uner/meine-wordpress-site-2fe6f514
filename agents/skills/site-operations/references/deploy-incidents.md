# Deploy incidents

`deploy.yml` uploads with rsync first and tests afterwards. A failed
`Live smoke test` step therefore means: **the new code is already live.**

## Red deploy

| Failed step | Meaning | Next |
| --- | --- | --- |
| `Live smoke test`, all routes with a curl error | The runner did not reach the site. Seen five times from 2026-12-19 to 2026-12-24, each time curl 92 on all eight routes | Read the `Diagnose:` line at the end of the smoke output: it says whether the site answered over HTTP/1.1. Then run `live-state.py`. If routes answer and the revision matches, close as a runner false alarm |
| `Live smoke test`, single routes with HTTP or H1/title/canonical findings | A real defect on those routes | Fix forward or propose a revert |
| Build, PHP syntax, SSH, rsync | Upload did not happen or stopped midway | Compare the live revision; a partial rsync needs a new deploy |
| `Verify production revision came through a merged PR` | Someone pushed to `main` directly | Stop and ask |

Consequences of a red smoke step even when the site is fine: the
`Trigger post-deploy WordPress cron` step is skipped. The next regular cron
request catches up; check it only if the merge depended on a sync.

`cancelled` runs during a series of merges are normal: the newest `main` wins.

## Wrong or old content after a deploy

1. Compare the live revision with `main`. It is the 12-digit suffix of `Version:`
   in the live `style.css`; the `.nexus-deploy-*` files answer 403 on purpose.
2. Revision current, content old: request the page with a throwaway query string.
   New content there means page cache. `inc/seitencache.php` purges it once per
   deploy; `live-state.py` shows the result. Otherwise purging is an admin step.
3. Still old: the text lives in the WordPress editor, or an article seed skipped
   an already published post. One-time migrations do not run twice; raise the
   version in the owning `inc/article-*.php` module or change the post in the editor.

## Rollback

Prefer fixing forward when the fix is small and understood. Otherwise prepare a
revert PR for the merge commit and let the checks run. State what a revert does not
undo: rows in the database, one-time migrations, seeded posts, sent mails and
sitemap or IndexNow submissions.

## Post-merge

Every PR that announces "nach dem Deploy prüfen" creates a debt; close it in the
same session when the deploy finishes, otherwise hand it over as an open point.

- `live-state.py /route-a/ /route-b/` for the touched routes.
- Redirects: status 301, one hop, final target 200, anchor exists.
- Prices, title, H1 and schema on the live page, uncached.
- 390 px and 1440 px in a browser for visual changes; a horizontal overflow after
  an animation only shows after it has finished.
- `docs/architecture/LIVE_STATUS.md`: replace the affected paragraph, never append.
