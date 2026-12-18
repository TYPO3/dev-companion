---
description: >-
  The Playwright configuration, the backend login and a spec per project a repository contains, whole, and the environment they read the site from.
whenToUse: >-
  When a repository that serves a TYPO3 site has no browser suite yet, for what a visitor gets and for what an editor does. A rendering test through a functional test is neither. It runs no script and speaks no HTTP.
hints:
  - browser-tests
  - browser-tests-outside-core
  - environment-variables
---

# Setting Up Playwright in a TYPO3 Project

This page is one step of a larger workflow. Where you set up a browser harness
rather than repair a spec, `typo3-extension-testing` orders that work. To look
at a change in a browser rather than write a spec for it, read
`any/testing/browser-check`.

The suite belongs to what you deploy rather than to a package. The specs need a
served site and a real URL. It runs in three projects. Those are the frontend as
a visitor sees it, the login that authenticates once, and the backend journeys
after it.

The core's own configuration does not transfer. It points its test directory
into the core tree and writes its report below `typo3temp/`. It logs into the
instance the install tool made.

## Build/playwright.config.ts

```ts
import { defineConfig } from '@playwright/test';
import * as path from 'path';
import * as dotenv from 'dotenv';

// Resolved from this file rather than from the working directory: dotenv's own
// default is process.cwd(), so the suite would read a different .env depending
// on where it was started.
//
// The cascade is the order of this list and nothing else. dotenv does not
// overwrite what is already in process.env, so a variable CI exports wins over
// both files, and the first file that defines one wins over the second. Do not
// add override: true to make .env.local win — it inverts the list, and the
// committed .env would beat the private file.
dotenv.config({
  path: [
    path.join(__dirname, '../.env.local'),
    path.join(__dirname, '../.env'),
  ],
  quiet: true,
});

export default defineConfig({
  testDir: './tests/browser',
  timeout: 30_000,
  expect: { timeout: 10_000 },
  forbidOnly: !!process.env.CI,
  retries: process.env.CI ? 2 : 0,
  reporter: [['list'], ['html', { outputFolder: '../var/playwright-report', open: 'never' }]],
  outputDir: '../var/playwright-results',
  use: {
    baseURL: process.env.TYPO3_BASE_URL,
    ignoreHTTPSErrors: true,
    trace: 'on-first-retry',
  },
  projects: [
    {
      name: 'login',
      testMatch: 'helper/login.setup.ts',
    },
    {
      // No login dependency and no stored state: a visitor is anonymous, and a
      // backend session changes what the frontend renders.
      name: 'frontend',
      testMatch: 'frontend/**/*.spec.ts',
    },
    {
      name: 'e2e',
      testMatch: 'e2e/**/*.spec.ts',
      dependencies: ['login'],
      use: { storageState: path.join(__dirname, '.auth/backend.json') },
    },
  ],
});
```

## Build/tests/browser/helper/login.setup.ts

**Since:** 14

```ts
import { test as setup, expect } from '@playwright/test';
import * as path from 'path';

const state = path.join(__dirname, '../../../.auth/backend.json');

setup('authenticate in the backend', async ({ page }) => {
  const user = process.env.TYPO3_BACKEND_USER;
  const password = process.env.TYPO3_BACKEND_PASSWORD;
  expect(user, 'TYPO3_BACKEND_USER is not set').toBeTruthy();
  expect(password, 'TYPO3_BACKEND_PASSWORD is not set').toBeTruthy();

  await page.goto('/typo3/');
  await page.getByRole('textbox', { name: 'Username' }).fill(user!);
  await page.getByRole('textbox', { name: 'Password' }).fill(password!);
  await page.getByRole('button', { name: 'Login', exact: true }).click();
  await page.waitForLoadState('networkidle');

  await expect(page.locator('typo3-backend-sidebar-toggle')).toBeVisible();
  await page.context().storageState({ path: state });
});
```

## Build/tests/browser/helper/login.setup.ts

**Until:** 13

