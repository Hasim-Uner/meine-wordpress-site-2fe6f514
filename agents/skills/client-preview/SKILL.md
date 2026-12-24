---
name: client-preview
description: Build, change, hand over or close a password-protected client draft on the own domain without exposing it, slowing the site or leaving it behind.
---

# Client Preview

A client draft runs as a virtual route of the theme (`blocksy-child/inc/event-demo.php`),
without a page in WordPress. Look at it as a stranger first:

```bash
python3 agents/skills/client-preview/scripts/check-preview.py [slug]
```

## What the password does not protect

The repository is public. Template source, copy, asset names, branch names, commit
messages and PR texts are readable without the password, and stay in the history after
the draft is closed. So:

- Ask the user before the first commit whether client name, copy and photos may be
  public. If not, the draft does not belong in this repository.
- Never commit prices, contacts, unreleased plans or messages from the client. The PR
  describes the technique, not the client conversation.
- Files under `assets/` answer to everyone who knows the address.

## Hard rules

- The password never appears in code, commit, PR, log or chat. The repo holds a hash
  only; `HU_EVENT_BERLIN_HASH` in `wp-config.php` replaces it without a deploy.
- `noindex, nofollow`, `no-store`, no entry in sitemap, `llms.txt`, menu or internal links.
- No third-party requests. A form in a draft sends nothing and says so.
- Photos and logos: name source and permission. Generated images carry no real people.
- CSS and JS load on the preview route only. The rest of the site gains no byte.
- Previews follow the rules for reduced motion, keyboard and contrast like any page.

## Rounds with the client

Collect the feedback of a round and ship it as one PR. Every merge to `main` is a
production deploy of the whole site. Show interim states as screenshots instead.

## Close

Agree on an end date when the draft goes live and put it in the PR. On that date: remove
the route, templates, assets and checks, and let the address answer 404. The files stay
in the Git history; tell the user if that is a problem.

## Checks

`php scripts/tests/event-demo.php`, the event case in the forms browser suite, and the
script above after the deploy.

## Deliver

Address, who may see it until when, the stranger's view from the script, how the password
was handed over (never the password itself), and the open client decisions.
