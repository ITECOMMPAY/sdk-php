#!/usr/bin/env bash
set -euo pipefail

#
# release.sh — Automates the SDK release process.
#
# What it does:
#   1. Validates that the given version string follows SemVer (e.g. 1.2.0).
#   2. Ensures the git working tree is clean (no uncommitted changes).
#   3. Updates the FALLBACK_VERSION constant in src/Version.php to match
#      the new version — this constant is used by Version::current() as
#      a fallback when Composer\InstalledVersions is unavailable.
#   4. Verifies the replacement actually happened.
#   5. Commits the change with message "chore: release vX.Y.Z".
#   6. Creates an annotated git tag "vX.Y.Z".
#   7. Pushes the commit and tag together (git push --follow-tags).
#
# Usage:
#   ./release.sh 1.2.0
#   composer release 1.2.0   (alternatively, if registered as a Composer script)

NEW_VERSION="${1:-}"

if [ -z "$NEW_VERSION" ]; then
  echo "Usage: $0 <version>"
  echo "Example: $0 1.2.0"
  exit 1
fi

# Basic SemVer format validation
if ! [[ "$NEW_VERSION" =~ ^[0-9]+\.[0-9]+\.[0-9]+$ ]]; then
  echo "Error: version must follow SemVer format (e.g. 1.2.0)"
  exit 1
fi

VERSION_FILE="src/Version.php"

if [ ! -f "$VERSION_FILE" ]; then
  echo "Error: $VERSION_FILE not found"
  exit 1
fi

# Ensure working tree is clean before making release changes
if ! git diff-index --quiet HEAD --; then
  echo "Error: working tree has uncommitted changes. Commit or stash them first."
  exit 1
fi

echo "Updating FALLBACK_VERSION in $VERSION_FILE to $NEW_VERSION..."

sed -i.bak "s/FALLBACK_VERSION = '.*'/FALLBACK_VERSION = '${NEW_VERSION}'/" "$VERSION_FILE"
rm -f "${VERSION_FILE}.bak"

# Verify the replacement actually happened
if ! grep -q "FALLBACK_VERSION = '${NEW_VERSION}'" "$VERSION_FILE"; then
  echo "Error: failed to update FALLBACK_VERSION. Check the constant format in $VERSION_FILE."
  exit 1
fi

echo "Committing release changes..."
git add "$VERSION_FILE"

git commit -m "chore: release v${NEW_VERSION}"

echo "Creating tag v${NEW_VERSION}..."
git tag -a "v${NEW_VERSION}" -m "Release ${NEW_VERSION}"

echo "Pushing commit and tag..."
git push --follow-tags

echo "Done. Released v${NEW_VERSION}."