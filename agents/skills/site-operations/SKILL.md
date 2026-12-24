---
name: site-operations
description: "Run the live site: red deploy, outage, missing inquiries or mails, stale live content, rollback, post-merge live check. Code changes go to the owning skill."
---

# Site Operations

Live state first, cause second. Most alarms in this repo were not outages.

```bash
python3 agents/skills/site-operations/scripts/live-state.py [/route/]
```

It reads only public endpoints and the GitHub API: deployed revision against
`main`, recent deploy runs, route health, mail provider, weekly inquiry test and
`llms.txt`. Add routes as arguments to check exactly the pages a merge touched.

By situation:
- Red deploy, wrong content, rollback → [deploy incidents](references/deploy-incidents.md)
- No inquiries, missing mail, spam suspicion → [inquiry incidents](references/inquiry-incidents.md)
- After a merge → the post-merge section of [deploy incidents](references/deploy-incidents.md)

Hard rules:
- A red run is a signal, not a verdict. Name the observed state (revision, HTTP
  status, time) before any action.
- Never revert, re-run a deploy, purge caches or send a test inquiry without the
  user's go-ahead. Reverts go through a PR; `main` accepts nothing else.
- "Merged", "deployed" and "seen live" are three separate claims. Report the one
  you observed.
- Never copy names, addresses or message text from CRM, mail or logs into the repo.

Deliver: state in one sentence, evidence, cause or the next check that would
isolate it, and the one action that needs a decision. List WordPress admin and
hosting steps separately.
