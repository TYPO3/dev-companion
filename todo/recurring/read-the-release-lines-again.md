---
serves: [requirements/]
every: 30 days
checked: 2026-12-17
run: [curl -s https://get.typo3.org/api/v1/major/]
---

# Read the release lines again

`knowledge/release-lines.json` is what `typo3_gerrit_lookup` and the version
answers name as the maintained branches, with its `readAt` beside them. Compare
the dates of each major in the output with the file. Compare the `BRANCH` of
`Typo3Version.php` on `.checkouts/main` with `development`. Set `readAt` to the
day of the read, also where nothing changed.

A caller reads the age of `readAt` as the age of the branch list. A file read
four months before the session made five sessions doubt a list that was still
right.
