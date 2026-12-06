#!/usr/bin/env bash
set -euo pipefail

FIXER="${PHP_CS_FIXER:-$HOME/.local/bin/php-cs-fixer}"

cd "$(git rev-parse --show-toplevel)"

if [[ -n "$(git status --porcelain)" ]]; then
    echo "ERROR: Git working tree is not clean."
    # exit 1
fi

DRY_RUN=0
if [[ "${1:-}" == "--dry-run" ]]; then
    DRY_RUN=1
fi

# Read enabled rules without Composer or autoload.
RULES="$(php -r '
    foreach (require ".php-cs-fixer.rules.php" as $rule => $options) {
        if ($options !== false) {
            echo $rule, PHP_EOL;
        }
    }
')"

while IFS= read -r rule; do
    [[ -n "$rule" ]] || continue

    echo
    echo "========================================"
    echo "Rule: $rule"
    echo "========================================"

    args=(
        fix
        --config=.php-cs-fixer.php
        --using-cache=no
    )

    if (( DRY_RUN )); then
        rc=0

        FORMAT_RULE="$rule" php "$FIXER" \
            "${args[@]}" --dry-run --diff || rc=$?

        if (( rc != 0 && rc != 8 )); then
            exit "$rc"
        fi

        continue
    fi


    rc=0
FORMAT_RULE="$rule" php "$FIXER" "${args[@]}" || rc=$?

if (( rc != 0 )); then
    echo "ERROR: PHP-CS-Fixer failed."
    echo "Rule: $rule"
    echo "Exit code: $rc"
    echo "Uncommitted changes:"
    git status --short
    exit "$rc"
fi

if git diff --quiet && git diff --cached --quiet; then
    echo "No changes. Skipping commit."
    continue
fi

#git diff --stat
git add -u

if ! git commit -m "style: apply PHP-CS-Fixer rule $rule"; then
    echo "ERROR: Git commit failed for rule $rule"
    exit 1
fi

echo "Successfully committed rule: $rule"

done <<< "$RULES"

echo "Formatting completed."