```ts
import { test as setup, expect } from '@playwright/test';
import * as path from 'path';

const state = path.join(__dirname, '../../../.auth/backend.json');

setup('authenticate in the backend', async ({ page }) => {
  const user = process.env.TYPO3_BACKEND_USER;
  const password = process.env.TYPO3_BACKEND_PASSWORD;
  expect(user, 'TYPO3_BACKEND_USER is not set').toBeTruthy();
  expect(password, 'TYPO3_BACKEND_PASSWORD is not set').toBeTruthy();

  await page.goto('/typo3/');
  await page.getByRole('textbox', { name: 'Username' }).fill(user!);
  await page.getByRole('textbox', { name: 'Password' }).fill(password!);
  await page.getByRole('button', { name: 'Login', exact: true }).click();
  await page.waitForLoadState('networkidle');

  await expect(page.getByRole('button', { name: 'Minimize/maximize module menu' })).toBeVisible();
  await page.context().storageState({ path: state });
});
```

## Build/tests/browser/frontend/pages.spec.ts

```ts
import { test, expect } from '@playwright/test';

// One entry per page type the site has: the list that finds the layout nobody
// rendered since the template changed.
const pages = [
  { name: 'the home page', path: '/' },
];

for (const page_ of pages) {
  test(`${page_.name} renders for a visitor`, async ({ page }) => {
    const response = await page.goto(page_.path);

    expect(response?.status()).toBe(200);
    await expect(page).toHaveTitle(/.+/);
    // TYPO3 answers 200 with its own error page where rendering threw, so the
    // status alone does not say the page came out.
    await expect(page.locator('body')).not.toContainText('Oops, an error occurred');
  });
}
```

## Build/tests/browser/e2e/backend.spec.ts

```ts
import { test, expect } from '@playwright/test';

test('the page module opens for an authenticated editor', async ({ page }) => {
  await page.goto('/typo3/module/web/layout');
  await page.waitForLoadState('networkidle');

  // The backend answers the login form for an unauthenticated request, so the
  // URL is what says the stored state was accepted.
  await expect(page).not.toHaveURL(/\/typo3\/login/);
});
```

## Build/tests/browser/frontend/form.spec.ts

```ts
import { test, expect } from '@playwright/test';

// The page with the form, one required field as the editor labelled it, and
// the text the confirmation shows.
const formPage = '/contact';
const requiredLabel = 'Name';
const confirmation = 'Thank you';

test('a required field left empty is answered by the server', async ({ page }) => {
  await page.goto(formPage);
  const form = page.locator('form').filter({ has: page.getByRole('button', { name: 'Submit' }) });

  // The browser's own required check stops the submit before the server
  // sees it. The spec is about the server's validation.
  await form.evaluate((element) => element.setAttribute('novalidate', ''));
  await form.getByRole('button', { name: 'Submit' }).click();

  await expect(form.getByRole('alert')).not.toHaveCount(0);
});

test('a filled form reaches its confirmation', async ({ page }) => {
  await page.goto(formPage);
  const form = page.locator('form').filter({ has: page.getByRole('button', { name: 'Submit' }) });

  // ext:form appends the required mark to the label, so its name is "Name *".
  const field = form.getByLabel(`${requiredLabel} *`, { exact: true });
  await expect(field).toHaveCount(1);
  await field.fill('Playwright');
  await form.getByRole('button', { name: 'Submit' }).click();

  await expect(page.locator('body')).toContainText(confirmation);
});
```

## What an ext:form form renders

A site suite asserts a form more often than anything else. Five properties of
ext:form decide how a spec addresses it.

- **The label has the required mark.** ext:form appends a `<span>` with `*` to
  the label of a required field. So the accessible name is "Name *", and
  `getByLabel('Name', { exact: true })` matches nothing.
- **The browser checks a required field first.** The form editor writes
  `required` into the field's `fluidAdditionalAttributes`. A spec of the
  server's validation sets `novalidate` on the form before the submit. A form
  definition written by hand can lack the attribute.
- **The error is an alert.** Each field with an error has a `<span>` with
  `role="alert"` below it. A spec asserts that, not the error class.
- **The URL after the submit is the action URL.** The form posts to the page
  with the plugin's arguments and `#` plus the form's id. So a spec asserts the
  content, not the URL. A Redirect finisher answers with a 303 to its own page
  and its own fragment.
