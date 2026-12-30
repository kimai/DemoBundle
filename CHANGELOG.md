## Version 2.11.0

Compatibility: requires minimum Kimai 2.44.0

- Drop PHP 8.2 support in CI
- Added tests and run them in CI

## Version 2.10.0

Compatibility: requires minimum Kimai 2.44.0

- Update invoice template to use dynamic tax rates
- Support for updated theme CSS

## Version 2.9.0

Compatibility: requires minimum Kimai 2.41.0

- Use improved invoice calculator logic

## Version 2.8.0

Compatibility: requires minimum Kimai 2.15.0

- removed unnecessary query
- PHPStan and code improvements
- reduced widget size

## Version 2.7.0

Compatibility: requires minimum Kimai 2.15.0

- Replaced disallowed invoice value access

## Version 2.6.0

Compatibility: requires minimum Kimai 2.15.0

- Rename migration config for compatibility with new plugin installer
- Use "Main" menu instead of "Apps" menu

## Version 2.5.0

Compatibility: requires minimum Kimai 2.15.0

- Inline Nelmio API Doc config 
- PHPStan Level 9 and codestyle fixes

## Version 2.4.0

Compatibility: requires minimum Kimai 2.15.0

- Added demo report

## Version 2.3.0

Compatibility: requires minimum Kimai 2.15.0

- Unify API access permission check

## Version 2.2.0

Compatibility: requires minimum Kimai 2.10.0

- Adapted translation for invoice number generator

## Version 2.1.0

Compatibility: requires minimum Kimai 2.1.0

- Fixed: route mapping type changed to attribute

## Version 2.0.1

Compatibility: requires minimum Kimai 2.0

- Cleanup PDF invoice template

## Version 2.0

Compatibility: requires minimum Kimai 2.0

- Fixed: compatibility with Kimai 2.0
- Fix deprecations
- Do not rely on theme related classes

## 0.10

- Added invoice number generator
- Fixed avatar image 
- Fixed migrations - thanks @ymarkus
- Fixed translation files (xlf vs xliff, target language, resname via `bin/console kimai:translations --resname`)
- Fix deprecations
- Upgraded dependencies
- Renovate code base (code styles, phpstan issues)

## 0.9

**Requires Kimai 1.11**

- Better configuration class
- Better installation command

## 0.8

**Requires Kimai 1.10**

- Configure section for user preference

## 0.7

- Added demo migration
- Added installation command (to execute migration)
- Move API routes to own api-docs section

## 0.6

- Added PHPStan and Github workflow for your first CI checks

## 0.5
 
**Requires Kimai 1.7**

- added example for PermissionSectionsEvent (sort your bundles permission)

## 0.4 

- added dashboard widget

## 0.3 

- Added example of invoice template

## 0.2

- Added API controller, serialization config ...
 
## 0.1 

Compatible with Kimai 1.6

- Initial version
  
