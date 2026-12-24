# Inquiry incidents

Follow the path of one inquiry: page → form script → REST → spam guard → CRM →
internal mail → confirmation. Stop at the first stage without evidence.

| Stage | Evidence | Access |
| --- | --- | --- |
| Whole path | `/wp-json/nexus/v1/monitor/status`: `anfragen`, `stille`, `failedAt` | public |
| Mail provider | `/wp-json/nexus/v1/mail-diagnostics-public`: `api_key_present`, `last_event` | public |
| Rejected requests | Nexus CRM → API Fehler | WordPress admin |
| Silently dropped requests | Nexus CRM → Formular-Spam: 30 days by endpoint and reason, honeypot hits not included | WordPress admin |
| Stored inquiry | CRM contact, `inquiry-events` counter | WordPress admin |

## Reading the signals

- The weekly test bypasses the spam guard and the rate limit. A green monitor proves
  form, CRM and mail. It does **not** prove that a real visitor passes the guard.
- The spam guard answers with success and stores nothing. "The form said thank you,
  but nothing arrived" points there first: `NEXUS_SPAM_REQUIRE_TIMING`,
  `NEXUS_SPAM_MIN_ELAPSED_MS` and the link filter (a second link in the text is enough).
- The timing field comes from `nexus-core.js`. A cached page with an old script or a
  script error drops real people without an error message; the counter shows them as
  `no_timing`.
- `api_success` means the provider accepted the mail, not that it was delivered.
- CRM success with a failed internal mail still counts as accepted. Look in the CRM
  before calling an inquiry lost.
- `stille` compares with this site's own history. Few inquiries with a healthy path
  is a demand question for `revenue-learning-loop`, not an incident.

## Limits

A real test inquiry writes to the production CRM and sends mail: ask first, or start
the existing monitor workflow manually after approval. Repairs to the path belong to
`wordpress-growth-architecture`; run its intake tests with the fix.