- **The honeypot is a text field.** It has a random name, `aria-hidden="true"`
  and `tabindex="-1"`, and the CSS moves it off the screen. `getByRole` leaves
  it out. A loop over every `input` fills it, and the server then sends the form
  back with no visible error.

## The aria state of a field with an error

**Since:** 14

A field with an error has `aria-invalid="true"`. Its `aria-describedby` names
the `<span>` with the error. A spec can assert both on the field itself.

## Reaching into a module

The spec above asserts the URL and nothing in the page, which is why it contains
on any installation. A spec that asserts what a module renders needs one more
fact. The backend shell puts the module into an iframe with the id
`typo3-contentIframe`, named `list_frame`. So a locator on `page` finds nothing
inside a module, and such a spec starts with
`page.frameLocator('#typo3-contentIframe')`. Nothing says so when it is absent.
The locators simply match no element.

Inside the page module, one content element is `.t3-page-ce`. It has
`id="element-tt_content-<uid>"` with `data-table` and `data-uid` beside it, and
its preview is `.t3-page-ce-body`. The header the page module draws for a record
is inside that body. That is what lets a spec check a preview template against
"is the header there once or twice".

The module menu is the `nav` with the id `modulemenu`. Its accessible name is a
translated label. So a spec that addresses it by name asserts the backend's
language along with it, and the id does not.

## An Assertion Is Evidence Once It Has Been Seen to Fail

A green suite is a claim about its assertions and not about the site. Before a
new assertion counts, break the thing it is about: change the row, hide the
element, rename the identifier. Run it and watch it go red. Restore, and watch
it go green. Both directions, because an assertion that fails for an unrelated
reason proves as little as one that cannot fail.

It matters more here than in a unit suite. Three kinds of assertion pass in a
browser without any error, and all three look like a test that passes:

- **A locator that matches nothing.** An assertion on an empty locator set, a
  filter that took everything out, a loop over an empty list. Assert the count
  before the loop.
- **A substring in the chrome around the module.** Module headers, the site
  name, navigation labels: they are on the page whatever the module under test
  rendered. Assert on data only the page under test renders.
- **An assertion on text the module never emits.** A wrong route produces this.
  The backend answers with another module, whose chrome then matches the
  substring above. Assert on a marker only the intended route renders.

The third case is the reason you look up a module path rather than recall it. A
backend module has its own path, and an alias keeps its identifier. So a spec
copied from an older project can name a path that has moved.
`typo3_backend_module_lookup` answers what the path is in the installation the
suite runs against.

## The environment the suite reads

```dotenv
TYPO3_BASE_URL=https://example.ddev.site
TYPO3_BACKEND_USER=admin
TYPO3_BACKEND_PASSWORD=
```

Both files sit at the project root, beside `Build/`. That is where a project
that reads a `.env` at all keeps it. So the suite reads the same file the rest
of the repository does rather than one of its own. Commit `.env` with the
password left empty. Keep `.env.local` out of the repository for what one
developer fills in. CI exports the same three as environment variables and needs
neither file.

The suite brings its own reader, and that duplicates nothing the installation
does. TYPO3 ships no `.env` reader. What puts that file into the process
environment is the project's own choice. That is the development environment,
the container runtime, or a dotenv component the project required. A project
that has made none still runs this suite. The two readers meet on one file and
depend on each other for nothing.

Three properties of the loader decide that layout, and none of them is the
default anybody assumes. It resolves a relative path against `process.cwd()`, so
the configuration passes paths of its own. Otherwise a suite started from the
project root and one started from `Build/` read different files. One of them
reads none.

It does not overwrite a variable already in the environment. That is what lets
CI win over both files without a touch to either. Of the files, the first one in
the list that defines a variable wins.

`override: true` is the option to leave alone. It does not make the private file
win. It inverts the list, so the committed `.env` overwrites `.env.local`, and
the developer's own value is the one that disappears. The cascade is the order
of that list and nothing else.

## What the login setup asserts, and why it differs by version

The setup logs in once, and every other project depends on it. So the suite
writes the authenticated state once and reuses it. That is not only about speed.
The backend rate-limits failed logins per client, and a suite that logs in per
spec uses up that limit itself. A run that has tripped it answers "your login
attempt did not succeed" to correct credentials. That lasts until the limiter's
window passes or you empty `var/cache/data/ratelimiter/`.

