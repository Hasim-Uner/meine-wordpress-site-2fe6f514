# Shared checks

`npm run check` is the common entrypoint for Codex, Claude Code and repository
work. CI calls the same Python runner directly so documentation checks do not
need Node dependencies. The runner never installs dependencies or deploys.

```bash
npm run check -- --plan
npm run check
npm run check -- --full
npm run check -- --base origin/main
```

Locally, the default comparison is the merge base with `origin/main`, including
committed branch changes, staged files, unstaged files and untracked files that
Git does not ignore. Renames inspect both paths. Explicit `--base SHA --head SHA`
is for a clean checkout of that head, as in CI; invalid/missing base history
forces full validation. Fetch before comparing with an outdated remote ref.

| Changes | Checks | Automatic deploy after successful main CI |
| --- | --- | --- |
| Documentation, draft content, research data | Architecture, PHP syntax, skill contracts, selector regressions, canon/E3 and German copy guards | No |
| Agent contracts, skill sources/discovery | Baseline plus all skill suites | No |
| Theme, tooling, dependencies, workflows, unknown paths | All existing runtime, browser, PHP-analysis and build gates | Yes |

Independent checks run in parallel, up to four at a time. Browser suites, PHPStan and
the build header check follow one by one. A failure prints the last 60 log lines and
the log path locally, the full log in CI. A new check that needs another check's
output or asserts on timing belongs in `EXCLUSIVE`.

Unknown paths include `.claude/agents/`, `.codex/` and `scripts/`: one such file turns a
skill change into a full check and a production deploy. Look at `-- --plan` before the push.

The exact allowlist and check catalog live in `scripts/check.py`. Do not add a
lightweight exemption without checking consumers and adding a regression case.
An explicit `--full` broadens validation without making a docs-only diff deployable.
CI manual runs force full validation and do not deploy through the CI workflow.
Main runs do not cancel each other. Inside the existing production lock, an
automatic release checks freshly fetched `main`: a docs/skills successor may
proceed, a newer runtime revision supersedes the older release. Explicit manual
deployments and rollbacks keep their selected ref.

All profiles require Python >= 3.8, Git, Bash, ripgrep and the PHP version pinned
in `.toolchain.json`. Full checks also require the pinned Node/npm/Composer,
locked dependencies and a browser. The runner selects project-local tools and
runs the environment doctor before starting checks; `--plan` remains independent
of PHP/Node. Use `python3 scripts/toolchain.py setup` for setup, `npm run doctor`
for diagnostics and `python3 scripts/toolchain.py exec COMMAND` for individual
commands. See `docs/development/TOOLCHAIN.md` for prerequisites and browser limits.
In a container without the pinned toolchain the doctor fails although the checks run.
`bash agents/skills/deploy-qa/scripts/local-check.sh` skips the doctor, installs the locked
packages and runs core, analysis and browser checks side by side. Name the deviating PHP
version in the report. CI installs Node/browser/Composer dependencies only for full checks and also runs
actionlint. `PHPSTAN_PHAR` may select an existing phar matching the lockfile.

Successful commands print compact status and duration. Any failed
command makes the runner fail. Every command's full log is
retained in the printed temporary directory. Passing file/schema checks do not
measure model quality or token savings.
