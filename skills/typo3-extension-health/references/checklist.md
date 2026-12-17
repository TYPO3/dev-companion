# Conformance audit checklist

Read the relevant sections for a scoped review. Read all sections for a full
extension audit. Either way, write the surface list below whole. Report a
surface the request left out as not requested rather than drop it. The absence
of an optional subsystem is not a defect.

## Audit surfaces

- Package: identity, Composer constraints, autoloading, extension metadata, and
  the supported TYPO3 and PHP range.
- Registration and runtime: services, events, middleware, plugins, content
  elements, backend modules, routes, permissions, and effective configuration.
- Persistence: TCA, schema, ext_tables.sql declarations of columns the core
  derives, relations, DataHandler use, repositories, fixtures, and upgrade
  paths.
- Rendering: site sets, TypoScript, TSconfig, Fluid roots and namespaces,
  templates, translations, and public assets.
- Shipped content: what `Initialisation/` imports into every installation that
  sets the package up. That is the page tree, the site configuration and the
  files. `typo3-distribution-content` covers it.
- Security: authorization boundaries, state-changing requests, output-context
  escaping, raw rendering, query construction, user-controlled attributes, URLs
  and paths, and secret exposure. Every one of them is a value and a sink. The
  finding gate below says how you establish one.
- Quality: the test suite and the supported TYPO3 versions it runs on, the check
  layer, documentation, deprecations, and upgrade readiness. For documentation,
  `typo3_hint_lookup` with `id=extension-documentation` says what a manual
  consists of and that it ships with the package.
- Pinned versions: the Node, the actions under `.github/workflows/`, the
  container configuration and the declared dependencies. Read each against the
  release current on the day rather than against the file. A pin behind it is a
  finding that proposes the raise. Only a bound the package declares speaks
  against the raise. The finding then names the newest release that bound
  allows. Each kind of pin has its own source for the current release:
  - a TYPO3 extension: `typo3_ter_lookup` with `extension` set to its key;
  - a Composer package: `composer outdated --direct`;
  - an npm package: `npm outdated`;
  - Node, an action or a container image: the registry or the repository that
    publishes it.

  Where no call answers, mark the pin unassessed and say that it needs network
  access.
- Deployment and automation: the CI workflows, the container build, its
  entrypoint, the proxy settings and the settings history. Read them as one path
  from a commit to the site. Three examples of a finding:
  - a workflow that commits a lock file;
  - an entrypoint that runs `upgrade:run` without a database dump;
  - a secret that an old commit still contains.

  This surface is for a project. An extension marks it not applicable.

## The check layer

You find this surface in the commands a repository declares. Measure those
commands against what a complete layer covers, not against themselves. Name each
entry by what the check establishes, not by the tool behind it:

- **Syntax** — every shipped PHP file parses on every PHP version the package
  declares.
- **Static analysis** — types, unreachable code, and calls that cannot succeed.
  It runs over the paths of the package, at a level the project can meet today.
- **Coding standards** — the TYPO3 coding guidelines as the project applies
  them. The editor-configuration and declared-PHP-range checks run beside them.
- **Manifests and dependencies** — the manifest validates and has no open
  advisory. It agrees with what the package declares about itself elsewhere.
- **Shipped configuration and data** — the XLIFF, YAML and TypoScript the
  package ships are well-formed. Fluid templates have no established linter. The
  tests that render them prove them.
- **Shipped frontend assets** — the JavaScript, TypeScript and CSS sources the
  repository maintains. Never the bundle a build step produced from them.

What the package ships decides which of them apply:

- A check whose subject the package does not ship is absent for a reason.
- A check whose subject the package ships and no command covers is a gap. It is
  not an optional subsystem, and its absence is the finding.

Ask the same of where each check runs. Syntax and analysis depend on the PHP and
TYPO3 combination and belong in a matrix. A standards, manifest or format check
does not depend on the version. One run of it proves as much as sixteen. So a
matrix that runs only such checks in every cell shows that the files parse, and
nothing more.