A backend element tells a successful login from a rejected one, and that element
moves between majors. The two sections above are the same file with that one
assertion changed. The specs themselves need no such split. Whether the backend
answered the module or the login form is a question the URL answers.

`getByLabel('Password')` is the locator to avoid on this form. The visibility
toggle beside the field has `Toggle password visibility` as its accessible name.
So the label matches two elements, and Playwright refuses the ambiguity. It does
so intermittently, because a script adds the toggle. A fast run can fill the
field before it exists. `getByRole('textbox', { name: 'Password' })` names the
one element you mean.

## When the extension itself is the Composer root

An extension repository that installs TYPO3 into itself runs everything above
unchanged. Such a repository has `config.bin-dir` and `config.vendor-dir` below
`.build/`, and `extra.typo3/cms.web-dir` at `.build/public`. `config/` and
`var/` sit at the repository root rather than below the web directory.
`typo3/cms-composer-installers` sets the application directory to the Composer
root and refuses any other value. So the report and the results land where the
configuration already sends them, and the `.env` files stay beside `Build/`.

The two things that differ are the two the suite never names. The site serves
out of `.build/public`, and the console is `.build/bin/typo3`. A spec reaches
the site over HTTP through `TYPO3_BASE_URL` and calls no console. So neither
path appears in a Playwright file.

## The instance the suite runs against

A suite needs an instance whose content it knows. CI has no production database.
The development database contains content nobody may overwrite. So the suite
runs against a database of its own, filled from a dump the repository commits.

- **In CI, `typo3 setup` builds the instance.** A CI checkout has no
  `settings.php` to lose. `typo3 setup --no-interaction` reads the connection
  from the `TYPO3_DB_*` variables. It reads the first administrator from the
  `TYPO3_SETUP_ADMIN_*` variables. It refuses a database that already has
  tables.
- **In the development checkout, do not run `typo3 setup`.** Without `--force`
  it stops at the existing `settings.php`. With `--force` it deletes that file
  and writes a new one from the factory configuration. The encryption key and
  the connection to the development database go with it.
- **Under DDEV, the test data is a second database.**
  `ddev import-db --database=test --file=<dump>` creates it and gives the `db`
  user access. `ddev export-db --database=test --file=<dump>` writes it back
  after a change to the seed.
- **Do not build an empty database with `typo3 extension:setup`.** It reads
  `be_users` before it creates a table, so it stops and creates none. Use
  `typo3 setup` in CI, and import the dump under DDEV.

## The site that reads the test database

The site DDEV serves reads the development database. Give the suite a second
host name, and choose the database by that name. The development site stays
usable while the suite runs.

1. Run `ddev config --additional-hostnames=test.example`, then `ddev restart`.
2. Add the block below to the end of `config/system/additional.php`. Take the
   `#ddev-generated` marker out of the file, or DDEV overwrites it.
3. Make the site answer on the second host. A `base` of `/` does. An absolute
   `base` matches its own host alone.
4. Set `TYPO3_BASE_URL` to `https://test.example.ddev.site`.

```php
if (getenv('IS_DDEV_PROJECT') === 'true'
    && (str_starts_with($_SERVER['HTTP_HOST'] ?? '', 'test.') || getenv('TYPO3_TEST_DATABASE') === '1')
) {
    $GLOBALS['TYPO3_CONF_VARS']['DB']['Connections']['Default']['dbname'] = 'test';
}
```

A console call has no host name, so it needs the variable:
`ddev exec TYPO3_TEST_DATABASE=1 vendor/bin/typo3 cache:flush`.

Both hosts share `fileadmin/`. A spec that uploads or deletes a file changes the
development files too.

## What you do not commit

`.env.local` is the first entry. `Build/.auth/` contains the session the setup
writes, and the suite generates it. So does it generate `var/playwright-report/`
and `var/playwright-results/`. The configuration puts those below `var/`,
because that is where a TYPO3 project already keeps what it does not deploy.
Ignore all four. Accepted visual baselines are the exception and belong beside
the specs that own them.
