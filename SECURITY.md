# Security policy

## Supported versions

Security fixes go into the latest release of `safi/laralcn-ui` and into the registry on the `main` branch. Components and blocks are copied into your app by `php artisan ui:add`, so a fix in the registry reaches your project when you run `ui:add` again for the affected component.

| Version | Supported |
| ------- | --------- |
| 0.7.x   | Yes       |
| < 0.7   | No        |

## Reporting a vulnerability

Please do not open a public issue for a security problem.

Report it privately through GitHub: open the [Security tab](https://github.com/Abdulkader-Safi/LaralCN-UI/security) and choose **Report a vulnerability**. Include the component or command affected, the version, and the steps to reproduce.

You can expect a first reply within 5 working days. Once the problem is confirmed, the fix is released as soon as it is ready, and the advisory is published with credit to you unless you ask otherwise.

## Scope

In scope: the Artisan CLI (`ui:init`, `ui:add`, `ui:add-block`, `ui:diff`, `ui:list`), the registry files it installs, and the docs site at laralcn-ui.abdulkadersafi.com.

Out of scope: vulnerabilities in your own copies of components after you have changed them, and in third-party packages such as `gehrisandro/tailwind-merge-laravel` (report those to their maintainers).
