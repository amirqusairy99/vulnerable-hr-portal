# Stored Cross-Site Scripting — Approval Comments

**Class:** Stored XSS (CWE-79)
**Surface:** Leave and claim detail pages, `manager_comment` field.

## The mistake

The detail views render `manager_comment` with unescaped Blade output (`{!! !!}`). Any markup stored in that field is interpreted as HTML when the page is displayed.

## Conceptual exploitation method

1. Find a field whose value is stored and later rendered to other users — here, approval comments.
2. Submit a value containing HTML or script syntax rather than plain text.
3. Save it, then load the detail page as any user who can view the record.
4. If the browser treats the submitted value as markup instead of visible text, the stored value is being rendered unescaped.

Stored XSS differs from reflected XSS in that the payload persists server-side and executes for every subsequent viewer without them submitting anything. Session cookies, in-page actions and DOM content are all potentially reachable from script running in the victim's origin.

## Why it matters here

Comments are written by managers and viewed by employees and HR. One poisoned comment affects every user who opens the record, and the page runs in the authenticated application origin.

## Remediation

Render with escaped output (`{{ }}`). If rich text is genuinely required, sanitize on input with a strict allowlist of tags and attributes.
