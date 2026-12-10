# [CHANGELOG](http://keepachangelog.com/)
All notable changes to this project will be documented in this file.
This project adheres to [Semantic Versioning](http://semver.org/).

## [Unreleased]

### Added
- Add support for PHP 8.2, 8.3, 8.4, 8.5 and 8.6

### Deprecated
- Deprecate `CsvRfcUtils::setDefaultWriteEol` and `CsvRfcUtils::getDefaultWriteEol`

### Changed
- The parameter $filename of `SplFileObject::__construct` changed from no type to a non-contravariant string.
- The parameter $open_mode of `SplFileObject::__construct` changed from no type to a non-contravariant string.
- The parameter $use_include_path of `SplFileObject::__construct` changed from no type to a non-contravariant bool.
- The parameter $filename of `SplFileObject::__construct` changed from no type to string.
- The parameter $open_mode of `SplFileObject::__construct` changed from no type to string.
- The parameter $use_include_path of `SplFileObject::__construct` changed from no type to bool.
- The return type of `SplFileObjectTrait::fgetcsv` changed from no type to array|false.
- The return type of `SplFileObjectTrait::fputcsv` changed from void to the non-covariant int|false.
- The return type of `SplFileObjectTrait::fputcsv` changed from void to int|false.
- The return type of `SplFileObjectTrait::getCsvControl` changed from no type to array.
- The return type of `SplFileObjectTrait::fwrite` changed from no type to int|false.
- The return type of `SplFileObjectTrait::fgetcsv` changed from no type to array|false.
- The return type of `SplFileObjectTrait::fputcsv` changed from void to the non-covariant int|false.
- The return type of `SplFileObjectTrait::fputcsv` changed from void to int|false.
- Default parameter value for parameter $max_memory of `SplTempFileObject::__construct` changed from NULL to 2097152.
- The parameter $max_memory of `SplTempFileObject::__construct` changed from int|null to a non-contravariant int.
- The parameter $max_memory of `SplTempFileObject::__construct` changed from int|null to int.
- Parameter 0 of `SplTempFileObject::__construct` changed name from max_memory to maxMemory.
- The return type of `SplFileObjectTrait::fgetcsv` changed from no type to array|false.
- The return type of `SplFileObjectTrait::fputcsv` changed from void to the non-covariant int|false.
- The return type of `SplFileObjectTrait::fputcsv` changed from void to int|false.
- The return type of `CsvRfcWriteStreamFilter::filter` changed from no type to int.
- The parameter $closing of `CsvRfcWriteStreamFilter::filter` changed from no type to a non-contravariant bool.
- The parameter $closing of `CsvRfcWriteStreamFilter::filter` changed from no type to bool.
- The return type of `CsvRfcUtils::fPutCsv` changed from no type to int|false.
- The return type of `CsvRfcUtils::fGetCsv` changed from no type to array|false.

### Removed
- Remove support for PHP <8.1

## [0.4.1] - 2026-12-08

### Added

- Add support for custom end-of-line character in `fputcsv` functions and `SplFileObjectTrait`, used in `SplFileObject` and `SplTempFileObject` implementations.
- Add support for PHP 8.1

## [0.4.0] - 2020-12-17

### Changed
- Require PHP >=7.3 or >=8.0
- Upgrade php-cs-fixer dependency and fix-cs
- Migrate code to PHP 7.3 adding scalar param type hints and return types
- Upgrade phpunit dependency and fix tests
- Migrate from travis-ci to github actions

## [0.3.0] - 2019-03-29
### Added
- Add `Ajgl\Csv\Rfc\CsvRfcUtils::fPutCsv` return value.
- Add `Ajgl\Csv\Rfc\fputcsv` return value.

## [0.2.0] - 2016-04-08
### Added
- New `Ajgl\Csv\Rfc\CsvRfcUtils::fixEnclosureEscape` method
- New stream filter `Ajgl\Csv\Rfc\CsvRfcWriteStreamFilter`

### Changed
- Remove the abstract declaration of `Ajgl\Csv\Rfc\CsvRfcUtils`
- Declare the `Ajgl\Csv\Rfc\CsvRfcUtils` constructor as private
- In writing context, the escape char should be a backslash (`\`), any other value will be ignored.

## 0.1.0 - 2016-02-25
### Added
- Add alternative implementation for CSV related functions:
  - `str_getcsv`
  - `fgetcsv`
  - `fputcsv`
- Add alternative implementation `SplFileObject` and `SplTempFileObject` to overwrite:
  - `SplFileObject::fgetcsv`
  - `SplFileObject::fputcsv`
  - `SplFileObject::setCsvControl`

[unreleased]: https://github.com/ajgarlag/AjglCsvRfc/compare/0.4.1...HEAD
[0.4.1]: https://github.com/ajgarlag/AjglCsvRfc/compare/0.4.0...0.4.1
[0.4.0]: https://github.com/ajgarlag/AjglCsvRfc/compare/0.3.0...0.4.0
[0.3.0]: https://github.com/ajgarlag/AjglCsvRfc/compare/0.2.0...0.3.0
[0.2.0]: https://github.com/ajgarlag/AjglCsvRfc/compare/0.1.0...0.2.0
