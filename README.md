# Tiparna Plugin Template

WordPress plugins on the framework packages start here, from one tested anatomy, so all are built alike and a fix found in one applies to all.

The template is itself a working WooCommerce plugin: it boots the framework's composition, holds a settings tab, a feature gated on one of its settings, a block, migrations and an uninstall footprint, and every suite and release check passes on it. `docs/ARCHITECTURE.md` describes that anatomy and `docs/recipes.md` the changes most plugins make to it.

## Starting a plugin

Create the plugin's repository from this template with GitHub's **Use this template**, then run the **Fill in scaffold** workflow there (Actions → Fill in scaffold → Run workflow) on the default branch, with these inputs:

| Input | Example | What it sets |
| --- | --- | --- |
| `plugin-name` | `Acme Orders for WooCommerce` | the display name in the plugin header, the strings and the docs |
| `description` | `Acme Orders keeps every order a store takes in one place.` | the entry's `Description` header, `composer.json`'s and `package.json`'s `description` and the README's opening sentence; set the repository's GitHub description to the same sentence |
| `plugin-slug` | `acme-orders-for-woocommerce` | the text domain, the root of the hook names in snake case, and the names of the entry file and the release zip |
| `php-namespace` | `AcmeOrders` | the namespace segment after `Tiparna\` |
| `prefix` | `tiparna_aowc` | the prefix of the global functions and constants, and of the names the plugin stores its data under |
| `wp-env-port` | `8840` | the development site's port; the tests, multisite, Redis and SQLite sites and the Redis server take the next five |

The workflow:
- renames the entry file and replaces the template's names, description, prefix and ports in every tracked file outside `.github/workflows/`, which read the slug from `composer.json` instead;
- makes `README.scaffold.md` the plugin's README, which lists the template's demo and what removing each part takes;
- deletes the disabled example include, the safeguard recipe's test and any changelog fragments, and refreshes the Composer lock's content hash;
- fails when any name, description or port of the template is left, and otherwise pushes one commit to the branch it ran on.

Then turn on private vulnerability reporting and Dependabot alerts in the new repository's settings: its `SECURITY.md` sends reports through the first, only the second reports an advisory in an npm development tool, which the Supply-Chain Audit workflow leaves out, and a repository made from a template copies none of the template's settings.

## Naming

- The template builds the Tiparna line's plugins. A plugin outside the line replaces the `Tiparna\` namespace root, the `tiparna_` prefix family and the author lines of the entry file and `composer.json` by hand after the fill-in.
- A WooCommerce plugin's display name reads `X for WooCommerce`, as WooCommerce's trademark guidelines ask, and its slug ends in `-for-woocommerce`.
- The prefix is `tiparna_` and one segment of up to 24 lowercase letters and digits, such as `tiparna_lpmwc`, so no plugin's `{prefix}_` starts with another's and the framework's identity, which takes at most 32 characters, accepts it; a WooCommerce plugin's segment ends in `wc`.
- The namespace is flat: `Tiparna\<Name>\`, with no segment in between; the fill-in refuses `Framework` and `Config`, which name the framework and its shared tooling.
- The repository takes the plugin's slug, as the plugin mirrors do, and the fill-in names the Composer package `<owner>/<repository>` and the npm package `@<owner>/<repository>` after it.
- Each plugin takes its own six consecutive ports, for its development, tests, multisite, Redis and SQLite sites and its Redis server, apart from 8888 and 8889, which wp-env uses by default, and the template's own 8811 to 8816.

## Working on the template

Development needs PHP and Composer at the entry file's `Requires PHP` floor or later, Node.js and npm at `package.json`'s `engines`, Docker for `@wordpress/env`, and a POSIX shell for `npm run start`.

Install the dependencies, prefix the framework into `vendor-prefixed/`, build the scripts and start the development site on <http://localhost:8811>:

```sh
npm run setup
```

Composer reads each framework package through GitHub's API, which allows 60 calls an hour without a token, so an install that stops there needs [a GitHub token for Composer](https://getcomposer.org/doc/articles/troubleshooting.md#api-rate-limit-and-oauth-tokens).

wp-env publishes the development site on every network interface, with fixed development credentials, so other devices on the local network can reach it.

Run the manifest and changelog checks, PHPCS, PHPStan, and the Unit and Integration suites on the tests site at <http://localhost:8812>:

```sh
composer quality-check
```

Install the browser the end-to-end suite runs in, initially and after a Playwright update that needs a new browser revision:

```sh
npx playwright install chromium
```

Run the end-to-end suite:

```sh
npm run test:e2e
```

Lint the scripts, styles and types:

```sh
npm run lint
```

Update the dependencies within their constraints, and `@wordpress/*` to npm's latest rather than the WordPress floor's versions, since WordPress supplies those packages at runtime and PHPStan and the end-to-end suite on the floor's WordPress keep the plugin to its floor's APIs:

```sh
npm run packages-update:all
```

Every pull request also rehearses the fill-in with sample inputs and gates the filled-in plugin, and rehearses the release on the built zip. The template itself publishes no release, even on a tag, and takes no changelog fragments, which the fill-in deletes; `CHANGELOG.md`'s `1.0.0 - unreleased` block is the plugin's first entry. `tests/README.md` describes the suites and CI, `AGENTS.md` the conventions, `CONTRIBUTING.md` the checks before a pull request, the changelog and releases, and `SECURITY.md` how to report a vulnerability.

## License

GPL-3.0-or-later.