Run the checks that exist. What they print is the most this surface can show,
not its verdict. A passing run proves the entries it covers, and nothing about
the others. So say which of the entries above no check covers.
`typo3-extension-testing` covers how to add a missing check, and it names the
default tool for each. A review names the gap, routes it there, and changes
nothing.

For each surface, compare four sources:

- the declarations in the checkout;
- the runtime evidence, where an installation answers;
- the architecture guidance;
- the official documentation for the version.

An installation parser can miss a registration that PHP makes at runtime. Report
that limit and read the checkout. Do not treat the miss as an absence.

## Severity

- Critical: exploitable security issue, destructive data loss, or release-wide
  outage with no practical containment.
- High: likely security boundary failure, data corruption, or a primary feature
  unusable in a supported setup.
- Medium: concrete incompatibility, unsafe rendering pattern, broken secondary
  behavior, no regression coverage for risky code, or operator documentation
  that misleads.
- Low: limited maintainability or convention issue with a concrete future cost.
- Recommendation: beneficial improvement without a verified violation.

Severity follows the demonstrated consequence, not the number of files involved.
State the missing evidence instead of an inflated severity.

A security finding names the role its path needs. A path behind a backend login
is Critical or High only where it reaches one of these:

- privilege escalation to admin or system maintainer;
- code execution;
- SQL injection;
- an authentication bypass.

Any other backend-only path is Medium at most, such as cross-site scripting by
an editor. A path that needs admin or system maintainer rights is Low. The TYPO3
Security Team draws its scope for extensions at the same line.

## Finding gate

A finding needs a concrete location, observed evidence, and the applicable rule
or documentation. It needs the consequence, the remediation, and the relevant
project check. Otherwise record it as a question or an unverified category, not
a violation.

A finding about a user-controlled value is a claim about a **sink** rather than
about a call site. Escaping and injection are the same claim about different
sinks. A sink is the tag or attribute that prints the value, or the statement
that executes it. It is the header, path or process the value ends up in.

The claim stands only once you name that sink and read the code at it.
Everything before it is the path. An escaping opt-out or a quoting helper is on
the path, not at its end. So is a ViewHelper that hands its children to another
component. Where the sink protects the value on its own, that opt-out keeps the
value from a second encoding or quoting.

Ask `typo3_hint_lookup` for the sinks of the surface in hand. Follow the value
into the installed package that emits or executes it. Where you can render or
run the path, let the repository's own test settle it. Where the user said to
change nothing, `typo3-extension-testing` gives the recipe in its reference
`security-proof.md`. Otherwise report the finding as unverified and say which
class you did not read.

A wrong security verdict does real harm. Disprove a security candidate before
you dismiss it. After a wrong dismissal, the maintainer has to read what the
review skipped.

## When a candidate may be dropped

While you read, you suspect problems that turn out to be none. Each such
suspicion is a candidate. The report does not show a dropped candidate unless
you list it. So list each one beside the findings, with the reason you dropped
it, in one sentence. A reason can be a core default the setting already has, or
a guard that exists after all. It can be a rule that does not govern this
package, or the class you read.

A subsystem the package does not ship never enters this list. Answer it on the
coverage list as not applicable, where it costs one line. What belongs here is
what you entertained as a defect and then was not one.

The two directions do not meet the same bar. To raise a candidate costs a
reading. To drop one costs the maintainer a finding, silently, and nothing
afterwards says it happened. So drop a candidate only where something concretely
disproves it. Report one you can neither establish nor disprove as open, with
the reading that would settle it named beside it. That is the finding gate's
question rather than violation, read from the other side.

Two dismissals go wrong reliably:

- Dropped because a comment, a docblock or an annotation says the code behaves
  that way. That is a sentence somebody wrote, not the behaviour. Read the
  implementation it describes. Where the two disagree, the disagreement is the
  finding.
- Dropped because it looks unlikely to happen. Unlikely is not disproved. What
  disproves a path is what makes it impossible. That is a guard nobody can pass
  or a caller that cannot exist, at a line.

The finding gate states this bar for a security verdict, where it is steepest.
But the bar applies on every surface here. A wrong dismissal costs the
maintainer, not the audit, whatever the subject.
