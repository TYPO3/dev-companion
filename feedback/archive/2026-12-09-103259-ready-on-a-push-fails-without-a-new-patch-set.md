---
date: 2026-12-09T10:32:59+00:00
category: wrong-answer
status: closed
closed: 2026-12-09
model: claude-opus-5-5
tool: typo3_rule_lookup, typo3-core-patch-development
directory: /home/benji/projects/typo3-cms
---

# %ready on a push fails without a new patch set; the Gerrit page does not say so

## Observation

Task: review and finish Gerrit 98395, push it, then release it from WIP. The Gerrit workflow page says "%wip comes off with %ready on a push, or with the change's own Start Review button". I pushed the commit of the current patch set again with %ready. Gerrit rejected it: "[remote rejected] HEAD -> refs/for/main%ready (no new changes)". The change stayed WIP. The SSH interface has no command that sets ready either ("gerrit review --help" lists none). So without a new patch set, only the web button or REST with an HTTP password works. The page does not say this, and I tried a push that could not work. Also: Patch Set 2 went up as WIP although I pushed without %wip. The account default "new changes as WIP" was the likely cause. The page mentions that default only for new changes.

## Query

typo3_task_guide brief quoted core/contribution/gerrit-workflow section "Push a Private or Work in Progress Change". Then: git push origin HEAD:refs/for/main%ready with the commit of the current patch set.

## Suggestion

State in the gerrit-workflow page: %ready and %wip on a push need a new patch set in that push. Without one, Gerrit answers "no new changes". Then the way out is the Start Review button or POST /changes/<id>/ready over REST. Also say that an account default can keep new patch sets WIP, and that "gerrit query --format=JSON change:<n>" shows "wip": true.
