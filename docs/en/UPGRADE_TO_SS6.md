# Upgrading `heyday/slices` to Silverstripe CMS 6

## 1. Requirements (Composer)

- ⚠️ BREAKING CHANGE: `silverstripe/recipe-cms` is now `^6.0` only. Support for `^4.0 || ^5.0` is dropped.
- ⚠️ BREAKING CHANGE: `symbiote/silverstripe-gridfieldextensions` is now `^5.2` (was `*`).
- ⚠️ BREAKING CHANGE: `sunnysideup/dataobjectpreview` is removed from `require` (it is not SS6-compatible yet) and listed under `suggest`.
  - Remove any code that depends on it, or re-add a compatible version: `composer require sunnysideup/dataobjectpreview:dev-main`.

**🚨 CRITICAL REVIEW REQUIRED: `Slice.php`, `PageSlicesExtension.php` and `_config/slices.yml` still reference `DataObjectPreviewField`, `GridFieldDataObjectPreview`, `DataObjectPreviewer` (no namespace/`use` statements). `_config/slices.yml` still sets `previewer: '%$DataObjectPreviewer'`. With the module removed, previews are broken or will error until a compatible version is installed and the imports/config are fixed.**

## 2. Config

- ⚠️ BREAKING CHANGE: In `_config/database.legacy.yml`, the `classname_value_remapping` target changes from `SilverStripe\ORM\DatabaseAdmin` to `SilverStripe\Dev\Command\DbBuild`. Update any project config that extends or overrides this key.
- A duplicate `database.legacy.yml` was added at the module root. Silverstripe only loads config from `_config/`, so the root copy has no effect. Delete it.

**🚨 CRITICAL REVIEW REQUIRED: `_config/slices.yml` and `Slice::$has_one['Parent' => 'Page']` / `has_many 'ContentSlice.Parent'` still use short class names. Silverstripe 6 requires fully qualified class names in relation definitions. Fix these before running `dev/build`.**

## 3. API changes

- ⚠️ BREAKING CHANGE: Replace `FieldList::dataFields()` with `getDataFields()`.
- ⚠️ BREAKING CHANGE: Replace `Member::currentUser()` with `Security::getCurrentUser()`.
- ⚠️ BREAKING CHANGE: Replace `Config::modify()->update()` with `set()` where scalar values are replaced.
- ⚠️ BREAKING CHANGE: `Slice::forTemplate()` now declares a `string` return type. Any subclass or override must match it.

**🚨 CRITICAL REVIEW REQUIRED: `forTemplate()` is still documented as returning `HTMLText`. If it returns an `HTMLText` object rather than a string, the new `: string` return type will throw a `TypeError` (unless it is cast). Verify the return value.**

## 4. Removed features / behaviour changes

- ⚠️ BREAKING CHANGE: `SS_TemplateLoader` no longer exists. `Slice::getTemplateList()` now uses `SSViewer::hasTemplate()`.
  - It previously returned a single resolved template path (string). It now returns the array of candidate template names.
  - Update any caller or subclass that treats the result as a single template.
  - The "Can't find a template" exception is still thrown when none exist.

**🚨 CRITICAL REVIEW REQUIRED: Leftover `REPLACEMENT` markers on the `RenderWith` calls (template location check) are unresolved. Verify that `templates/SliceWrapper.ss` is in a location SS6 resolves (e.g. `templates/Heyday/Slices/...`) and that slice rendering works.**

## 5. Permissions

**🚨 CRITICAL REVIEW REQUIRED (SECURITY): `SiteTreePermissionsExtension::canView/canEdit` call `$owner->canView/canEdit` from within the extension, which recurses infinitely. Permission logic must use the extension hooks (`canView`/`canEdit` returning `null`/`true`/`false`). Do not deploy until this is reviewed. Permissions may be wrongly granted or denied.**

## 6. Incomplete / manual follow-up

**🚨 CRITICAL REVIEW REQUIRED: `PageSlicesExtension`: the sorter (`GridFieldVersionedOrderableRows`) is still commented out (`@TODO`), so slices cannot be reordered in the CMS. Verify the `gridfieldextensions` constraint against SS6.**

**🚨 CRITICAL REVIEW REQUIRED: `SliceDetailsForm_ItemRequest`: verify the `publish`/`save` method signatures against SS6 `GridFieldDetailForm_ItemRequest`. They were not updated.**

## 7. Housekeeping (no action needed)

- Removed stale `@@@@ REPLACEMENT @@@@` comment blocks from the upgrade tooling.
- Added `.editorconfig` and a `.gitignore` entry for `.agents/`.
- `docs/en/FINAL_REVIEW.md` lists the same open items. Delete it once they are resolved.
