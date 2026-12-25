# Click check for visible changes

For every change a visitor can see or operate (template, CSS, JS, form, menu). A pure
wording fix needs only step 1.

1. **Builder**, before the merge: `node scripts/klickpruefung.cjs --entwurf /route/ …`
   for the changed routes, or three typical ones for shared files. It operates the page on
   phone and desktop, sends nothing and needs under a minute for three routes. Load time:
   `node scripts/ladezeit.cjs /route/`, limits are built in.
2. **Second agent**, before the merge: the `reviewer` agent gets the diff, the goal and the
   routes, not the builder's verdict. It tries to break the change. Where agents cannot be
   started, say so in the PR; the builder's own look does not count as this step.
3. Fix and repeat, **at most two rounds**. Whatever is still open goes into the PR with the
   reason. An open finding that blocks an enquiry stops the merge.
4. After the deploy: step 1 again without `--entwurf`. PHP changes only show here.

Every confirmed defect gets an automatic check, first choice `scripts/tests/sichtpruefung.cjs`.
`UNGEPRÜFT` in the output is not a pass: repeat later or say so in the PR.
The scripts replace nobody's look at the page and no `npm run check`.
