# PHP 8.2 Compatibility Update

**Project:** MHP ERP  
**Assessment date:** 2026-12-10  
**Deployment target:** PHP 8.2.x (`alt-php82`)

## Changes made

- Updated the cPanel PHP handler in the root [`.htaccess`](../.htaccess) from
  PHP 5.6 to PHP 8.2.
- Removed the deleted `get_magic_quotes_gpc()` call and kept input cleanup
  compatible with PHP 8.
- Replaced active `mysql_*` database calls with `mysqli` calls using the
  application's existing shared connection, including transaction operations.
- Repaired the syntax error in the root `sale test.php`.
- Converted PHP 5 curly-brace string offsets in the bundled TCPDF and PHPExcel
  sources to PHP 8-compatible offsets. Also updated removed/deprecated calls
  and fixed runtime issues found while exercising PDF and spreadsheet output.
- Confirmed PHPExcel is active: `print/fromjson.php` uses it for XLSX export.
  Its bundled version remains 1.8.0 and is still an obsolete dependency.

## Validation completed

- All 502 PHP files pass `php -l` with local PHP 8.1.10 and PHP 8.3.33.
  A PHP 8.2 executable was not available locally.
- TCPDF and the ERP's custom `MYPDF` class generated valid PDFs under PHP 8.3
  with `E_ALL` enabled and no warnings.
- The actual `print/fromjson.php` XLSX endpoint generated a valid XLSX ZIP
  package; formula evaluation and export also passed under PHP 8.3 with
  `E_ALL` enabled and the `zip` extension enabled.
- Removed active calls to `mysql_*` and `get_magic_quotes_gpc()`.

These are syntax and focused runtime checks, not a full ERP regression test.
The application was not run against a live/staging database, so AJAX workflows,
database transactions, authentication, and business-specific PDF contents still
need end-to-end verification with a production-like database.

## Server requirements and deployment notes

- Confirm the host provides the `alt-php82` package and select PHP 8.2 for both
  web requests and scheduled/CLI jobs.
- Enable the extensions required by the deployed workflows, including
  `mysqli`, `zip` (XLSX export), `mbstring`, `curl`, and `gd` where used.
- Back up the application and database, then test on staging before production.
  Verify PDF downloads, XLSX downloads, sales/purchases, inventory, delivery,
  finance posting, and rollback behavior.
- Keep PHP error logging enabled in staging and review logs during the tests.
- PHP 8.2 security support is scheduled to end on 2026-12-31. Use the latest
  available 8.2 patch and plan a move to a newer supported branch.
- The legacy PHPExcel and TCPDF libraries received compatibility changes, not
  a full dependency upgrade. Plan to replace them with maintained libraries
  after validating their respective workflows.

## References

- [PHP supported versions](https://www.php.net/supported-versions.php)
- [PHP 8.2 migration guide](https://www.php.net/manual/en/migration82.php)
