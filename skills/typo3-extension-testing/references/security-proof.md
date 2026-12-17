# Prove a security finding without a change to the checkout

A review that may change no file can still run the path it suspects. The test
and its fixtures stay outside the checkout. The package's own harness runs them.

## Write the test outside the checkout

1. Make a directory outside the repository, for example below the system's
   temporary directory.
2. Write one functional test class there. It extends the `FunctionalTestCase`
   that the package's functional suite extends.
3. Load the extension under review in `$testExtensionsToLoad`, as the package's
   own functional tests do.
4. Write the fixtures as CSV files in the same directory.

## Act as the user the finding names

A finding behind a backend login names a role. The proof acts in that role and
in no higher one.

1. Put a backend group into the fixtures with the tables and fields the path
   needs in `tables_modify` and `non_exclude_fields`.
2. Put a backend user with `admin` 0 into that group.
3. Call `$this->setUpBackendUser()` with that user's uid.
4. Store the payload through `DataHandler`, with a datamap as the backend form
   sends it. A direct database write skips the checks the finding is about.
5. Render or request the result, and assert the exact output the finding
   predicts.

## Run it with the package's harness

1. Run the package's PHPUnit binary with `-c` and the package's functional
   configuration. Pass the path of the test file as the argument.
2. Use the database driver the package's own runs use.
3. Read `git status` afterwards.

The testing framework writes its instance below `typo3temp/var/tests` of the
root it boots from. In an extension checkout that root is usually the build
directory, which git ignores. Where `git status` shows a file, remove it and say
so in the report.

## What goes into the report

- the role the test acted in;
- the command that ran the test, with the configuration it named;
- the assertion that failed or passed, and its output.

Where the finding goes to the TYPO3 Security Team, send the test to the team.
Keep it out of any public issue.
