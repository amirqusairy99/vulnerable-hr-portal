# Unrestricted File Upload

**Class:** Unrestricted upload of dangerous file type (CWE-434)
**Surface:** Claim receipt, leave attachment, profile avatar.

## The mistake

Upload validation only checks that the input is a file — no extension or MIME allowlist, no size cap. Uploads are moved into `public/uploads/` under their original client-provided filename, a directory that is served directly by the web server.

## Conceptual exploitation method

1. Find a form that accepts a file and note where the file becomes accessible after upload.
2. Submit a file whose name and content are not of the expected type (for example a server-side script instead of a document or image).
3. Request the resulting URL directly.
4. If the server stores the file under the supplied name in a web-accessible location and serves it with a type the server will execute, the upload becomes code execution rather than file storage.

Two conditions combine here: no validation of the file type, and storage under an attacker-controlled name inside the document root. Either one alone is usually survivable; together they are not.

## Why it matters here

The application runs as the PHP process user. A file that the web server executes in `public/` runs with that user's privileges, which include access to the application code, configuration and database credentials.

## Remediation

Validate with a strict MIME/extension allowlist and size limit, store outside the web root on a private disk, and generate a random storage name rather than trusting the client's filename.
