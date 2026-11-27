# Command Injection — Report Export

**Class:** OS command injection (CWE-78)
**Surface:** `GET /reports/export` — HR/admin only, `report_name` parameter.

## The mistake

The export controller concatenates the user-supplied `report_name` into a shell string passed to `exec()`. The value is not escaped, so shell metacharacters in the field become part of the command rather than part of a filename.

## Conceptual exploitation method

1. Identify a user-controlled value that flows into a server-side shell command.
2. Submit a value containing shell syntax (command separators, substitutions or redirections) instead of a plain filename.
3. If the command's behavior changes — a file appears, output shifts, or the request behaves differently — the value is being interpreted by the shell.

The distinguishing signal is that the input is not merely stored or displayed; it is passed to an interpreter. Any value reaching `exec`, `system`, `shell_exec` or similar unescaped is a candidate.

## Why it matters here

Commands run with the privileges of the PHP process user. That user can read application files, configuration and the database, so command execution is effectively full application compromise.

## Remediation

Remove the shell invocation entirely and write files with native filesystem APIs. If a command is unavoidable, escape every argument with `escapeshellarg()` and validate input against a strict character set.
