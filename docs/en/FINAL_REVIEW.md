# Final review

## Fixed
- `_config/database.legacy.yml`: removed resolved replacement marker; config key now `SilverStripe\Dev\Command\DbBuild` (as in root `database.legacy.yml`).
- `src/Extensions/SiteTreePermissionsExtension.php`: `Member::currentUser()` (removed) -> `Security::getCurrentUser()`.
- `src/DataObjects/Slice.php`: removed `SS_TemplateLoader` (gone in SS6); template lookup now uses `SSViewer::hasTemplate()` and returns the template names.
- `src/DataObjects/Slice.php`: `Config::modify()->update()` (removed) -> `set()`.

## 🚨 Security issues needing a human
- `src/Extensions/SiteTreePermissionsExtension.php`: `canView/canEdit` call `$owner->canView/canEdit` from the extension, which recurses infinitely; permission logic should use `can*` extension hooks (`canView` returning null/true/false semantics). Review.

## ⚠️ Upgrade work still to do
- `Slice.php`, `PageSlicesExtension.php`: `DataObjectPreviewField`, `GridFieldDataObjectPreview`, `DataObjectPreviewer` have no namespace/`use`; `sunnysideup/dataobjectpreview` was removed from composer (see `suggest`). Re-add a compatible version and fix imports.
- `Slice.php`, `PageSlicesExtension.php`, `_config/slices.yml`: `has_one 'Page'`, `has_many 'ContentSlice.Parent'` need fully qualified class names in SS6.
- `PageSlicesExtension.php`: sorter (GridFieldVersionedOrderableRows) still commented out (`@TODO`); `symbiote/silverstripe-gridfieldextensions` constraint should be verified against SS6.
- `SliceDetailsForm_ItemRequest`: verify `publish`/`save` signatures against SS6 GridFieldDetailForm_ItemRequest.
- `Slice.php`: leftover REPLACEMENT markers on `RenderWith` calls (template location check); `templates/SliceWrapper.ss` location should be verified (`templates/Heyday/Slices/...` convention).
- `_config/slices.yml`: `previewer: '%$DataObjectPreviewer'` depends on the removed module.
