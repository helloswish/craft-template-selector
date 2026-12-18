# Template Selector Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](http://keepachangelog.com/) and this project adheres to [Semantic Versioning](http://semver.org/).

## 6.0.2 - 2026-12-18
### Changed
- Restored plugin name to `Template Selector` and handle to `template-selector` (including CP template paths and translation category) for seamless in-place upgrades from `swishdigital/template-selector`
- Updated Composer upgrade instructions in `README.md`

## 6.0.1 - 2026-12-17
### Changed
- Updated plugin name to `Craft Template Selector` and handle to `craft-template-selector` (including CP template paths and translation category)

## 6.0.0 - 2026-12-17
### Added
- Craft CMS 6 compatibility (via [`craftcms/yii2-adapter`](https://craftcms.com/docs/6.x/extend/adapter.html))
- Field icon, previewable/sortable field interfaces, and dual Craft 4/5 storage type helpers (`getContentColumnType()` / `dbType()`, `valueType()` / `phpType()`)
- Composer `replace` for `swishdigital/template-selector` and class aliases for the previous `swishdigital\templateselector\*` namespaces

### Changed
- Package renamed to `helloswish/craft-template-selector`; PHP namespace is now `helloswish\templateselector`
- Plugin icon updated to orange (`#E25B26`) with white artwork matching the Hello Swish icon set
- Requires Craft CMS 4, 5, or 6, and PHP 8.0.2+
- Modernized plugin bootstrap, field type, service, and Twig variable APIs
- Moved template discovery into the service layer
- Remains a free MIT-licensed plugin

### Removed
- Craft CMS 3 support
- Unused generator scaffolding and empty asset bundles

## 5.0.1 - 2024-02-29
### Changed
- Updated Readme and Changelog

## 5.0.0 - 2024-02-29
### Changed
- Merged Pull Request with Craft 5 compatibility

## 1.0.7 - 2022-11-3
### Changed
- Pull Request to fix Read Me file incorporated

## 1.0.6 - 2022-09-15
### Changed
- Fixed Craft 3 compatibility again

## 1.0.5 - 2022-09-15
### Changed
- Fixed Craft 3 compatibility

## 1.0.4 - 2022-08-24
### Changed
- Temp remove Craft 3 compatibility

## 1.0.3 - 2022-08-23
### Changed
- Fixed version mismatch

## 1.0.2 - 2022-08-23
### Changed
- Added final Craft 4 compatibility

## 1.0.1 - 2022-08-23
### Changed
- Couple of minor changes to the Read Me file 

## 1.0.0 - 2022-08-23
### Added
- Initial release
- Craft 4 compatibility (works in both Craft 3 and 4)
- Added ability to set subfolder path to ENV variable
- Added ability to output subfolder path as a twig variable (e.g. _{{ craft.templateSelector.subfolder('fieldHandle') }}_)
