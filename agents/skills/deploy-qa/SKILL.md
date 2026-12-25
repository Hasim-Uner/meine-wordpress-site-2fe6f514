---
name: deploy-qa
description: "Check a finished change before release: run checks locally, explain red CI, registry changes, navigation migrations. Live incidents belong to site-operations."
---

# Deploy QA

Resources by task:
- Change a visitor can see or operate → [click check](references/click-check.md)
- General pre-deploy checks → `pre-deploy-smoke`
- Glossary/service-registry release → `registry-release-qa`
- Header/menu/navigation migration → `navigation-migration`

Release evidence comes from the final `npm run check` and any required live observations.

If the doctor rejects the toolchain (typical in cloud containers), the checks still
run. This installs the locked packages and runs the CI commands side by side, about
2.5 minutes for everything on four cores:

```bash
bash agents/skills/deploy-qa/scripts/local-check.sh [core|analysis|browser|all]
```

A red PR, branch or run reduces to its reasons with:

```bash
python3 agents/skills/deploy-qa/scripts/ci-failures.py <pr|branch|run-id>
```

Recurring causes and local-only findings:
[failure patterns](references/failure-patterns.md).

Hard rules:
- A failing deterministic gate blocks release.
- "Not runnable here" needs the command and its output. A version note from the
  doctor is not a reason to skip checks.
- Same cause red twice in CI: reproduce it locally before the next push.
- Do not change deploy workflow unless deploy behavior is explicitly in scope.
- Report manual WordPress/admin follow-ups separately from repo checks.

Deliverable: pass/fail release evidence and exact blockers, with what ran locally,
what only CI covered and what nobody has seen live yet.
