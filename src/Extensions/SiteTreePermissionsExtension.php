<?php

namespace Heyday\Slices\Extensions;

use SilverStripe\Core\Extension;
use SilverStripe\Security\Member;
use SilverStripe\Security\Permission;
use SilverStripe\Security\Security;

/**
 * Apply the SiteTree edit/view/delete permissions/roles to any DataObject
 *
 * By default DataObjects are only writable by admin users, which isn't all that useful.
 */

class SiteTreePermissionsExtension extends Extension
{
    public function canView($member = null, $context = [])
    {
        if (! $member instanceof Member) {
            $member = Security::getCurrentUser();
        }

        if (Permission::checkMember($member, 'SITETREE_VIEW_ALL')) {
            return true;
        }

        return $this->getOwner()->canView($member);
    }

    public function canCreate($member = null, $context = [])
    {
        return $this->getOwner()->canEdit($member);
    }

    public function canEdit($member = null, $context = [])
    {
        if (! $member instanceof Member) {
            $member = Security::getCurrentUser();
        }

        if (Permission::checkMember($member, 'SITETREE_EDIT_ALL')) {
            return true;
        }

        return $this->getOwner()->canEdit($member);
    }

    public function canDelete($member = null, $context = [])
    {
        if (! $member instanceof Member) {
            $member = Security::getCurrentUser();
        }

        if (Permission::checkMember($member, 'SITETREE_EDIT_ALL')) {
            return true;
        }

        return $this->getOwner()->canEdit($member);
    }
}
