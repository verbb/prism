# Changelog

## Unreleased

### Fixed
- Fixed an error when opening an entry with a Prism field whose saved theme file has moved, such as a field last saved before Prism 4.0.5. Existing fields don’t need to be saved again.

## 4.0.11 - 2026-12-28

### Changed
- Updated the frontend build toolchain to Vite 8.4.6.

### Fixed
- Fixed Prism fields for React TSX, Arduino and OpenCL not highlighting their language. Save existing fields again to apply the fix.
- Fixed empty Prism fields being treated as having a value, which showed an empty code block in templates and let required fields be left blank.

## 4.0.10 - 2026-12-19

### Fixed
- Fixed the example config file containing settings that Prism doesn’t use. It now shows the default field settings you can change.

## 4.0.9 - 2026-11-01

### Fixed
- Fixed Prism fields keeping duplicate and outdated language files each time the field was re-saved.

## 4.0.8 - 2026-10-22

### Changed
- Updated the frontend build toolchain to Vite 8.3.4.

## 4.0.7 - 2026-10-07

### Changed
- Require Verbb Base 3.0.20 or later so shared control-panel layouts use the current asset bundle namespace. ([verbb-base#3](https://github.com/verbb/verbb-base/issues/3))

## 4.0.6 - 2026-10-05

### Fixed
- Fixed a high-severity stored cross-site scripting vulnerability.

## 4.0.5 - 2026-10-02

### Changed
- Updated the required version of `verbb/base` to 3.0.19.

## 4.0.4 - 2026-09-30

### Changed
- Route plugin settings through the plugin’s authorized settings controller.

## 4.0.3 - 2026-09-14

### Changed
- Updated documentation for clearer, more consistent guidance.

## 4.0.2 - 2026-09-13

### Changed
- Normalize plugin settings.

## 4.0.1 - 2025-07-18

### Changed
- Update English translations.

## 4.0.0 - 2024-05-13

### Changed
- Now requires PHP `8.2.0+`.
- Now requires Craft `5.0.0+`.

## 3.0.1 - 2025-07-18

### Changed
- Update English translations.
- Only admins are now allowed to access plugin settings.

## 3.0.0 - 2022-12-30

### Changed
- Now requires PHP `8.0.2+`.
- Now requires Craft `4.0.0+`.

## 2.0.0 - 2022-12-30

> {note} The plugin’s package name has changed to `verbb/prism`. Prism will need be updated to 2.0 from a terminal, by running `composer require verbb/prism && composer remove thejoshsmith/craft-prism-syntax-highlighting`.

### Changed
- Migration to `verbb/prism`.
- Now requires Craft 3.7+.

## 1.0.5 - 2020-09-14

### Fixed
- Fixed an issue where the clike dependency wasn't loaded by default.

## 1.0.4 - 2020-06-14

### Fixed
- Fixed a compatibility issue with Craft's own version of PrismJS.

## 1.0.3 - 2020-06-11

### Fixed
- Fixed a composer PSR-4 autoload deprecation warning.

## 1.0.2 - 2020-06-05

### Fixed
- Fixed a styling issue with tokens that was introduced in Craft 3.4.x.

## 1.0.1 - 2019-11-19

### Fixed
- Fixed an issue affecting PHP versions <= 7.1.

## 1.0.0 - 2019-06-26

### Added
- Initial release.
