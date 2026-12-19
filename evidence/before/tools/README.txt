Baseline: commit 98208b8, tag baseline-v1 (clean clone, no .env/vendor/node_modules)
npm-audit.json            npm audit --package-lock-only --json (19 vulns: 4 critical, 11 high, 4 moderate)
composer-advisories.json  composer.lock vs FriendsOfPHP/security-advisories (approximation, see lockcheck.py); run `composer audit` yourself for the official output
gitleaks.json             gitleaks 8.30.1 detect, 16 commits, 0 leaks
semgrep.json              semgrep 1.190.0, local semgrep-rules php + generic/secrets, 276 rules, 2 findings
.env history: never committed; ignored by .gitignore:9
