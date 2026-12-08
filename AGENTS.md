# MageSuite_JsTranslationFix

## Overview

- Module: `MageSuite_JsTranslationFix`
- Namespace: `MageSuite\JsFixTranslation` (composer PSR-4; see Known inaccuracies)
- Package: `creativestyle/magesuite-js-translation-fix`
- GitLab repo: `magesuite/js-translation-fix`
- Project: reusable MageSuite module
- Depends on:
  - `Magento_Translation`: `Magento\Translation\Model\Js\Config`, whose phrase patterns are extended

## Summary

Adds one regular expression to Magento's JS translation phrase patterns so that `$.mage.__('...')` calls are found in minified JavaScript, where jQuery is renamed (e.g. `e.mage.__("...")`) and Magento's default patterns miss the phrase. Without it, such strings are missing from the generated `js-translation.json` and stay untranslated on the storefront.

## Features

### 1. Pattern for minified `mage.__()` calls

- Why: theme bundles are minified before Magento collects JS phrases, so `$.mage.__` becomes `<var>.mage.__` and the native patterns do not match
- Entry: `etc/di.xml` (global), argument `patterns` of `Magento\Translation\Model\Js\Config`, item `cs_translation_widget`
- Logic:
  - regex `~\.mage\.__\((?s)[^'"]*?(['"])(.+?)(?<!\\)\1(?s).*?\)~` matches any `.mage.__(` with a quoted first argument
  - the array argument is merged with Magento's own patterns, not replaced
- Gotchas:
  - the phrases are collected when `js-translation.json` is generated (static content deploy / dictionary generation); a change in the pattern needs that file regenerated

## Known inaccuracies

- composer PSR-4 namespace is `MageSuite\JsFixTranslation\`, but the test class uses `MageSuite\JsTranslationFix\...`; the module has no PHP classes, so only the test is affected

## Tests

- `Test/Integration/TranslationJsConfigTest.php`: the pattern is added without removing native ones, and a phrase is extracted from a minified snippet (via reflection on `DataProvider::getPhrases()`)
- `vendor/bin/phing tests:integration -Dfolder=vendor/creativestyle/magesuite-js-translation-fix/Test/` (run as in `mgs-cli`)
